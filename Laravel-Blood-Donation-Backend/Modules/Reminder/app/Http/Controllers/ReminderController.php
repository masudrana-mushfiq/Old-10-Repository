<?php

namespace Modules\Reminder\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\NotificationHelper;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Reminder\Models\ReminderCategory;
use Modules\Reminder\Models\ScheduledReminder;
use Modules\Reminder\Models\SentReminder;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class ReminderController extends Controller {
    /**
     * Show the send reminder form
     */
    public function send() {
        $categories = ReminderCategory::select('id', 'name')->get();
        $zilas = Zila::select('id', 'name', 'bn_name')->orderBy('name')->get();
        $upazilas = Upazila::select('id', 'zila_id', 'name', 'bn_name')->orderBy('name')->get();

        return view('reminder::send', compact('categories', 'zilas', 'upazilas'));
    }

    /**
     * Send instant reminder
     */
    public function sendInstant(Request $request) {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:reminder_categories,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:500',
            'gender' => 'nullable|in:male,female',
            'min_age' => 'nullable|integer|min:0|max:200',
            'max_age' => 'nullable|integer|min:0|max:200',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
        ]);

        // Validate age range
        if ($validated['min_age'] && $validated['max_age'] && $validated['min_age'] > $validated['max_age']) {
            return back()->withErrors(['min_age' => 'Minimum age cannot be greater than maximum age']);
        }

        // Get category name
        $categoryName = null;
        if ($validated['category_id']) {
            $category = ReminderCategory::find($validated['category_id']);
            $categoryName = $category->name;
        }

        // Get query builder for filtered users (optimized for large datasets)
        $userQuery = $this->getFilteredUsers($validated);

        // Count users with devices (using database count for efficiency)
        $totalTargetUsers = (clone $userQuery)
            ->whereHas('devices')
            ->count();

        // Use NotificationHelper to send notifications (handles 10-20M users efficiently)
        $notificationData = [
            'category_id' => $validated['category_id'] ?? null,
            'category_name' => $categoryName,
            'send_type' => 'instant',
            "route" => "/notifications",
        ];

        $result = NotificationHelper::sendToQuery(
            $userQuery,
            $validated['title'],
            $validated['message'],
            'reminder',
            $notificationData,
            true, // Save to database
            1000, // Chunk size
            500,  // Firebase batch size
            1000  // DB batch size
        );

        $totalSent = $result['total_sent'];

        // Store sent reminder record
        SentReminder::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'category_name' => $categoryName,
            'total_sent' => $totalSent,
            'target_user_count' => $totalTargetUsers,
            'filters_applied' => [
                'gender' => $validated['gender'] ?? null,
                'min_age' => $validated['min_age'] ?? null,
                'max_age' => $validated['max_age'] ?? null,
                'zila_id' => $validated['zila_id'] ?? null,
                'upazila_id' => $validated['upazila_id'] ?? null,
                'category_id' => $validated['category_id'] ?? null,
            ],
            'send_type' => 'instant',
        ]);

        $message = "✅ Reminder sent successfully! Sent to {$totalSent} devices from {$totalTargetUsers} users.";
        if ($result['total_failed'] > 0) {
            $message .= " ({$result['total_failed']} failed)";
        }

        return back()->with('success', $message);
    }

    /**
     * List scheduled reminders
     */
    public function scheduledIndex(Request $request) {
        $query = ScheduledReminder::with(['category', 'zila', 'upazila'])
            ->latest();

        // Filter by status
        if ($request->has('status') && $request->status) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter by frequency
        if ($request->has('frequency') && $request->frequency) {
            $query->where('frequency', $request->frequency);
        }

        $scheduledReminders = $query->paginate(15);

        return view('reminder::scheduled-index', compact('scheduledReminders'));
    }

    /**
     * Show create scheduled reminder form
     */
    public function scheduleCreate() {
        $categories = ReminderCategory::select('id', 'name')->get();
        $zilas = Zila::select('id', 'name', 'bn_name')->orderBy('name')->get();
        $upazilas = Upazila::select('id', 'zila_id', 'name', 'bn_name')->orderBy('name')->get();

        return view('reminder::schedule-create', compact('categories', 'zilas', 'upazilas'));
    }

    /**
     * Store scheduled reminder
     */
    public function scheduleStore(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:500',
            'frequency' => 'required|in:once,daily,weekly,monthly',
            'scheduled_at' => 'required|date|after_or_equal:now',
            'reminder_category_id' => 'nullable|exists:reminder_categories,id',
            'gender' => 'nullable|in:male,female',
            'min_age' => 'nullable|integer|min:0|max:200',
            'max_age' => 'nullable|integer|min:0|max:200',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
        ]);

        // Validate age range
        if ($validated['min_age'] && $validated['max_age'] && $validated['min_age'] > $validated['max_age']) {
            return back()->withErrors(['min_age' => 'Minimum age cannot be greater than maximum age']);
        }

        // Parse scheduled time - datetime-local sends format: YYYY-MM-DDTHH:mm
        // Parse as Bangladesh time (Asia/Dhaka) since datetime-local input doesn't include timezone
        $scheduledAt = Carbon::createFromFormat('Y-m-d\TH:i', $validated['scheduled_at'], 'Asia/Dhaka');

        // Store a copy for display (before converting to UTC)
        $displayTime = $scheduledAt->copy();

        // Convert to UTC for storage (databases should store in UTC)
        $scheduledAt->setTimezone('UTC');

        // next_send_at should be the first time it should send
        // For 'once', 'daily', 'weekly', 'monthly' - it's the scheduled_at time itself
        $nextSendAt = $scheduledAt->copy();

        ScheduledReminder::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'frequency' => $validated['frequency'],
            'scheduled_at' => $scheduledAt,
            'next_send_at' => $nextSendAt,
            'reminder_category_id' => $validated['reminder_category_id'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'min_age' => $validated['min_age'] ?? null,
            'max_age' => $validated['max_age'] ?? null,
            'zila_id' => $validated['zila_id'] ?? null,
            'upazila_id' => $validated['upazila_id'] ?? null,
        ]);

        // Display in the user's current timezone
        $scheduleInfo = "Reminder scheduled for " . $displayTime->format('M d, Y g:i A');

        return redirect()->route('reminders.scheduled.index')
            ->with('success', '✅ Reminder scheduled successfully!')
            ->with('schedule_info', $scheduleInfo);
    }

    /**
     * Toggle scheduled reminder active status
     */
    public function scheduleToggle($id) {
        $reminder = ScheduledReminder::findOrFail($id);
        $reminder->is_active = !$reminder->is_active;
        $reminder->save();

        return back()->with('success', $reminder->is_active ? 'Reminder activated' : 'Reminder deactivated');
    }

    /**
     * Delete scheduled reminder
     */
    public function scheduleDestroy($id) {
        $reminder = ScheduledReminder::findOrFail($id);
        $reminder->delete();

        return back()->with('success', 'Scheduled reminder deleted successfully!');
    }

    /**
     * List sent reminders
     */
    public function sentIndex() {
        $sentReminders = SentReminder::latest()->paginate(15);
        return view('reminder::sent-index', compact('sentReminders'));
    }

    /**
     * Get filtered users based on criteria
     * Optimized for large datasets (10M+ users) using chunking and database-level filtering
     */
    private function getFilteredUsers($filters) {
        $query = User::query();

        // Category filter - use join instead of loading all users
        if (!empty($filters['category_id'])) {
            $query->whereHas('reminderCategories', function ($q) use ($filters) {
                $q->where('reminder_categories.id', $filters['category_id']);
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
