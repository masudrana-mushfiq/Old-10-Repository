<?php

namespace Modules\Reminder\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Modules\Reminder\Models\ReminderCategory;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;
use App\Models\User;
use Carbon\Carbon;

class ReminderCategoryController extends Controller {
	/**
	 * List all reminder categories
	 */
	public function index() {
		// Get all categories
		$categories = ReminderCategory::get();

		// Return as JSON
		return response()->json([
			'success' => true,
			'data' => $categories
		]);
	}
	    /**
     * Show category-based reminder form.
     */
    public function view_index()
    {
        $categories = ReminderCategory::select('id', 'name')->get();
        $zilas = Zila::select('id', 'name', 'bn_name')->orderBy('name')->get();
        $upazilas = Upazila::select('id', 'zila_id', 'name', 'bn_name')->orderBy('name')->get();

        return view('reminder::category', compact('categories', 'zilas', 'upazilas'));
    }
	/**
	 * Send reminder to users with filters.
	 */
	public function send(Request $request) {
		$request->validate([
			'category_id' => 'nullable|exists:reminder_categories,id',
			'title'       => 'required|string|max:255',
			'message'     => 'required|string|max:500',
			'gender'      => 'nullable|in:male,female,other',
			'min_age'     => 'nullable|integer|min:0|max:200',
			'max_age'     => 'nullable|integer|min:0|max:200',
			'zila_id'     => 'nullable|exists:zilas,id',
			'upazila_id'  => 'nullable|exists:upazilas,id',
		]);

		// Get users based on category (if provided) or all users
		if ($request->filled('category_id')) {
			$category = ReminderCategory::with('users.devices')->findOrFail($request->category_id);
			$users = $category->users;
			$targetDescription = "category: {$category->name}";
		} else {
			// Get all users with devices
			$users = User::with('devices')->get();
			$targetDescription = "all users";
		}

		$messaging = Firebase::messaging();
		$totalSent = 0;
		$filteredCount = 0;

		foreach ($users as $user) {
			// Apply filters
			$shouldSend = true;

			// Gender filter
			if ($request->filled('gender') && $user->gender !== $request->gender) {
				$shouldSend = false;
			}

			// Age filter
			if ($shouldSend && $user->date_of_birth) {
				$age = Carbon::parse($user->date_of_birth)->age;

				if ($request->filled('min_age') && $age < $request->min_age) {
					$shouldSend = false;
				}
				if ($shouldSend && $request->filled('max_age') && $age > $request->max_age) {
					$shouldSend = false;
				}
			}

			// Zila filter
			if ($shouldSend && $request->filled('zila_id') && $user->zila_id != $request->zila_id) {
				$shouldSend = false;
			}

			// Upazila filter
			if ($shouldSend && $request->filled('upazila_id') && $user->upazila_id != $request->upazila_id) {
				$shouldSend = false;
			}

			if ($shouldSend) {
				$filteredCount++;
				foreach ($user->devices as $device) {
					$message = CloudMessage::withTarget('token', $device->device_token)
						->withNotification(Notification::create(
							$request->title,
							$request->message
						))
						->withData([
							'type' => 'reminder',
							'user_id' => (string) $user->id,
						]);

					try {
						$messaging->send($message);
						$totalSent++;
					} catch (\Exception $e) {
						// Skip invalid tokens
					}
				}
			}
		}

		return back()->with('success', "✅ Reminder sent to {$totalSent} devices ({$filteredCount} users) - {$targetDescription}");
	}
}
