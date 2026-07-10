<?php

namespace Modules\User\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\User\Models\Notification;

class NotificationController extends Controller {
    /**
     * Get all notifications for authenticated user
     * Requires authentication via Sanctum
     */
    public function index(Request $request) {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return apiResponse(false, 401, 'Unauthorized. Authentication required.', []);
        }

        // Get query parameters
        $perPage = $request->get('per_page', 20);
        $isRead = $request->get('is_read'); // null = all, true = read only, false = unread only
        $type = $request->get('type'); // filter by type

        $query = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        // Filter by read status
        if ($isRead !== null) {
            $query->where('is_read', $isRead === 'true' || $isRead === true);
        }

        // Filter by type
        if ($type) {
            $query->where('type', $type);
        }

        $notifications = $query->paginate($perPage);

        // Get unread count
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return apiResponse(true, 200, 'Notifications fetched successfully', [
            'notifications' => $notifications->items(),
            'pagination' => [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
            ],
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id) {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return apiResponse(false, 401, 'Unauthorized. Authentication required.', []);
        }

        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $notification->markAsRead();

        return apiResponse(true, 200, 'Notification marked as read', [
            'notification' => $notification,
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead() {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return apiResponse(false, 401, 'Unauthorized. Authentication required.', []);
        }

        Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return apiResponse(true, 200, 'All notifications marked as read', []);
    }

    /**
     * Get unread notification count
     */
    public function unreadCount() {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return apiResponse(false, 401, 'Unauthorized. Authentication required.', []);
        }

        $count = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return apiResponse(true, 200, 'Unread count fetched successfully', [
            'unread_count' => $count,
        ]);
    }

    public function sendToUser(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title'   => 'required|string',
            'body'    => 'required|string',
            'data'    => 'nullable|array',
        ]);

        $user = User::with('devices')->find($request->user_id);

        if (!$user || $user->devices->isEmpty()) {
            return apiResponse(false, 404, "User has no registered device tokens");
        }

        $tokens = $user->devices->pluck('device_token')->toArray();

        // Merge route with request data
        $notificationData =  [
            'route' => '/conversations',
        ];

        // Save notification + send Firebase push
        // Pass the User model, not the tokens array
        NotificationHelper::sendToUser(
            $user,                     // <-- User model
            $request->title,
            $request->body,
            'massage',
            $notificationData,
            true
        );


        return apiResponse(true, 200, "Notification sent successfully", [
            'user_id' => $user->id
        ]);
    }
}
