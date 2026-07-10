<?php

namespace Modules\Donar\Http\Controllers;

use App\Models\User;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Modules\Donar\Models\Donars;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ApiDonarController extends Controller {
    /**
     * Display a list of donors.
     * - Regular users: filtered by same district (zila) as authenticated user
     * - Admin users: filtered by same upazila as authenticated user
     * - If page = -1, returns all matching donors without pagination
     */
    public function index(Request $request) {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('super-admin');
        $page = $request->get('page', 1);

        // Build base query
        $query = User::role('donor')
            ->with(['donar', 'zila', 'upazila']);

        // If user is admin, filter by upazila_id; otherwise filter by zila_id
        if ($isAdmin) {
            if (!$user->upazila_id) {
                return apiResponse(false, 400, 'Admin user must have an upazila assigned.', []);
            }
            $query->where('upazila_id', $user->upazila_id);
        } else {
            $query->where('zila_id', $user->zila_id);
        }

        $query->latest();

        // If page is -1, return all donors without pagination
        if ($page == -1) {
            $donars = $query->get();

            // Transform items to add image_url
            $donars->transform(function ($donarUser) {
                if ($donarUser->donar && $donarUser->donar->donar_profile_image) {
                    $donarUser->donar->image_url = asset('storage/' . $donarUser->donar->donar_profile_image);
                }
                return $donarUser;
            });

            return apiResponse(true, 200, 'Donor list fetched successfully', $donars);
        }

        // Get per_page from request, default to 15
        $perPage = $request->get('per_page', 15);

        // Validate per_page to prevent abuse
        if ($perPage > 100) {
            $perPage = 100;
        }

        $donars = $query->paginate($perPage);

        // Transform items to add image_url
        $donars->getCollection()->transform(function ($donarUser) {
            if ($donarUser->donar && $donarUser->donar->donar_profile_image) {
                $donarUser->donar->image_url = asset('storage/' . $donarUser->donar->donar_profile_image);
            }
            return $donarUser;
        });

        return apiResponse(true, 200, 'Donor list fetched successfully', $donars);
    }

    /**
     * Create or register the authenticated user as a donor.
     */
    public function store(Request $request) {
        $user = Auth::user();

        $validated = $request->validate([
            'last_donated_at' => ['nullable', 'date'],
            'is_available' => ['nullable', 'boolean'],
            'blood_group' => 'required|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'donar_profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'email' => ['nullable', 'email', 'unique:users,email,' . $user->id],
            "blood_request_id" => ['nullable', 'exists:blood_requests,id'],
        ]);

        // Update user email if provided
        if ($request->has('email') && !empty($request->input('email'))) {
            $user->email = $validated['email'];
            $user->save();
        }

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('donar_profile_image')) {
            $imagePath = $request->file('donar_profile_image')->store('donars', 'public');
        }

        // Check if user is admin - if admin, set status to approved automatically
        $isAdmin = $user->hasRole('admin') || $user->hasRole('super-admin');
        $status = $isAdmin ? 'approved' : 'pending';

        // If admin and no donor image uploaded, use admin profile image
        if ($isAdmin && !$imagePath) {
            // Load admin relationship if not already loaded
            if (!$user->relationLoaded('admin')) {
                $user->load('admin');
            }

            // If admin has a profile image, copy it to donars folder
            if ($user->admin && $user->admin->admin_profile_image) {
                $adminImagePath = $user->admin->admin_profile_image;

                // Check if the file exists
                if (Storage::disk('public')->exists($adminImagePath)) {
                    // Copy admin image to donars folder with a new name
                    $extension = pathinfo($adminImagePath, PATHINFO_EXTENSION);
                    $newFileName = 'donar_' . $user->id . '_' . time() . '.' . $extension;
                    $newPath = 'donars/' . $newFileName;

                    // Copy the file
                    Storage::disk('public')->copy($adminImagePath, $newPath);
                    $imagePath = $newPath;
                }
            }
        }

        // Create donor profile (without image - saved separately to user_images table)
        $donar = Donars::create([
            'user_id' => $user->id,
            'blood_group' => $validated['blood_group'],
            'available' => $request->boolean('is_available', true),
            'last_donation_date' => $validated['last_donated_at'] ?? null,
            'total_donations' => 0,
            'is_temporary_donor' => !empty($validated['blood_request_id']) ? 'yes' : 'no',
            'status' => $status,
        ]);

        // Save image to user_images table if image was provided
        if ($imagePath) {
            $user->images()->updateOrCreate(
                ['image_type' => 'donor_profile'],
                [
                    'image_path' => $imagePath,
                    'storage_disk' => 'public',
                ]
            );
        }

        // Update user's is_donar_request field and assign role based on status
        if ($isAdmin) {
            // If admin, automatically approve and assign donor role
            $user->assignRole('donor');
            $user->is_donar_request = 'completed';
        } else {
            // If regular user, set as pending request
            $user->is_donar_request = 'yes';
        }
        $user->save();

        // Load relationships for response
        $user->load(['zila', 'upazila', 'donar']);

        // Send notification to all admins in the same upazila (or zila if upazila not set)
        // Skip notifications if admin is creating their own donor profile (already approved)
        if (!$isAdmin) {
            try {
                // Prepare user details for notification
                $userDetails = [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'gender' => $user->gender,
                    'date_of_birth' => $user->date_of_birth,
                    'blood_group' => $donar->blood_group,
                    'zila' => $user->zila ? [
                        'id' => $user->zila->id,
                        'name' => $user->zila->name,
                        'bn_name' => $user->zila->bn_name ?? null,
                    ] : null,
                    'upazila' => $user->upazila ? [
                        'id' => $user->upazila->id,
                        'name' => $user->upazila->name,
                        'bn_name' => $user->upazila->bn_name ?? null,
                    ] : null,
                    'donor_profile_image' => $imagePath ? asset('storage/' . $imagePath) : null,
                    'last_donation_date' => $donar->last_donation_date,
                    'is_available' => $donar->available,
                    'donor_id' => $donar->id,
                ];

                $notificationResult = null;

                // Prepare notification payload with route
                $notificationPayload = [
                    'donor_request_id' => (string) $donar->id,
                    'user_details' => $userDetails,
                    'route' => '/admin-donor-requests',
                ];

                // Send notification to admins in upazila if available, otherwise send to zila admins
                if ($user->upazila_id) {
                    $notificationResult = NotificationHelper::sendToUpazilaAdmins(
                        $user->upazila_id,
                        'নতুন রক্তদাতা নিবন্ধন অনুরোধ',
                        "{$user->name} একটি রক্তদাতা নিবন্ধন অনুরোধ জমা দিয়েছেন। রক্তের গ্রুপ: {$donar->blood_group}",
                        'donor_request',
                        $notificationPayload
                    );
                } elseif ($user->zila_id) {
                    // Fallback to zila admins if upazila is not set
                    $notificationResult = NotificationHelper::sendToZilaAdmins(
                        $user->zila_id,
                        'নতুন রক্তদাতা নিবন্ধন অনুরোধ',
                        "{$user->name} একটি রক্তদাতা নিবন্ধন অনুরোধ জমা দিয়েছেন। রক্তের গ্রুপ: {$donar->blood_group}",
                        'donor_request',
                        $notificationPayload
                    );
                }
            } catch (\Exception $e) {
                // Don't fail the request if notification fails
                Log::error("Error sending donor request notification: " . $e->getMessage(), [
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        return apiResponse(true, 201, 'Donor created successfully', [
            'user' => $user,
            'donar' => $donar,
            'image_url' => $imagePath ? asset('storage/' . $imagePath) : null,
            'is_temporary_donor' => !empty($validated['blood_request_id']) ? $validated['blood_request_id'] : '',

        ]);
    }

    /**
     * Update the authenticated user's donor profile.
     */
    public function update(Request $request, $id) {
        $user = Auth::user();

        // Ensure the user can only update their own donor profile
        $donar = Donars::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $validated = $request->validate([
            'last_donated_at' => ['nullable', 'date'],
            'is_available' => ['nullable', 'boolean'],
            'blood_group' => ['nullable', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'donar_profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Handle image upload - delete old image if new one is uploaded
        if ($request->hasFile('donar_profile_image')) {
            // Delete old image if exists (from user_images table)
            $oldImage = $user->image('donor_profile');
            if ($oldImage && $oldImage->image_path) {
                Storage::disk('public')->delete($oldImage->image_path);
            }
            // Delete from user_images table
            $user->images()->where('image_type', 'donor_profile')->delete();
            // Store new image directly to user_images table
            $imagePath = $request->file('donar_profile_image')->store('donars', 'public');
            $user->images()->create([
                'image_type' => 'donor_profile',
                'image_path' => $imagePath,
                'storage_disk' => 'public',
            ]);
        }


        // Update other fields
        if (isset($validated['blood_group'])) {
            $donar->blood_group = $validated['blood_group'];
        }

        if ($request->has('is_available')) {
            $donar->available = $request->boolean('is_available');
        }

        if (isset($validated['last_donated_at'])) {
            $donar->last_donation_date = $validated['last_donated_at'];
        }

        $donar->save();

        // Reload user and donor with relationships to get fresh data including images
        $user = User::with(['donar', 'images'])->find($user->id);
        $donar = $donar->fresh();

        return apiResponse(true, 200, 'Donor profile updated successfully', [
            'user' => $user,
            'donar' => $donar,
            'image_url' => $donar->donar_profile_image ? asset('storage/' . $donar->donar_profile_image) : null,
        ]);
    }



    /**
     * Delete a donor (Admin only).
     */
    public function destroy($id) {
        $admin = Auth::user();

        if (!$admin->hasRole('admin')) {
            return apiResponse(false, 403, 'Access denied. Only admins can delete donors.');
        }

        $user = User::role('donor')->findOrFail($id);

        // Delete image from user_images table if exists
        $oldImage = $user->image('donor_profile');
        if ($oldImage && $oldImage->image_path) {
            Storage::disk('public')->delete($oldImage->image_path);
        }
        // Delete from user_images table
        $user->images()->where('image_type', 'donor_profile')->delete();

        $user->delete();

        return apiResponse(true, 200, 'Donor deleted successfully');
    }

    /**
     * Get all donors by authenticated user's upazila ID.
     */
    public function reques_list(Request $request) {
        $user = Auth::user();

        // Check if user has upazila_id
        if (!$user->upazila_id) {
            return apiResponse(false, 400, 'User does not have an upazila assigned', []);
        }

        // Get per_page from request, default to 15
        $perPage = $request->get('per_page', 15);

        // Validate per_page to prevent abuse
        if ($perPage > 100) {
            $perPage = 100;
        }

        // Get optional filters
        $bloodGroup = $request->get('blood_group');
        $available = $request->get('available'); // true/false
        $status = $request->get('status'); // pending, approved, rejected

        // Build query similar to index method but filter by upazila_id
        $query = User::with(['donar', 'zila', 'upazila'])
            ->where('upazila_id', $user->upazila_id)
            ->where('is_donar_request', 'yes');

        $donars = $query->latest()->paginate($perPage);

        // Transform items to add image_url
        $donars->getCollection()->transform(function ($donarUser) {
            if ($donarUser->donar && $donarUser->donar->donar_profile_image) {
                $donarUser->donar->image_url = asset('storage/' . $donarUser->donar->donar_profile_image);
            }
            return $donarUser;
        });

        return apiResponse(true, 200, 'Donors by upazila fetched successfully', $donars);
    }
    public function UpdateStatus(Request $request) {
        $user = Auth::user();

        // Check if user is admin
        if (!$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            return apiResponse(false, 403, 'Access denied. Only admins can update donor status.');
        }

        $validated = $request->validate([
            'id' => ['required', 'exists:donars,id'],
            'status' => ['required', 'string', 'in:pending,approved,rejected'],
        ]);

        // Get the donor profile with user relationship
        $donar = Donars::with('user')->where('id', $validated['id'])->firstOrFail();

        // Update donor status
        $donar->status = $validated['status'];
        $donar->save();

        // Update user's is_donar_request based on status
        if ($validated['status'] == 'approved') {
            $donar->user->assignRole('donor');
            $donar->user->is_donar_request = 'completed';
            $donar->user->save();
        } elseif ($validated['status'] == 'rejected') {
            // If rejected, set is_donar_request to 'no'
            $donar->user->is_donar_request = 'no';
            $donar->user->save();
        } else {
            // If pending, keep is_donar_request as 'yes' (request is still pending)
            $donar->user->is_donar_request = 'yes';
            $donar->user->save();
        }

        // Send notification to the donor user about status update
        try {
            $statusMessages = [
                'approved' => [
                    'title' => 'রক্তদাতা নিবন্ধন অনুমোদিত',
                    'message' => "অভিনন্দন! আপনার রক্তদাতা নিবন্ধন সফলভাবে অনুমোদিত হয়েছে। আপনি এখন একজন নিবন্ধিত রক্তদাতা। নিরাপত্তার জন্য দয়া করে আপনার পাসওয়ার্ড আপডেট করুন এবং প্রোফাইল সম্পূর্ণ করুন যাতে রক্তের অনুরোধ পেতে পারেন।",
                ],
                'rejected' => [
                    'title' => 'রক্তদাতা নিবন্ধন প্রত্যাখ্যান',
                    'message' => "আপনার রক্তদাতা নিবন্ধন অনুরোধ প্রত্যাখ্যান করা হয়েছে। আরও তথ্যের জন্য সহায়তা বিভাগে যোগাযোগ করুন।",
                ],
                'pending' => [
                    'title' => 'রক্তদাতা নিবন্ধন স্ট্যাটাস আপডেট',
                    'message' => "আপনার রক্তদাতা নিবন্ধন অনুরোধের স্ট্যাটাস পেন্ডিং এ আপডেট করা হয়েছে। আমরা শীঘ্রই আপনার অনুরোধ পর্যালোচনা করব।",
                ],
            ];

            $statusInfo = $statusMessages[$validated['status']] ?? $statusMessages['pending'];

            // Prepare notification payload
            $notificationPayload = [
                'donor_id' => (string) $donar->id,
                'status' => $validated['status'],
                'route' => '/notifications',
            ];

            // Send notification to the donor user
            NotificationHelper::sendToUser(
                $donar->user,
                $statusInfo['title'],
                $statusInfo['message'],
                'donor_status_update',
                $notificationPayload,
                true
            );
        } catch (\Exception $e) {
            // Don't fail the request if notification fails
            Log::error("Error sending donor status update notification: " . $e->getMessage(), [
                'donor_id' => $donar->id,
                'user_id' => $donar->user->id,
                'status' => $validated['status'],
                'trace' => $e->getTraceAsString()
            ]);
        }

        return apiResponse(true, 200, 'Donor status updated successfully', [
            'donar' => $donar->fresh(['user']),
        ]);
    }
}
