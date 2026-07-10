<?php

namespace Modules\User\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Modules\User\Models\UserIp;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

use function Illuminate\Log\log;

class AuthController extends Controller {
    /**
     * Create a new user
     */
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string',
            'password' => 'required|string|min:8',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'device_ip' => 'required|string',
            'device_token' => 'required|string',
            'reminder_category_ids' => 'nullable|array',
            'reminder_category_ids.*' => 'exists:reminder_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Check if user already exists
        $existingUser = User::where('phone_number', $request->phone_number)->first();

        // If user exists
        if ($existingUser) {
            // If user is donor or admin, don't allow registration/login through this endpoint
            if ($existingUser->hasRole('donor') || $existingUser->hasRole('admin') || $existingUser->hasRole('super-admin')) {
                return apiResponse(false, 422, 'Phone number already registered', [
                    'errors' => [
                        'phone_number' => ['This phone number is already registered.']
                    ],
                ]);
            }

            // For normal users, verify identity by checking personal details
            // This prevents someone from registering with another person's phone number
            $detailsMatch = true;
            $mismatchedFields = [];

            // Check date_of_birth
            if ($request->filled('date_of_birth') && $existingUser->date_of_birth) {
                $requestDob = date('Y-m-d', strtotime($request->date_of_birth));
                $existingDob = date('Y-m-d', strtotime($existingUser->date_of_birth));
                if ($requestDob !== $existingDob) {
                    $detailsMatch = false;
                    $mismatchedFields[] = 'date_of_birth';
                }
            } elseif ($request->filled('date_of_birth') || $existingUser->date_of_birth) {
                // One has it, other doesn't - consider mismatch if both should have it
                if ($request->filled('date_of_birth') && !$existingUser->date_of_birth) {
                    // New registration provides DOB but existing user doesn't have it - allow update
                } elseif (!$request->filled('date_of_birth') && $existingUser->date_of_birth) {
                    // Existing user has DOB but new registration doesn't provide it - mismatch
                    $detailsMatch = false;
                    $mismatchedFields[] = 'date_of_birth';
                }
            }

            // Check zila_id
            if ($request->filled('zila_id') && $existingUser->zila_id) {
                if ($request->zila_id != $existingUser->zila_id) {
                    $detailsMatch = false;
                    $mismatchedFields[] = 'zila_id';
                }
            } elseif ($request->filled('zila_id') || $existingUser->zila_id) {
                if (!$request->filled('zila_id') && $existingUser->zila_id) {
                    $detailsMatch = false;
                    $mismatchedFields[] = 'zila_id';
                }
            }

            // Check upazila_id
            if ($request->filled('upazila_id') && $existingUser->upazila_id) {
                if ($request->upazila_id != $existingUser->upazila_id) {
                    $detailsMatch = false;
                    $mismatchedFields[] = 'upazila_id';
                }
            } elseif ($request->filled('upazila_id') || $existingUser->upazila_id) {
                if (!$request->filled('upazila_id') && $existingUser->upazila_id) {
                    $detailsMatch = false;
                    $mismatchedFields[] = 'upazila_id';
                }
            }

            // Check gender
            if ($request->filled('gender') && $existingUser->gender) {
                if ($request->gender !== $existingUser->gender) {
                    $detailsMatch = false;
                    $mismatchedFields[] = 'gender';
                }
            } elseif ($request->filled('gender') || $existingUser->gender) {
                if (!$request->filled('gender') && $existingUser->gender) {
                    $detailsMatch = false;
                    $mismatchedFields[] = 'gender';
                }
            }

            // If details don't match, reject registration
            if (!$detailsMatch) {
                return apiResponse(false, 422, 'Phone number already registered with different details', [
                    'errors' => [
                        'phone_number' => ['This phone number is already registered with different personal information. Please verify your details or use login instead.'],
                        'mismatched_fields' => $mismatchedFields
                    ],
                ]);
            }

            // Details match - verify password and log in
            if (!Hash::check($request->password, $existingUser->password)) {
                return apiResponse(false, 401, "Incorrect password");
            }

            // Update user details if new registration provides more complete info
            $updateData = [];
            if ($request->filled('name') && $existingUser->name !== $request->name) {
                $updateData['name'] = $request->name;
            }
            if ($request->filled('date_of_birth') && !$existingUser->date_of_birth) {
                $updateData['date_of_birth'] = $request->date_of_birth;
            }
            if ($request->filled('zila_id') && !$existingUser->zila_id) {
                $updateData['zila_id'] = $request->zila_id;
            }
            if ($request->filled('upazila_id') && !$existingUser->upazila_id) {
                $updateData['upazila_id'] = $request->upazila_id;
            }
            if ($request->filled('gender') && !$existingUser->gender) {
                $updateData['gender'] = $request->gender;
            }
            if (!empty($updateData)) {
                $existingUser->update($updateData);
            }

            // Delete old tokens
            $existingUser->tokens()->delete();

            // Create new token
            $token = $existingUser->createToken('access_token')->plainTextToken;

            $deviceIp = $request->input('device_ip', 'unknown');
            $userAgent = $request->header('User-Agent');

            // Update or create IP record
            $existingUser->ips()->create([
                'ip_address' => $deviceIp,
                'user_agent' => $userAgent,
            ]);

            // Update device token
            if ($request->filled('device_token')) {
                try {
                    UserDevice::updateOrCreate(
                        ['device_token' => $request->device_token],
                        ['user_id' => $existingUser->id]
                    );
                } catch (\Illuminate\Database\QueryException $e) {
                    if (str_contains($e->getMessage(), '1062') || $e->getCode() == 23000) {
                        UserDevice::where('device_token', $request->device_token)
                            ->update(['user_id' => $existingUser->id]);
                    } else {
                        throw $e;
                    }
                }
            }

            // Sync reminder categories if provided
            if ($request->filled('reminder_category_ids')) {
                $existingUser->reminderCategories()->sync($request->reminder_category_ids);
            }

            // Load relationships
            $existingUser->load(['zila', 'upazila', 'donar', 'admin']);

            // Build user data response (similar to login method)
            $userData = [
                'id' => $existingUser->id,
                'name' => $existingUser->name,
                'email' => $existingUser->email,
                'phone_number' => $existingUser->phone_number,
                'gender' => $existingUser->gender,
                'date_of_birth' => $existingUser->date_of_birth,
                'zila' => $existingUser->zila ?: null,
                'upazila' => $existingUser->upazila ?: null,
            ];

            return apiResponse(true, 200, 'User logged in successfully', [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $userData,
            ]);
        }

        // Create new user
        $user = User::create([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'zila_id' => $request->zila_id,
            'upazila_id' => $request->upazila_id,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
        ]);

        $role = Role::firstOrCreate(['name' => 'normal-user']);
        $user->assignRole($role);

        $deviceIp = $request->input('device_ip', 'unknown');
        $userAgent = $request->header('User-Agent');

        $user->ips()->create([
            'ip_address' => $deviceIp,
            'user_agent' => $userAgent,
        ]);

        // Save Device Token for Firebase
        // Uses unique index on device_token for fast lookups (O(log n) complexity)
        // Note: If 2 users use the same device, the device token will be associated with the latest user
        // This matches the behavior of the login method - device belongs to whoever is currently using it
        if ($request->filled('device_token')) {
            try {
                // updateOrCreate is atomic: SELECT by device_token (indexed) then INSERT/UPDATE
                // For 1-2M records, indexed lookup is fast (~10-50ms)
                // If device token exists with different user_id, it will be updated to the new user
                // This allows device sharing - the device token follows the most recent user
                UserDevice::updateOrCreate(
                    ['device_token' => $request->device_token], // Unique index ensures fast lookup
                    ['user_id' => $user->id] // Update user_id if exists, create if not
                );
            } catch (\Illuminate\Database\QueryException $e) {
                // Handle race condition if multiple requests hit simultaneously
                // MySQL error code 1062 = Duplicate entry (unique constraint violation)
                if (str_contains($e->getMessage(), '1062') || $e->getCode() == 23000) {
                    // Device token was created by concurrent request, just update user_id
                    UserDevice::where('device_token', $request->device_token)
                        ->update(['user_id' => $user->id]);
                } else {
                    // Re-throw other database errors
                    throw $e;
                }
            }
        }
        // Sync reminder categories if provided
        if ($request->filled('reminder_category_ids')) {
            $user->reminderCategories()->sync($request->reminder_category_ids);
        }

        $token = $user->createToken('access_token')->plainTextToken;

        $user->load(['zila', 'upazila']);

        return apiResponse(true, 201, 'User registered successfully', [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number,
                'gender' => $user->gender,
                'date_of_birth' => $user->date_of_birth,
                'zila' => $user->zila ?: null,
                'upazila' => $user->upazila ?: null,
                'deviceIp' => $deviceIp,
            ],
        ]);
    }
    /**
     * Update user profile
     */
    public function update(Request $request) {
        try {
            $user = $request->user();

            if (!$user) {
                return apiResponse(false, 401, "User not authenticated");
            }

            $validator = Validator::make($request->all(), [
                'name' => 'nullable|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'phone_number' => 'nullable|string|unique:users,phone_number,' . $user->id,
                'zila_id' => 'nullable|exists:zilas,id',
                'upazila_id' => 'nullable|exists:upazilas,id',
                'date_of_birth' => 'nullable|date',
                'gender' => 'nullable|in:male,female',
            ]);

            if ($validator->fails()) {
                return apiResponse(false, 422, "Validation failed", [
                    'errors' => $validator->errors(),
                ]);
            }

            // Update only provided fields
            $user->update($request->only([
                'name',
                'email',
                'phone_number',
                'zila_id',
                'upazila_id',
                'date_of_birth',
                'gender'
            ]));

            // Load relationships
            $user->load(['zila', 'upazila']);

            return apiResponse(true, 200, "Profile updated successfully", [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'gender' => $user->gender,
                    'date_of_birth' => $user->date_of_birth,
                    'zila' => $user->zila ?: null,
                    'upazila' => $user->upazila ?: null,
                ],
            ]);
        } catch (Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            return apiResponse(false, 500, "Failed to update profile", [
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null,
            ]);
        }
    }
    public function getUserByRequestIp(Request $request) {
        // Validate device IP from request
        $validator = Validator::make($request->all(), [
            'device_ip' => 'required|string',
            'device_token' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Get device IP from request
        $deviceIp = $request->input('device_ip');

        // Find the IP record

        return apiResponse(false, 404, 'No user found for this device IP: ' . $deviceIp, [
            'route' => 'login'
        ]);
    }
    /**
     * User login - returns access_token and user info
     */
    public function login(Request $request) {
        try {
            // 🔹 1. Validate request input
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string|min:8|max:255',
                'device_token' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return apiResponse(false, 422, "Validation failed", [
                    'errors' => $validator->errors(),
                ]);
            }

            // 🔹 2. Find user by email with relationships
            $user = User::with(['donar', 'admin', 'zila', 'upazila'])->where('email', $request->email)->first();

            if (!$user) {
                return apiResponse(false, 404, "User not found with this email");
            }

            // 🔹 3. Verify password
            if (!Hash::check($request->password, $user->password)) {
                return apiResponse(false, 401, "Incorrect password");
            }

            // 🔹 4. Delete old tokens
            $user->tokens()->delete();

            // 🔹 5. Create new Sanctum token
            $accessToken = $user->createToken('access_token')->plainTextToken;

            // 🔹 6. Get user roles
            $roles = $user->getRoleNames();
            $primaryRole = $roles->first();

            // 🔹 7. Build user data
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number,
                'date_of_birth' => $user->date_of_birth,
                'gender' => $user->gender,
                'roles' => $roles->toArray(),
                'role' => $primaryRole,
            ];

            // 🔹 8. Add location data if available
            if ($user->zila || $user->upazila) {
                $userData['location'] = [
                    'zila' => $user->zila ? [
                        'id' => $user->zila->id,
                        'name' => $user->zila->name,
                    ] : null,
                    'upazila' => $user->upazila ? [
                        'id' => $user->upazila->id,
                        'name' => $user->upazila->name,
                    ] : null,
                ];
            }

            // 🔹 9. Add donor data if user is a donor
            if ($user->hasRole('donor') && $user->donar) {
                $userData['donor'] = [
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

            // 🔹 10. Add admin data if user is an admin
            if ($user->hasRole('admin') && $user->admin) {
                $userData['admin'] = [
                    'id' => $user->admin->id,
                    'blood_group' => $user->admin->blood_group,
                    'status' => $user->admin->status,
                    'profile_image' => $user->admin->admin_profile_image
                        ? asset('storage/' . $user->admin->admin_profile_image)
                        : null,
                ];
            }
            // Uses unique index on device_token for fast lookups (O(log n) complexity)
            if ($request->filled('device_token')) {
                try {
                    // updateOrCreate is atomic: SELECT by device_token (indexed) then INSERT/UPDATE
                    // For 1-2M records, indexed lookup is fast (~10-50ms)
                    UserDevice::updateOrCreate(
                        ['device_token' => $request->device_token], // Unique index ensures fast lookup
                        ['user_id' => $user->id] // Update user_id if exists, create if not
                    );
                } catch (\Illuminate\Database\QueryException $e) {
                    // Handle race condition if multiple requests hit simultaneously
                    // MySQL error code 1062 = Duplicate entry (unique constraint violation)
                    if (str_contains($e->getMessage(), '1062') || $e->getCode() == 23000) {
                        // Device token was created by concurrent request, just update user_id
                        UserDevice::where('device_token', $request->device_token)
                            ->update(['user_id' => $user->id]);
                    } else {
                        // Re-throw other database errors
                        throw $e;
                    }
                }
            }
            // 🔹 11. Return success response
            return apiResponse(true, 200, "Login successful", [
                'access_token' => $accessToken,
                'token_type' => 'Bearer',
                'user' => $userData,
            ]);
        } catch (Exception $e) {
            // 🔹 7. Catch any unexpected errors
            return apiResponse(false, 500, "An unexpected error occurred", [
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null,
            ]);
        }
    }

    public function updatePassword(Request $request) {
        $validator = Validator::make($request->all(), [
            'currentPassword' => 'required|string|min:8',
            'newPassword' => 'required|string|min:8|same:confirmPassword',
            'confirmPassword' => 'required|string|min:8'
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errorMessage = implode(' ', $errors);
            return apiResponse(false, 422, $errorMessage);
        }
        try {
            $user = $request->user();
            $userAgent = $request->header('User-Agent');
            $ip = $request->ip();

            if (!Hash::check($request->currentPassword, $user->password)) {
                return apiResponse(false, 401, "Current password is incorrect");
            }

            $user->update(['password' => Hash::make($request->newPassword)]);

            return apiResponse(true, 200, "Password updated successfully");
        } catch (Exception $e) {
            Log::error('Password change failed: ' . $e->getMessage());
            return apiResponse(false, 500, "Failed to change password: " . $e->getMessage());
        }
    }

    public function forgotPassword(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);
        if ($validator->fails()) {
            return apiResponse(false, 422, "Validation error", $validator->errors());
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return apiResponse(false, 404, "User not found");
        }

        $otp = rand(100000, 999999);

        // 4️⃣ Save hashed OTP and expiry
        $user->otp = Hash::make($otp);
        $user->otp_expires_at = now()->addMinutes(3); // OTP valid for 3 minutes
        $user->save();

        // 5️⃣ Send OTP email with error handling
        try {
            Mail::send('user::emails.otp', ['name' => $user->name, 'otp' => $otp], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Your Password Reset OTP');
            });
        } catch (\Exception $e) {
            // Return error if mail fails
            return apiResponse(false, 500, "Failed to send OTP email: " . $e->getMessage());
        }

        return apiResponse(true, 200, "OTP sent to your email");
    }

    public function validateOtp(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string'
        ]);
        if ($validator->fails()) {
            return apiResponse(false, 422, "Validation error", $validator->errors());
        }

        $user = User::where('email', $request->email)->first();
        if (!$user || !$user->otp) {
            return apiResponse(false, 400, "OTP expired or invalid", $request->email);
        }
        if (!$user->otp || now()->gt($user->otp_expires_at)) {
            return apiResponse(false, 400, "OTP expired");
        }
        if (!Hash::check($request->otp, $user->otp)) {
            return apiResponse(false, 400, "Invalid OTP");
        }

        // Generate a short-lived token (30 min)
        $token = Str::random(60);
        $user->otp_token = Hash::make($token);
        $user->otp_token_expires_at = now()->addMinutes(30);
        $user->save();

        return apiResponse(true, 200, "OTP verified", ['token' => $token]);
    }
    public function resetPassword(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'token' => 'required|string',
            'newPassword' => 'required|string|min:8|same:confirmPassword',
            'confirmPassword' => 'required|string|min:8'
        ]);

        if ($validator->fails()) {
            return apiResponse(false, 422, "Validation error", $validator->errors());
        }

        // Get all users with this email
        $users = User::where('email', $request->email)
            ->whereNotNull('otp_token')
            ->whereNotNull('otp_token_expires_at')
            ->get();

        if ($users->isEmpty()) {
            return apiResponse(false, 400, "Token expired or invalid");
        }

        $authenticatedUser = null;

        foreach ($users as $user) {
            // Check if token matches and is not expired
            if (Hash::check($request->token, $user->otp_token) && now()->lte($user->otp_token_expires_at)) {
                // Delete all existing tokens
                $user->tokens()->delete();

                // Update password and clear OTP data
                $user->password = Hash::make($request->newPassword);
                $user->otp = null;
                $user->otp_token = null;
                $user->otp_token_expires_at = null;
                $user->save();

                $authenticatedUser = $user;
                break; // Found the user, no need to continue
            }
        }

        if (!$authenticatedUser) {
            return apiResponse(false, 400, "Invalid token");
        }

        // Create new access token
        $newToken = $authenticatedUser->createToken('access_token')->plainTextToken;

        return apiResponse(true, 200, "Password reset successfully", [
            'access_token' => $newToken,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number,
                'gender' => $user->gender,
                'date_of_birth' => $user->date_of_birth,
                'zila' => $user->zila ?: null,
                'upazila' => $user->upazila ?: null,
            ],
        ]);
    }

    /**
     * Logout: Revoke current access token and refresh token
     */
    public function logout(Request $request) {
        // Revoke current Sanctum token
        $request->user()->currentAccessToken()->delete();

        return apiResponse(true, 200, "Logged out successfully");
    }
    /**
     * Get current authenticated user information
     */
    public function getUser(Request $request) {
        try {
            $user = $request->user();

            if (!$user) {
                return apiResponse(false, 401, "User not authenticated or token invalid");
            }

            // Load relationships
            $user->load(['zila', 'upazila', 'ips']);

            return apiResponse(true, 200, "User information retrieved successfully", [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'gender' => $user->gender,
                    'date_of_birth' => $user->date_of_birth,
                    'zila' => $user->zila ?: null,
                    'upazila' => $user->upazila ?: null,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ],
            ]);
        } catch (Exception $e) {
            return apiResponse(false, 500, "Failed to retrieve user information", [
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null,
            ]);
        }
    }

    public function getUserDetails($id) {
        // Load user with relations
        $user = User::with(['zila', 'upazila', 'images'])->find($id);

        if (!$user) {
            return apiResponse(false, 404, "User not found");
        }

        // Format images
        $images = $user->images->map(function ($img) {
            return [
                'id' => $img->id,
                'type' => $img->image_type,
                'url' => asset('storage/' . $img->image_path),
            ];
        });

        return apiResponse(true, 200, "User information retrieved successfully", [
            'user' => [
                'id'            => $user->id,
                'name'          => $user->name,
                'email'         => $user->email,
                'phone_number'  => $user->phone_number,
                'gender'        => $user->gender,
                'date_of_birth' => $user->date_of_birth,
                'zila'          => $user->zila ? [
                    'id'   => $user->zila->id,
                    'name' => $user->zila->name
                ] : null,
                'upazila'       => $user->upazila ? [
                    'id'   => $user->upazila->id,
                    'name' => $user->upazila->name
                ] : null,
                'images'        => $images,
                'created_at'    => $user->created_at,
                'updated_at'    => $user->updated_at,
            ],
        ]);
    }

    /**
     * Get all users by authenticated user's upazila
     */
    public function getUsersByUpazila(Request $request) {
        $user = $request->user();

        if (!$user) {
            return apiResponse(false, 401, "User not authenticated");
        }

        if (!$user->upazila_id) {
            return apiResponse(false, 400, "User does not have an upazila assigned");
        }

        $perPage = $request->input('per_page', 20);

        // Build complex query based on organization and roles
        $query = User::where('upazila_id', $user->upazila_id)
            ->where(function ($q) use ($user) {
                // 1. Load all normal users (not admin or donor) who have no organization
                $q->where(function ($sub) {
                    $sub->whereDoesntHave('admin')
                        ->whereDoesntHave('donar')
                        ->whereNull('organization_id');
                })
                    // 2. OR Load ANY user who is an Admin (regardless of organization)
                    ->orWhereHas('admin')
                    // 3. OR Load donors who belong to the same organization
                    ->orWhere(function ($sub) use ($user) {
                        $sub->has('donar')
                            ->where('organization_id', $user->organization_id);
                    });
            });

        // If per_page is -1, return all records
        if ($perPage == -1) {
            $perPage = $query->count();
            // Handle case where count is 0 to avoid division by zero in paginate
            if ($perPage == 0) $perPage = 1;
        }

        $users = $query->with(['zila', 'upazila', 'donar', 'admin', 'images'])
            ->latest()
            ->paginate($perPage);

        // Transform data
        $users->getCollection()->transform(function ($u) {
            $roles = $u->getRoleNames();
            $images = $u->images->map(function ($img) {
                return [
                    'id' => $img->id,
                    'type' => $img->image_type,
                    'url' => asset('storage/' . $img->image_path),
                ];
            });

            return [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'phone_number' => $u->phone_number,
                'gender' => $u->gender,
                'date_of_birth' => $u->date_of_birth,
                'roles' => $roles,
                'zila' => $u->zila ? [
                    'id' => $u->zila->id,
                    'name' => $u->zila->name,
                    'bn_name' => $u->zila->bn_name ?? null,
                ] : null,
                'upazila' => $u->upazila ? [
                    'id' => $u->upazila->id,
                    'name' => $u->upazila->name,
                    'bn_name' => $u->upazila->bn_name ?? null,
                ] : null,
                // Add donor info if exists
                'donor' => $u->donar ? [
                    'id' => $u->donar->id,
                    'blood_group' => $u->donar->blood_group,
                    'available' => $u->donar->available,
                    'status' => $u->donar->status,
                ] : null,
                // Add admin info if exists
                'admin' => $u->admin ? [
                    'id' => $u->admin->id,
                    'status' => $u->admin->status,
                ] : null,
                'images' => $images,
                'created_at' => $u->created_at,
            ];
        });

        return apiResponse(true, 200, "Users retrieved successfully", $users);
    }
}
