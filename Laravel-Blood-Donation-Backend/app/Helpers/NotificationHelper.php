<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Modules\User\Models\Notification;

class NotificationHelper {
    /**
     * Convert array/object values in data array to JSON strings
     * Firebase Cloud Messaging requires all data values to be strings
     *
     * @param array $data
     * @return array
     */
    private static function convertDataToStrings(array $data): array {
        $converted = [];

        foreach ($data as $key => $value) {
            if (is_array($value) || is_object($value)) {
                // Convert arrays/objects to JSON strings
                $converted[$key] = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            } elseif (is_bool($value)) {
                // Convert boolean to string
                $converted[$key] = $value ? '1' : '0';
            } elseif (is_null($value)) {
                // Convert null to empty string
                $converted[$key] = '';
            } else {
                // Keep string/numeric values as is (but convert to string)
                $converted[$key] = (string) $value;
            }
        }

        return $converted;
    }

    /**
     * Send Firebase notification to a single user
     *
     * @param User $user The user to send notification to
     * @param string $title Notification title
     * @param string $message Notification message
     * @param string $type Notification type (e.g., 'donor_request', 'reminder', 'blood_request')
     * @param array $data Additional data to include in notification
     * @param bool $saveToDatabase Whether to save notification to database
     * @return array Returns ['success' => bool, 'sent' => int, 'failed' => int]
     */
    public static function sendToUser(
        User $user,
        string $title,
        string $message,
        string $type = 'general',
        array $data = [],
        bool $saveToDatabase = true
    ): array {

        $result = [
            'success' => false,
            'sent' => 0,
            'failed' => 0,
            'user_id' => $user->id,
        ];

        // Load user devices if not already loaded
        if (!$user->relationLoaded('devices')) {
            $user->load('devices');
        }

        // Skip if user has no devices
        if ($user->devices->isEmpty()) {
            $result['success'] = true; // Not an error, just no devices
            return $result;
        }


        $messaging = Firebase::messaging();
        $sentCount = 0;
        $failedCount = 0;

        // Send notification to all user devices
        foreach ($user->devices as $device) {
            try {

                $messageData = array_merge([
                    'type' => $type,
                    'user_id' => (string) $user->id,
                ], $data);

                // Convert all array/object values to JSON strings (Firebase requires string values only)
                $messageData = self::convertDataToStrings($messageData);


                // Using new() and toToken() instead of deprecated withTarget()
                $cloudMessage = CloudMessage::new()
                    ->toToken($device->device_token)
                    ->withNotification(FirebaseNotification::create($title, $message))
                    ->withData($messageData);

                $messaging->send($cloudMessage);
                $sentCount++;
            } catch (NotFound $e) {
                // Device token is invalid/expired (app uninstalled, token revoked, etc.)
                // Remove the invalid device token from database
                $failedCount++;

                try {
                    $device->delete();
                    Log::info("🗑️ Removed invalid device token {$device->id} from database");
                } catch (\Exception $deleteException) {
                    Log::error("Failed to delete invalid device token {$device->id}: " . $deleteException->getMessage());
                }
            } catch (\Exception $e) {
                // Other Firebase errors (network issues, authentication, etc.)
                $failedCount++;
                Log::error("❌ Failed to send notification to device {$device->id} for user {$user->id}: " . $e->getMessage(), [
                    'exception' => get_class($e),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        // Save notification to database if requested (save even if no devices, so user can see it later)
        if ($saveToDatabase) {
            try {
                // Check for duplicate notification to prevent saving the same notification twice
                // Check if notification with same user_id, type, title, and message exists in last 5 minutes
                $isDuplicate = Notification::where('user_id', $user->id)
                    ->where('type', $type)
                    ->where('title', $title)
                    ->where('message', $message)
                    ->where('created_at', '>=', now()->subMinutes(5))
                    ->exists();

                // Only save if not a duplicate
                if (!$isDuplicate) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => $title,
                        'message' => $message,
                        'type' => $type,
                        'data' => $data,
                        'is_read' => false,
                    ]);
                } else {
                    Log::info("Skipped duplicate notification for user {$user->id}, type: {$type}");
                }
            } catch (\Exception $e) {
                Log::error("Failed to save notification to database for user {$user->id}: " . $e->getMessage());
            }
        }

        $result['success'] = $sentCount > 0;
        $result['sent'] = $sentCount;
        $result['failed'] = $failedCount;

        return $result;
    }

    /**
     * Send Firebase notification to multiple users
     * Optimized for small to medium datasets (< 10K users)
     *
     * @param \Illuminate\Support\Collection|array $users Collection or array of User models
     * @param string $title Notification title
     * @param string $message Notification message
     * @param string $type Notification type
     * @param array $data Additional data to include in notification
     * @param bool $saveToDatabase Whether to save notification to database
     * @return array Returns ['success' => bool, 'total_sent' => int, 'total_failed' => int, 'users_notified' => int]
     */
    public static function sendToUsers(
        $users,
        string $title,
        string $message,
        string $type = 'general',
        array $data = [],
        bool $saveToDatabase = true
    ): array {
        $result = [
            'success' => false,
            'total_sent' => 0,
            'total_failed' => 0,
            'users_notified' => 0,
        ];

        if (empty($users)) {
            return $result;
        }

        // Ensure users have devices loaded
        $users = is_array($users) ? collect($users) : $users;

        // Deduplicate users by ID to prevent sending multiple notifications to the same user
        // Use values() to reset keys after unique() to ensure proper iteration
        $originalCount = $users->count();
        $users = $users->unique('id')->values();
        $uniqueCount = $users->count();

        // Log if duplicates were found (for debugging)
        if (config('app.debug') && $originalCount !== $uniqueCount) {
            Log::debug("NotificationHelper: Deduplicated users", [
                'original_count' => $originalCount,
                'unique_count' => $uniqueCount,
                'type' => $type
            ]);
        }

        $users->load('devices');

        foreach ($users as $user) {
            $userResult = self::sendToUser($user, $title, $message, $type, $data, $saveToDatabase);

            if ($userResult['sent'] > 0) {
                $result['users_notified']++;
            }

            $result['total_sent'] += $userResult['sent'];
            $result['total_failed'] += $userResult['failed'];
        }

        $result['success'] = $result['total_sent'] > 0;

        return $result;
    }

    /**
     * Send notifications to users from a query builder (optimized for 10-20M users)
     * Handles duplicate device tokens, chunking, and batch processing
     *
     * @param Builder $userQuery Query builder for users (will be chunked)
     * @param string $title Notification title
     * @param string $message Notification message
     * @param string $type Notification type
     * @param array $data Additional data to include in notification
     * @param bool $saveToDatabase Whether to save notification to database
     * @param int $chunkSize Number of users to process per chunk (default: 1000)
     * @param int $firebaseBatchSize Number of Firebase notifications per batch (default: 500)
     * @param int $dbBatchSize Number of database records per batch insert (default: 1000)
     * @return array Returns ['success' => bool, 'total_sent' => int, 'total_failed' => int, 'users_notified' => int, 'unique_devices' => int]
     */
    public static function sendToQuery(
        Builder $userQuery,
        string $title,
        string $message,
        string $type = 'general',
        array $data = [],
        bool $saveToDatabase = true,
        int $chunkSize = 1000,
        int $firebaseBatchSize = 500,
        int $dbBatchSize = 1000
    ): array {
        $result = [
            'success' => false,
            'total_sent' => 0,
            'total_failed' => 0,
            'users_notified' => 0,
            'unique_devices' => 0,
        ];

        // Collect unique device tokens and map them to users
        // This prevents sending duplicate notifications when multiple users share the same device token
        $deviceTokenMap = []; // [device_token => [user_id1, user_id2, ...]]
        $userIdsForNotifications = []; // Track user IDs that need notification records

        // Process users in chunks to avoid memory issues
        $userQuery->with('devices')->chunk($chunkSize, function ($users) use (&$deviceTokenMap, &$userIdsForNotifications) {
            foreach ($users as $user) {
                // Skip users without devices
                if ($user->devices->isEmpty()) {
                    continue;
                }

                $userIdsForNotifications[] = $user->id;

                // Map each device token to the users who have it
                // Deduplicate device tokens per user (in case user has duplicate device records)
                $userDeviceTokens = [];
                foreach ($user->devices as $device) {
                    $token = trim($device->device_token);
                    if (empty($token)) {
                        continue; // Skip empty tokens
                    }
                    // Track unique tokens per user to prevent duplicates
                    if (!isset($userDeviceTokens[$token])) {
                        $userDeviceTokens[$token] = true;
                        if (!isset($deviceTokenMap[$token])) {
                            $deviceTokenMap[$token] = [];
                        }
                        // Add user ID if not already in the array (prevent duplicates)
                        if (!in_array($user->id, $deviceTokenMap[$token])) {
                            $deviceTokenMap[$token][] = $user->id;
                        }
                    }
                }
            }
        });

        $result['unique_devices'] = count($deviceTokenMap);
        $result['users_notified'] = count($userIdsForNotifications);

        if (empty($deviceTokenMap)) {
            Log::info("NotificationHelper: No device tokens found for notification", [
                'title' => $title,
                'type' => $type,
            ]);
            return $result;
        }



        // Prepare Firebase message data
        $baseData = array_merge([
            'type' => $type,
        ], $data);
        $messageData = self::convertDataToStrings($baseData);

        // Send notifications - one per unique device token
        // Batch Firebase sends to avoid timeout issues
        // Track sent tokens to prevent duplicates
        $messaging = Firebase::messaging();
        $deviceTokens = array_keys($deviceTokenMap);
        $sentTokens = []; // Track successfully sent tokens to prevent duplicates
        $batches = array_chunk($deviceTokens, $firebaseBatchSize);

        foreach ($batches as $batch) {
            foreach ($batch as $deviceToken) {
                // Skip if we've already sent to this token (prevent duplicates)
                if (isset($sentTokens[$deviceToken])) {
                    continue;
                }

                $userIds = $deviceTokenMap[$deviceToken];
                try {
                    // Send ONE notification per unique device token
                    // Even if multiple users have this token, send only once to the device
                    $tokenData = array_merge($messageData, [
                        // Primary user ID (first user) for backward compatibility
                        'user_id' => (string) $userIds[0],
                        // All user IDs who have this device token (comma-separated)
                        'user_ids' => implode(',', $userIds),
                    ]);

                    // Using new() and toToken() instead of deprecated withTarget()
                    $cloudMessage = CloudMessage::new()
                        ->toToken($deviceToken)
                        ->withNotification(FirebaseNotification::create($title, $message))
                        ->withData($tokenData);

                    $messaging->send($cloudMessage);
                    $result['total_sent']++;
                    $sentTokens[$deviceToken] = true; // Mark as sent

                    // Log successful send for debugging
                    if (config('app.debug')) {
                        Log::debug("NotificationHelper: Successfully sent notification", [
                            'device_token_preview' => substr($deviceToken, 0, 20) . "...",
                            'user_ids' => $userIds,
                        ]);
                    }
                } catch (NotFound $e) {
                    // Device token is invalid/expired - remove it
                    $result['total_failed']++;
                    $sentTokens[$deviceToken] = true; // Mark as processed to prevent retry
                    try {
                        UserDevice::where('device_token', $deviceToken)->delete();
                        Log::info("🗑️ Removed invalid device token from database: " . substr($deviceToken, 0, 20) . "...");
                    } catch (\Exception $deleteException) {
                        Log::error("Failed to delete invalid device token: " . $deleteException->getMessage());
                    }
                } catch (\Exception $e) {
                    // Other Firebase errors - don't mark as sent, but log the error
                    $result['total_failed']++;
                    Log::warning("Failed to send notification to device token: {$e->getMessage()}", [
                        'device_token_preview' => substr($deviceToken, 0, 20) . "...",
                        'error_type' => get_class($e),
                    ]);
                    // Don't mark as sent on failure - might want to retry later
                }
            }
        }

        // Batch insert notification records for better performance
        if ($saveToDatabase && !empty($userIdsForNotifications)) {
            self::batchInsertNotifications($userIdsForNotifications, $title, $message, $type, $data, $dbBatchSize);
        }

        $result['success'] = $result['total_sent'] > 0;

        return $result;
    }

    /**
     * Batch insert notifications into database
     * Optimized for large datasets (10-20M users)
     *
     * @param array $userIds Array of user IDs
     * @param string $title Notification title
     * @param string $message Notification message
     * @param string $type Notification type
     * @param array $data Additional data
     * @param int $batchSize Number of records per batch
     * @return void
     */
    private static function batchInsertNotifications(
        array $userIds,
        string $title,
        string $message,
        string $type,
        array $data,
        int $batchSize = 1000
    ): void {
        $notificationData = [];
        $now = now();

        foreach (array_chunk($userIds, $batchSize) as $userIdsChunk) {
            foreach ($userIdsChunk as $userId) {
                $notificationData[] = [
                    'user_id' => $userId,
                    'title' => $title,
                    'message' => $message,
                    'type' => $type,
                    'data' => json_encode($data),
                    'is_read' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Batch insert in chunks
            if (count($notificationData) >= $batchSize) {
                try {
                    DB::table('notifications')->insert($notificationData);
                    $notificationData = []; // Reset for next batch
                } catch (\Exception $e) {
                    Log::error('Failed to batch insert notifications: ' . $e->getMessage());
                    $notificationData = []; // Reset on error
                }
            }
        }

        // Insert remaining notifications
        if (!empty($notificationData)) {
            try {
                DB::table('notifications')->insert($notificationData);
            } catch (\Exception $e) {
                Log::error('Failed to batch insert remaining notifications: ' . $e->getMessage());
            }
        }
    }

    /**
     * Send notification to admins in a specific upazila
     *
     * @param int $upazilaId The upazila ID
     * @param string $title Notification title
     * @param string $message Notification message
     * @param string $type Notification type
     * @param array $data Additional data to include in notification
     * @return array Returns notification result
     */
    public static function sendToUpazilaAdmins(
        int $upazilaId,
        string $title,
        string $message,
        string $type = 'admin_notification',
        array $data = []
    ): array {
        try {
            // Idempotency check: Check if notifications already sent to all admins
            // Get admin IDs for this upazila
            $adminIds = User::role(['admin'])
                ->where('upazila_id', $upazilaId)
                ->pluck('id')
                ->toArray();

            // Check if all admins have already received this exact notification
            if (!empty($adminIds)) {
                $alreadyNotifiedUserIds = Notification::where('type', $type)
                    ->where('title', $title)
                    ->where('message', $message)
                    ->whereIn('user_id', $adminIds)
                    ->where('created_at', '>=', now()->subMinutes(10))
                    ->pluck('user_id')
                    ->unique()
                    ->count();

                // If all admins already notified, skip sending
                if ($alreadyNotifiedUserIds >= count($adminIds)) {
                    Log::info("All admins in upazila {$upazilaId} already notified for type: {$type}, title: {$title}");
                    return [
                        'success' => true,
                        'total_sent' => 0,
                        'total_failed' => 0,
                        'users_notified' => 0,
                        'message' => 'Notifications already sent to all admins',
                    ];
                }
            }

            // Log method entry - using error level to ensure visibility
            Log::error("=== NotificationHelper::sendToUpazilaAdmins - Method called ===", [
                'upazila_id' => $upazilaId,
                'title' => $title,
                'type' => $type,
                'timestamp' => now()->toDateTimeString(),
            ]);

            // Get all admins in the specified upazila (including super-admin)
            // Use distinct() to ensure no duplicate users even if they have multiple roles
            $admins = User::role(['admin'])
                ->where('upazila_id', $upazilaId)
                ->with('devices')
                ->distinct()
                ->get();

            // Log the query result - using error level to ensure visibility
            $adminsCountBefore = $admins->count();


            // Additional deduplication by user ID to ensure unique users
            // Use values() to reset keys after unique() to ensure proper iteration
            $admins = $admins->unique('id')->values();

            // Log if duplicates were removed
            $adminsCountAfter = $admins->count();
            if ($adminsCountBefore !== $adminsCountAfter) {
                Log::error("=== NotificationHelper::sendToUpazilaAdmins - Duplicates removed ===", [
                    'upazila_id' => $upazilaId,
                    'before_deduplication_count' => $adminsCountBefore,
                    'after_deduplication_count' => $adminsCountAfter,
                    'timestamp' => now()->toDateTimeString(),
                ]);
            }


            if ($admins->isEmpty()) {
                return [
                    'success' => false,
                    'total_sent' => 0,
                    'total_failed' => 0,
                    'users_notified' => 0,
                    'message' => 'No admins found in this upazila',
                ];
            }

            return self::sendToUsers($admins, $title, $message, $type, $data, true);
        } catch (\Exception $e) {
            Log::error("Error in sendToUpazilaAdmins: " . $e->getMessage());
            return [
                'success' => false,
                'total_sent' => 0,
                'total_failed' => 0,
                'users_notified' => 0,
                'message' => 'Error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Send notification to admins in a specific zila (district)
     *
     * @param int $zilaId The zila ID
     * @param string $title Notification title
     * @param string $message Notification message
     * @param string $type Notification type
     * @param array $data Additional data to include in notification
     * @return array Returns notification result
     */
    public static function sendToZilaAdmins(
        int $zilaId,
        string $title,
        string $message,
        string $type = 'admin_notification',
        array $data = []
    ): array {
        try {
            // Idempotency check: Check if notifications already sent to all admins
            // Get admin IDs for this zila
            $adminIds = User::role(['admin', 'super-admin'])
                ->where('zila_id', $zilaId)
                ->pluck('id')
                ->toArray();

            // Check if all admins have already received this exact notification
            if (!empty($adminIds)) {
                $alreadyNotifiedUserIds = Notification::where('type', $type)
                    ->where('title', $title)
                    ->where('message', $message)
                    ->whereIn('user_id', $adminIds)
                    ->where('created_at', '>=', now()->subMinutes(10))
                    ->pluck('user_id')
                    ->unique()
                    ->count();

                // If all admins already notified, skip sending
                if ($alreadyNotifiedUserIds >= count($adminIds)) {
                    Log::info("All admins in zila {$zilaId} already notified for type: {$type}, title: {$title}");
                    return [
                        'success' => true,
                        'total_sent' => 0,
                        'total_failed' => 0,
                        'users_notified' => 0,
                        'message' => 'Notifications already sent to all admins',
                    ];
                }
            }

            // Get all admins in the specified zila (including super-admin)
            // Use distinct() to ensure no duplicate users even if they have multiple roles
            $admins = User::role(['admin', 'super-admin'])
                ->where('zila_id', $zilaId)
                ->with('devices')
                ->distinct()
                ->get();

            // Additional deduplication by user ID to ensure unique users
            // Use values() to reset keys after unique() to ensure proper iteration
            $admins = $admins->unique('id')->values();

            if ($admins->isEmpty()) {
                return [
                    'success' => false,
                    'total_sent' => 0,
                    'total_failed' => 0,
                    'users_notified' => 0,
                    'message' => 'No admins found in this zila',
                ];
            }

            return self::sendToUsers($admins, $title, $message, $type, $data, true);
        } catch (\Exception $e) {
            Log::error("Error in sendToZilaAdmins: " . $e->getMessage());
            return [
                'success' => false,
                'total_sent' => 0,
                'total_failed' => 0,
                'users_notified' => 0,
                'message' => 'Error: ' . $e->getMessage(),
            ];
        }
    }
}
