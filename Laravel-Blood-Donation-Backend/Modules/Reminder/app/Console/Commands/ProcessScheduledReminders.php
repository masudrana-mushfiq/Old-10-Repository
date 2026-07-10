<?php

namespace Modules\Reminder\Console\Commands;

use App\Helpers\NotificationHelper;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Reminder\Models\ReminderCategory;
use Modules\Reminder\Models\ScheduledReminder;
use Modules\Reminder\Models\SentReminder;

class ProcessScheduledReminders extends Command {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:process {--force : Force send even if not due}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process and send scheduled reminders';

    /**
     * Execute the console command.
     */
    public function handle() {
        $this->info('Processing scheduled reminders...');

        // Get current time for comparison (ensure UTC for consistency)
        $now = now('UTC');

        // Use database transaction and locking to prevent duplicate processing
        // Process reminders one at a time with locking to prevent race conditions
        $totalSent = 0;
        $processedCount = 0;

        // Use a loop to process reminders one by one with locking
        while (true) {
            // Wrap in transaction for proper locking and immediate update
            $reminder = DB::transaction(function () use ($now) {
                // Use lockForUpdate() to prevent concurrent processing of the same reminder
                // This requires a transaction to work properly
                $reminder = ScheduledReminder::where('is_active', true)
                    ->when(!$this->option('force'), function ($query) use ($now) {
                        return $query->where('next_send_at', '<=', $now);
                    })
                    ->lockForUpdate() // Pessimistic locking - prevents other processes from selecting this
                    ->first();

                if (!$reminder) {
                    return null;
                }

                // CRITICAL: Update next_send_at IMMEDIATELY within the same transaction
                // This prevents other processes from selecting the same reminder
                $reminder->markAsSent(); // This updates next_send_at immediately

                // If it's a 'once' frequency, deactivate it immediately
                if ($reminder->frequency === 'once') {
                    $reminder->is_active = false;
                    $reminder->save();
                }

                return $reminder;
            });

            if (!$reminder) {
                break; // No more reminders to process
            }

            try {
                $this->info("Processing: {$reminder->title}");

                // Now process the reminder (even if it fails, next_send_at is already updated)
                // Get query builder for filtered users (optimized for large datasets)
                $userQuery = $this->getFilteredUsers([
                    'reminder_category_id' => $reminder->reminder_category_id,
                    'gender' => $reminder->gender,
                    'min_age' => $reminder->min_age,
                    'max_age' => $reminder->max_age,
                    'zila_id' => $reminder->zila_id,
                    'upazila_id' => $reminder->upazila_id,
                ]);

                // Use NotificationHelper to send notifications (handles 10-20M users efficiently)
                $notificationData = [
                    'scheduled_reminder_id' => $reminder->id,
                    'category_id' => $reminder->reminder_category_id,
                    'category_name' => $reminder->category?->name,
                    'send_type' => 'scheduled',
                    'frequency' => $reminder->frequency,
                    'reminder_id' => (string) $reminder->id,
                ];

                $result = NotificationHelper::sendToQuery(
                    $userQuery,
                    $reminder->title,
                    $reminder->message,
                    'reminder',
                    $notificationData,
                    true, // Save to database
                    1000, // Chunk size
                    500,  // Firebase batch size
                    1000  // DB batch size
                );

                $deviceCount = $result['total_sent'];
                $userCount = $result['users_notified'];
                $totalSent += $deviceCount;

                // Record the sent reminder
                SentReminder::create([
                    'title' => $reminder->title,
                    'message' => $reminder->message,
                    'category_name' => $reminder->category?->name,
                    'total_sent' => $deviceCount,
                    'target_user_count' => $userCount,
                    'filters_applied' => [
                        'gender' => $reminder->gender,
                        'min_age' => $reminder->min_age,
                        'max_age' => $reminder->max_age,
                        'zila_id' => $reminder->zila_id,
                        'upazila_id' => $reminder->upazila_id,
                    ],
                    'send_type' => 'scheduled',
                    'scheduled_reminder_id' => $reminder->id,
                ]);

                $this->info("✅ Sent {$deviceCount} notifications to {$userCount} users");
                $processedCount++;
            } catch (\Exception $e) {
                $this->error("❌ Error processing reminder {$reminder->id}: {$e->getMessage()}");
                Log::error("Error processing scheduled reminder", [
                    'reminder_id' => $reminder->id,
                    'error' => $e->getMessage(),
                ]);
                // Continue processing other reminders even if one fails
            }
        }

        if ($processedCount === 0) {
            $this->info('No reminders to process.');
        } else {
            $this->info("✅ Total: {$totalSent} notifications sent successfully from {$processedCount} reminder(s)");
        }

        return 0;
    }

    /**
     * Get filtered users based on criteria
     * Optimized for large datasets (10M+ users) using chunking and database-level filtering
     */
    private function getFilteredUsers($filters) {
        $query = User::query();

        // Category filter - use join instead of loading all users
        if (!empty($filters['reminder_category_id'])) {
            $query->whereHas('reminderCategories', function ($q) use ($filters) {
                $q->where('reminder_categories.id', $filters['reminder_category_id']);
            });
        }

        // Gender filter
        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        // Location filters
        if (!empty($filters['zila_id'])) {
            $query->where('zila_id', $filters['zila_id']);
        }
        if (!empty($filters['upazila_id'])) {
            $query->where('upazila_id', $filters['upazila_id']);
        }

        // Age filters - calculate in database for better performance
        if (!empty($filters['min_age']) || !empty($filters['max_age'])) {
            $now = Carbon::now();

            if (!empty($filters['min_age'])) {
                // Maximum date of birth (oldest age)
                $maxDateOfBirth = $now->copy()->subYears($filters['min_age'])->format('Y-m-d');
                $query->whereNotNull('date_of_birth')
                    ->where('date_of_birth', '<=', $maxDateOfBirth);
            }

            if (!empty($filters['max_age'])) {
                // Minimum date of birth (youngest age)
                $minDateOfBirth = $now->copy()->subYears($filters['max_age'] + 1)->addDay()->format('Y-m-d');
                $query->whereNotNull('date_of_birth')
                    ->where('date_of_birth', '>=', $minDateOfBirth);
            }
        }

        // Return query builder for chunking - don't load all into memory
        return $query;
    }
}
