<?php

namespace Modules\User\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use Modules\Admin\Models\Admin;
use Modules\Donar\Models\Donars;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller {
    /**
     * Unified Profile Update API for All User Types
     *
     * This single API endpoint handles profile updates for:
     * - Normal users (normal-user role)
     * - Donors (donor role)
     * - Admins (admin role)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request) {
        try {
            $user = $request->user();

            if (!$user) {
                return apiResponse(false, 401, "User not authenticated");
            }

            // Get user roles to determine what fields can be updated
            $roles = $user->getRoleNames();
            $isDonor = $user->hasRole('donor');
            $isAdmin = $user->hasRole('admin') || $user->hasRole('super-admin');

            // Build validation rules dynamically based on user type
            $validationRules = [
                // Common user fields
                'name' => 'nullable|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'phone_number' => 'nullable|string|unique:users,phone_number,' . $user->id,
                'zila_id' => 'nullable|exists:zilas,id',
                'upazila_id' => 'nullable|exists:upazilas,id',
                'date_of_birth' => 'nullable|date|before:today',
                'gender' => 'nullable|in:male,female',
                // Password change fields
                'current_password' => 'nullable|required_with:new_password|string|min:8',
                'new_password' => 'nullable|required_with:current_password|string|min:8|confirmed',
                'new_password_confirmation' => 'nullable|string|min:8',
                // Reminder categories
                'reminder_category_ids' => 'nullable|array',
                'reminder_category_ids.*' => 'exists:reminder_categories,id',
                // Device token
                'device_token' => 'nullable|string',
                // Profile Image
                'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ];

            // Add donor-specific validation rules
            if ($isDonor) {
                $validationRules['donor_blood_group'] = 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-';
                $validationRules['is_available'] = 'nullable|boolean';
                $validationRules['last_donation_date'] = 'nullable|date|before_or_equal:today';
                $validationRules['donar_profile_image'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
                $validationRules['profile_complete'] = 'nullable|string|in:yes,no';
            }

            // Add admin-specific validation rules
            if ($isAdmin) {
                $validationRules['admin_blood_group'] = 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-';
                $validationRules['admin_profile_image'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
            }

            $validator = Validator::make($request->all(), $validationRules);

            if ($validator->fails()) {
                return apiResponse(false, 422, "Validation failed", [
                    'errors' => $validator->errors(),
                ]);
            }

            // Update common user fields
            $userFields = [];
            $fieldsToUpdate = [
                'name',
                'email',
                'phone_number',
                'zila_id',
                'upazila_id',
                'date_of_birth',
                'gender'
            ];

            foreach ($fieldsToUpdate as $field) {
                if ($request->has($field)) {
                    $userFields[$field] = $request->input($field);
                }
            }

            if (!empty($userFields)) {
                $user->update($userFields);
            }

            // Handle password change
            if ($request->has('current_password') && $request->has('new_password')) {
                // Verify current password
                if (!Hash::check($request->input('current_password'), $user->password)) {
                    return apiResponse(false, 401, "Current password is incorrect", [
                        'errors' => [
                            'current_password' => ['The current password is incorrect.']
                        ]
                    ]);
                }

                // Update password
                $user->update([
                    'password' => Hash::make($request->input('new_password'))
                ]);
            }

            // Handle reminder categories update
            if ($request->has('reminder_category_ids')) {
                $user->reminderCategories()->sync($request->input('reminder_category_ids'));
            }

            // Handle device token update
            if ($request->filled('device_token')) {
                try {
                    // Use updateOrCreate to handle existing tokens or create new ones
                    UserDevice::updateOrCreate(
                        ['device_token' => $request->input('device_token')],
                        ['user_id' => $user->id]
                    );
                } catch (\Illuminate\Database\QueryException $e) {
                    // Handle race condition if multiple requests hit simultaneously
                    if (str_contains($e->getMessage(), '1062') || $e->getCode() == 23000) {
                        // Device token was created by concurrent request, just update user_id
                        UserDevice::where('device_token', $request->input('device_token'))
                            ->update(['user_id' => $user->id]);
                    } else {
                        throw $e;
                    }
                }
            }

            // Handle user profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old image if exists
                $oldImage = $user->image('profile');
                if ($oldImage && $oldImage->image_path) {
                    Storage::disk('public')->delete($oldImage->image_path);
                }
                // Delete from user_images table
                $user->images()->where('image_type', 'profile')->delete();
                // Store new image directly to user_images table
                $imagePath = $request->file('profile_image')->store('users', 'public');
                $user->images()->create([
                    'image_type' => 'profile',
                    'image_path' => $imagePath,
                    'storage_disk' => 'public',
                ]);
            }

            // Update donor-specific profile
            if ($isDonor) {
                $donor = $user->donar;

                if (!$donor) {
                    // Create donor profile if it doesn't exist
                    $bloodGroup = $request->input('donor_blood_group', 'A+');
                    $donor = Donars::create([
                        'user_id' => $user->id,
                        'blood_group' => $bloodGroup,
                        'available' => true,
                        'profile_complete' => $request->input('profile_complete', 'no'), // Will be updated after image upload if provided
                    ]);
                }

                // Handle donor profile image upload
                if ($request->hasFile('donar_profile_image')) {
                    // Delete old image if exists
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

                // Update donor-specific fields
                if ($request->has('donor_blood_group')) {
                    $donor->blood_group = $request->input('donor_blood_group');
                }

                if ($request->has('is_available')) {
                    $donor->available = $request->boolean('is_available');
                }

                if ($request->has('last_donation_date')) {
                    $donor->last_donation_date = $request->input('last_donation_date');
                }

                if ($request->has('profile_complete')) {
                    $donor->profile_complete = $request->input('profile_complete');
                }

                $donor->save();
                // Refresh the donor model to get updated data
                $donor->refresh();
                // Refresh the relationship to get updated data
                $user->load('donar');
            }

            // Update admin-specific profile
            if ($isAdmin) {
                $admin = $user->admin;

                if (!$admin) {
                    // Create admin profile if it doesn't exist
                    $admin = Admin::create([
                        'user_id' => $user->id,
                        'status' => 'active',
                    ]);
                }

                // Handle admin profile image upload
                if ($request->hasFile('admin_profile_image')) {

                    // Store new image directly to user_images table
                    $imagePath = $request->file('admin_profile_image')->store('admins', 'public');
                    $user->images()->create([
                        'image_type' => 'admin_profile',
                        'image_path' => $imagePath,
                        'storage_disk' => 'public',
                    ]);
                }

                // Update admin-specific fields
                if ($request->has('admin_blood_group')) {
                    $admin->blood_group = $request->input('admin_blood_group');
                }

                $admin->save();
                // Refresh the admin model to get updated data
                $admin->refresh();
                // Refresh the relationship to get updated data
                $user->load('admin');
            }

            // Reload all relationships for response to ensure fresh data
            $user->refresh();
            $user->load(['zila', 'upazila', 'donar', 'admin', 'reminderCategories', 'images']);

            // Get profile image
            $profileImage = $user->image('profile');

            // Build comprehensive response
            $responseData = [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'gender' => $user->gender,
                    'date_of_birth' => $user->date_of_birth,
                    'type' => $user->type,
                    'profile_image' => $profileImage ? asset('storage/' . $profileImage->image_path) : null,
                    'roles' => $roles->toArray(),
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
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ],
            ];

            // Add donor-specific data if user is a donor
            if ($isDonor && $user->donar) {
                $responseData['donor'] = [
                    'id' => $user->donar->id,
                    'blood_group' => $user->donar->blood_group,
                    'available' => $user->donar->available,
                    'last_donation_date' => $user->donar->last_donation_date,
                    'total_donations' => $user->donar->total_donations,
                    'status' => $user->donar->status,
                    'profile_complete' => $user->donar->profile_complete ?? 'no',
                    'profile_image' => $user->donar->donar_profile_image
                        ? asset('storage/' . $user->donar->donar_profile_image)
                        : null,
                ];
            }

            // Add admin-specific data if user is an admin
            if ($isAdmin && $user->admin) {
                $responseData['admin'] = [
                    'id' => $user->admin->id,
                    'blood_group' => $user->admin->blood_group,
                    'status' => $user->admin->status,
                    'profile_image' => $user->admin->admin_profile_image
                        ? asset('storage/' . $user->admin->admin_profile_image)
                        : null,
                ];
            }

            // Add reminder categories
            $responseData['reminder_categories'] = $user->reminderCategories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                ];
            });

            // Add device tokens count (for security, don't show actual tokens)
            $responseData['devices_count'] = $user->devices()->count();

            return apiResponse(true, 200, "Profile updated successfully", $responseData);
        } catch (Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage(), [
                'user_id' => $request->user()->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return apiResponse(false, 500, "Failed to update profile", [
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null,
            ]);
        }
    }

    /**
     * Get current user's profile with all related data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfile(Request $request) {
        try {
            $user = $request->user();

            if (!$user) {
                return apiResponse(false, 401, "User not authenticated");
            }

            // Load all relationships
            $user->load(['zila', 'upazila', 'donar', 'admin', 'reminderCategories']);

            // Get user roles
            $roles = $user->getRoleNames();
            $isDonor = $user->hasRole('donor');
            $isAdmin = $user->hasRole('admin');

            // Build comprehensive response
            $responseData = [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'gender' => $user->gender,
                    'date_of_birth' => $user->date_of_birth,
                    'type' => $user->type,
                    'roles' => $roles->toArray(),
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
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ],
            ];

            // Add donor-specific data if user is a donor
            if ($isDonor && $user->donar) {
                $responseData['donor'] = [
                    'id' => $user->donar->id,
                    'blood_group' => $user->donar->blood_group,
                    'available' => $user->donar->available,
                    'last_donation_date' => $user->donar->last_donation_date,
                    'total_donations' => $user->donar->total_donations,
                    'status' => $user->donar->status,
                    'profile_complete' => $user->donar->profile_complete ?? 'no',
                    'profile_image' => $user->donar->donar_profile_image
                        ? asset('storage/' . $user->donar->donar_profile_image)
                        : null,
                ];
            }

            // Add admin-specific data if user is an admin
            if ($isAdmin && $user->admin) {
                $responseData['admin'] = [
                    'id' => $user->admin->id,
                    'blood_group' => $user->admin->blood_group,
                    'status' => $user->admin->status,
                    'profile_image' => $user->admin->admin_profile_image
                        ? asset('storage/' . $user->admin->admin_profile_image)
                        : null,
                ];
            }

            // Add reminder categories
            $responseData['reminder_categories'] = $user->reminderCategories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                ];
            });

            // Add device tokens count (for security, don't show actual tokens)
            $responseData['devices_count'] = $user->devices()->count();

            return apiResponse(true, 200, "Profile retrieved successfully", $responseData);
        } catch (Exception $e) {
            Log::error('Get profile failed: ' . $e->getMessage(), [
                'user_id' => $request->user()->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return apiResponse(false, 500, "Failed to retrieve profile", [
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null,
            ]);
        }
    }
}
