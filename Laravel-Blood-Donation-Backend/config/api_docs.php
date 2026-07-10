<?php
return [
	'examples' => [

		'POST api/v1/public/reminder-categories' => [
			'headers' => [
				'X-API-Key' => 'your-secret-key'
			]
		],

		// User login API
		'POST api/auth/login' => [
			'body' => [
				'email' => 'required|email|User email address',
				'password' => 'required|string|min:8|max:255|User password',
				'device_token' => 'optional|string|Device token for push notifications'
			],
			'description' => 'Authenticate user and receive access token. Old tokens are automatically deleted. Device token is registered/updated if provided. Returns user data with roles, location, and role-specific data (donor/admin profile).'
		],

		// Get authenticated user API (requires token)
		'GET api/v1/auth/user' => [
			// No body required — token is sent in Authorization header
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Get all users by upazila
		'GET api/v1/auth/users/by-upazila' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'per_page' => 'optional|integer|default:20|Number of items per page. Use -1 to return all records.'
			],
			'description' => 'Get all users belonging to the same upazila as the authenticated user. Includes donor and admin status, roles, and images.'
		],

		// Update user profile (legacy endpoint)
		'PUT api/v1/auth/user/update' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'name' => 'Updated Name',
				'email' => 'newemail@example.com',
				'phone_number' => '01812345678',
				'zila_id' => 2,
				'upazila_id' => 5,
				'date_of_birth' => '1995-05-15',
				'gender' => 'female'
			],
			'description' => 'Legacy endpoint for basic user profile update. Recommended to use the unified profile API instead.'
		],

		// Unified Profile API - Get Profile
		'GET api/v1/profile' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Get complete user profile with all role-specific data (donor, admin, normal-user). Returns user info, reminder categories, device count, and role-specific profiles.'
		],

		// Unified Profile API - Update Profile
		'PUT api/v1/profile/update' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				// Common user fields
				'name' => 'optional|string|max:255|Updated user name',
				'email' => 'optional|email|unique|User email address',
				'phone_number' => 'optional|string|unique|User phone number',
				'zila_id' => 'optional|integer|exists:zilas,id|District ID',
				'upazila_id' => 'optional|integer|exists:upazilas,id|Sub-district ID',
				'date_of_birth' => 'optional|date|before:today|User date of birth',
				'gender' => 'optional|enum:male,female|User gender',
				// Donor-specific fields (only if user has donor role)
				'donor_blood_group' => 'optional|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-|Blood group for donor profile',
				'is_available' => 'optional|boolean|Donor availability status',
				'last_donation_date' => 'optional|date|before_or_equal:today|Last donation date',
				'donar_profile_image' => 'optional|image|mimes:jpg,jpeg,png,webp|max:2048|Donor profile image',
				'profile_complete' => 'optional|string|in:yes,no|Profile completion status (yes if profile is complete, no otherwise)',
				// Admin-specific fields (only if user has admin role)
				'admin_blood_group' => 'optional|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-|Blood group for admin profile',
				'admin_profile_image' => 'optional|image|mimes:jpg,jpeg,png,webp|max:2048|Admin profile image',
				// Password change
				'current_password' => 'optional|required_with:new_password|string|min:8|Current password for verification (required only if changing password)',
				'new_password' => 'optional|required_with:current_password|string|min:8|confirmed|New password (required only if changing password)',
				'new_password_confirmation' => 'optional|string|min:8|New password confirmation (required when new_password is provided)',
				// Reminder categories
				'reminder_category_ids' => 'optional|array|Array of reminder category IDs',
				'reminder_category_ids.*' => 'exists:reminder_categories,id|Reminder category ID',
				// Device token
				'device_token' => 'optional|string|Firebase push notification device token'
			],
			'description' => 'Unified profile update API for all user types (donor, admin, normal-user). Automatically detects user roles and updates appropriate fields. Supports password change, reminder categories, and device token updates. All fields are optional - only send the fields you want to update.'
		],

		// Unified Profile API - Update Profile (PATCH method)
		'PATCH api/v1/profile/update' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				// Same as PUT api/v1/profile/update
				'name' => 'optional|string|max:255|Updated user name',
				'email' => 'optional|email|unique|User email address',
				'phone_number' => 'optional|string|unique|User phone number',
				'zila_id' => 'optional|integer|exists:zilas,id|District ID',
				'upazila_id' => 'optional|integer|exists:upazilas,id|Sub-district ID',
				'date_of_birth' => 'optional|date|before:today|User date of birth',
				'gender' => 'optional|enum:male,female|User gender',
				'donor_blood_group' => 'optional|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-|Blood group for donor profile',
				'is_available' => 'optional|boolean|Donor availability status',
				'last_donation_date' => 'optional|date|before_or_equal:today|Last donation date',
				'donar_profile_image' => 'optional|image|mimes:jpg,jpeg,png,webp|max:2048|Donor profile image',
				'profile_complete' => 'optional|string|in:yes,no|Profile completion status (yes if profile is complete, no otherwise)',
				'admin_blood_group' => 'optional|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-|Blood group for admin profile',
				'admin_profile_image' => 'optional|image|mimes:jpg,jpeg,png,webp|max:2048|Admin profile image',
				'current_password' => 'optional|required_with:new_password|string|min:8|Current password for verification (required only if changing password)',
				'new_password' => 'optional|required_with:current_password|string|min:8|confirmed|New password (required only if changing password)',
				'new_password_confirmation' => 'optional|string|min:8|New password confirmation (required when new_password is provided)',
				'reminder_category_ids' => 'optional|array|Array of reminder category IDs',
				'reminder_category_ids.*' => 'exists:reminder_categories,id|Reminder category ID',
				'device_token' => 'optional|string|Firebase push notification device token'
			],
			'description' => 'Same as PUT api/v1/profile/update. PATCH method alternative.'
		],

		// Logout (token required)
		'POST api/v1/auth/logout' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Update password
		'POST api/v1/auth/update-password' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'currentPassword' => 'oldPassword123',
				'newPassword' => 'newPassword123',
				'confirmPassword' => 'newPassword123'
			]
		],

		// Forgot password
		'POST api/auth/forgot-password' => [
			'email' => 'user@example.com'
		],

		// OTP verify
		'POST api/auth/otp-verify' => [
			'email' => 'user@example.com',
			'otp' => '123456'
		],

		// Reset password
		'POST api/auth/reset-password' => [
			'email' => 'user@example.com',
			'token' => '{otp_token_from_otp_verify}',
			'newPassword' => 'newPassword123',
			'confirmPassword' => 'newPassword123'
		], // Logout (token required)
		'POST api/v1/auth/logout' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Update password
		'POST api/v1/auth/update-password' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'currentPassword' => 'oldPassword123',
				'newPassword' => 'newPassword123',
				'confirmPassword' => 'newPassword123'
			]
		],

		// Forgot password
		'POST api/auth/forgot-password' => [
			'email' => 'user@example.com'
		],

		// OTP verify
		'POST api/auth/otp-verify' => [
			'email' => 'user@example.com',
			'otp' => '123456'
		],

		// Reset password
		'POST api/auth/reset-password' => [
			'email' => 'user@example.com',
			'token' => '{otp_token_from_otp_verify}',
			'newPassword' => 'newPassword123',
			'confirmPassword' => 'newPassword123'
		],
		// Create User API
		'POST api/v1/register' => [
			'body' => [
				'name' => 'John Doe',
				'email' => 'john@example.com',
				'phone_number' => '01712345678',
				'password' => 'secret123',
				'zila_id' => 1,
				'upazila_id' => 2,
				'date_of_birth' => '1990-01-01',
				'gender' => 'male',
				'device_ip' => 'device_ip',
				'device_token' => 'device_token_abc123',
				'reminder_category_ids' => [1, 2]
			]
		],
		// Create Blood Request
		'POST api/v1/blood-requests' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'patient_name' => 'John Doe',
				'blood_group_needed' => 'A+',
				'units_needed' => 2,
				'urgency' => 'High',
				'hospital_name' => 'Dhaka Medical College',
				'hospital_address' => 'Dhaka, Bangladesh',
				'contact_name' => 'Jane Doe',
				'contact_phone' => '017XXXXXXXX',
				'contact_email' => 'jane@example.com',
				'medical_reason' => 'Surgery',
				'required_by' => '2025-10-25',
				'zila_id' => 1,
				'upazila_id' => 5
			]
		],

		// Get All Blood Requests
		'GET api/v1/blood-requests' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'page' => 'optional|integer|default:1|Page number',
				'per_page' => 'optional|integer|default:15|max:100|Number of items per page'
			],
			'description' => 'Returns paginated list of blood requests. Shows: 1) Requests created by the authenticated user, 2) Requests where upazila_id matches user\'s upazila_id, 3) Requests where forward_to (JSON array) contains user\'s upazila_id. Results are sorted by most recent first.'
		],

		// Get Blood Requests by Status (Admin and Donor only)
		'GET api/v1/blood-requests/by-status' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'status' => 'required|string|in:pending,approved,rejected,in_progress,fulfilled|Filter by request status',
				'per_page' => 'optional|integer|min:1|max:100|default:15|Number of items per page'
			],
			'description' => 'Returns paginated list of blood requests filtered by status. Only accessible by admins and donors. Admins see all requests, donors see only requests from their location (upazila or zila).'
		],

		// Update Blood Request Status (Normal users cannot update)
		'PUT api/v1/blood-requests/{id}/status' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'status' => 'required|string|in:pending,approved,fulfilled,cancelled'
			],
			'description' => 'Update blood request status. Normal users cannot update status. Other roles (admin, etc.) can update status.'
		],

		// Forward Blood Request to Upazilas (Admin only)
		'POST api/v1/blood-requests/{id}/forward' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'upazila_ids' => 'required|array|min:1|Array of upazila IDs to forward the blood request to',
				'upazila_ids.*' => 'required|integer|exists:upazilas,id|Each upazila ID must exist in the database'
			],
			'description' => 'Forward a blood request to one or more upazilas. Only admins and super-admins can forward requests. The forward_to field will be updated with the provided upazila IDs (merged with existing ones to avoid duplicates). Admins in the newly forwarded upazilas will receive notifications. Users in those upazilas will see the request in their list.'
		],

		// Get Hero Slider Images (filtered by user's location)
		'GET api/v1/hero-sliders/images' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Returns hero slider images based on authenticated user\'s location. Shows: upazila-specific (if user has upazila) + zila-specific + global sliders'
		],

		// Emergency Contacts APIs
		// Get emergency contacts based on user's upazila
		'GET api/v1/emergencies' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Returns emergency contact numbers (fire service, police, hospital) for the authenticated user\'s upazila. User must have upazila_id assigned in their profile.'
		],

		// Create emergency contact (Admin only)
		'POST api/v1/emergencies' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'fire_service_number' => 'optional|string|max:20|Fire service emergency number',
				'police_number' => 'optional|string|max:20|Police emergency number',
				'hospital_number' => 'optional|string|max:20|Hospital emergency number'
			],
			'description' => 'Create emergency contact numbers for the authenticated admin\'s upazila. The upazila_id is automatically taken from the authenticated user\'s profile. Only admins and super-admins can create emergency contacts. User must have upazila_id assigned. At least one emergency number should be provided.'
		],

		// Statistics APIs
		// Get overall statistics
		'GET api/v1/statistics' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Returns overall statistics including total completed donations, total donors, and total upazilas. Requires authentication.'
		],

		// App Update APIs
		// Check for app updates (Public - No Authentication Required)
		'POST api/public/app/check-update' => [
			'body' => [
				'current_version_code' => 'required|integer|min:1|Current app version code (build number)',
				'platform' => 'required|string|in:android,ios|Platform type',
				'current_version' => 'optional|string|Current app version name (e.g., "1.0.0")',
				'android_version' => 'optional|integer|min:1|max:15|Android OS version (e.g., 8, 9, 10, 11, 12, 13, 14, 15)',
				'device_abi' => 'optional|string|in:arm64-v8a,armeabi-v7a,x86|Device ABI (Application Binary Interface). If provided, returns ABI-specific versions first, then global versions. If not provided, returns only global versions.'
			],
			'description' => 'Check for app updates. Public endpoint - no authentication required. Returns update information based on user location (if authenticated), Android version, and device ABI. Supports location-based updates (zila/upazila/global), Android version targeting, and device architecture targeting (arm64-v8a, armeabi-v7a, x86). If device_abi is not sent, only global versions (null ABI) are returned.'
		],

		// Check for app updates (Authenticated)
		'POST api/v1/app/check-update' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'current_version_code' => 'required|integer|min:1|Current app version code (build number)',
				'platform' => 'required|string|in:android,ios|Platform type',
				'current_version' => 'optional|string|Current app version name (e.g., "1.0.0")',
				'android_version' => 'optional|integer|min:1|max:15|Android OS version (e.g., 8, 9, 10, 11, 12, 13, 14, 15)',
				'device_abi' => 'optional|string|in:arm64-v8a,armeabi-v7a,x86|Device ABI (Application Binary Interface). If provided, returns ABI-specific versions first, then global versions. If not provided, returns only global versions.'
			],
			'description' => 'Check for app updates. Authenticated endpoint - uses user location (zila_id, upazila_id) for location-based updates. Returns update information based on user location, Android version, and device ABI. Supports location-based updates (upazila-specific > zila-specific > global), Android version targeting, and device architecture targeting. If device_abi is not sent, only global versions (null ABI) are returned.'
		],

		// Get all app versions (Admin)
		'GET api/v1/app/versions' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'platform' => 'optional|string|in:android,ios|default:android|Filter by platform'
			],
			'description' => 'Get all app versions for a platform. Requires authentication. Returns all versions (active and inactive) ordered by version_code descending.'
		],

		// Create new app version (Admin)
		'POST api/v1/app/versions' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'version' => 'required|string|max:50|Version name (e.g., "1.2.0")',
				'version_code' => 'required|integer|min:1|unique|Version code (build number, must be unique per platform)',
				'platform' => 'required|string|in:android,ios|Platform type',
				'download_url' => 'required|url|Public URL where APK/IPA can be downloaded',
				'update_type' => 'required|string|in:force,optional|Update type (force = mandatory, optional = user can skip)',
				'changelog' => 'optional|string|Brief summary of changes',
				'release_notes' => 'optional|string|Detailed release notes',
				'file_size' => 'optional|integer|min:0|File size in bytes',
				'is_active' => 'optional|boolean|default:true|Whether this version is active and available for updates',
				'zila_id' => 'optional|integer|exists:zilas,id|Target specific district (null = global)',
				'upazila_id' => 'optional|integer|exists:upazilas,id|Target specific upazila (null = global or zila-specific)',
				'min_android_version' => 'optional|integer|min:1|max:15|Minimum Android OS version (e.g., 8 for Android 8.0)',
				'max_android_version' => 'optional|integer|min:1|max:15|gte:min_android_version|Maximum Android OS version',
				'supported_android_versions' => 'optional|array|Specific Android versions supported (e.g., [8, 9, 11])',
				'supported_android_versions.*' => 'integer|min:1|max:15|Each Android version in the array',
				'device_abi' => 'optional|string|in:arm64-v8a,armeabi-v7a,x86|Device ABI targeting. Leave empty (null) for global version that works on all architectures. Set to specific ABI (arm64-v8a, armeabi-v7a, x86) to target specific device architectures.'
			],
			'description' => 'Create a new app version. Requires authentication (admin). Supports location-based targeting (zila/upazila/global), Android version targeting (min/max range or specific versions), and device ABI targeting. If supported_android_versions is provided, it overrides min/max_android_version. If device_abi is null, the version is global and works on all architectures. If device_abi is set, only devices with that ABI will receive this version (with fallback to global versions).'
		],

		// Update app version (Admin)
		'PUT api/v1/app/versions/{id}' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'version' => 'optional|string|max:50|Version name',
				'version_code' => 'optional|integer|min:1|unique|Version code (must be unique per platform)',
				'platform' => 'optional|string|in:android,ios|Platform type',
				'download_url' => 'optional|url|Public URL where APK/IPA can be downloaded',
				'update_type' => 'optional|string|in:force,optional|Update type',
				'changelog' => 'optional|string|Brief summary of changes',
				'release_notes' => 'optional|string|Detailed release notes',
				'file_size' => 'optional|integer|min:0|File size in bytes',
				'is_active' => 'optional|boolean|Whether this version is active',
				'zila_id' => 'optional|integer|exists:zilas,id|Target specific district',
				'upazila_id' => 'optional|integer|exists:upazilas,id|Target specific upazila',
				'min_android_version' => 'optional|integer|min:1|max:15|Minimum Android OS version',
				'max_android_version' => 'optional|integer|min:1|max:15|gte:min_android_version|Maximum Android OS version',
				'supported_android_versions' => 'optional|array|Specific Android versions supported',
				'supported_android_versions.*' => 'integer|min:1|max:15|Each Android version in the array',
				'device_abi' => 'optional|string|in:arm64-v8a,armeabi-v7a,x86|Device ABI targeting. Leave empty (null) for global version that works on all architectures.'
			],
			'description' => 'Update an existing app version. Requires authentication (admin). All fields are optional - only send the fields you want to update. Supports device ABI targeting: set to null for global version, or specific ABI (arm64-v8a, armeabi-v7a, x86) for architecture-specific versions.'
		],

		// Get All Notifications
		'GET api/v1/notifications' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'per_page' => 'optional|integer|default:20',
				'is_read' => 'optional|boolean|null=all, true=read only, false=unread only',
				'type' => 'optional|string|filter by notification type'
			]
		],

		// Get Unread Notification Count
		'GET api/v1/notifications/unread-count' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Mark Notification as Read
		'PUT api/v1/notifications/{id}/read' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Mark All Notifications as Read
		'PUT api/v1/notifications/mark-all-read' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Send Notification to User (Admin)
		'POST api/v1/send-notification-to-user' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'user_id' => 'required|integer|exists:users,id|The ID of the user to send notification to',
				'title'   => 'required|string|Notification title',
				'body'    => 'required|string|Notification body/message',
				'data'    => 'optional|array|Additional data to include in the notification payload'
			],
			'description' => 'Send a push notification to a specific user. Requires authentication. The notification will be saved to the database and sent via Firebase Cloud Messaging to all registered devices of the user. Returns error if user has no registered device tokens. The notification data automatically includes route=notifications for mobile app navigation.'
		],

		'GET api/user-by-ip' => [
			'body' => [
				'device_ip' => 'required|string',
				'device_token' => 'nullable|string',
			]
		],

		// Donor APIs
		// Get list of donors from same district/upazila
		'GET api/v1/donar' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'page' => 'optional|integer|default:1|Page number. Use -1 to get all donors without pagination',
				'per_page' => 'optional|integer|default:15|max:100|Number of items per page (ignored if page=-1)'
			],
			'description' => 'Returns list of donors. Regular users see donors from the same district (zila) as the authenticated user. Admin users see donors from the same upazila as the authenticated user. If page is set to -1, returns all matching donors without pagination. Admin users must have upazila_id assigned.'
		],


		// Get specific donor details
		'GET api/v1/donar/{id}' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Create or register as a donor
		'POST api/v1/donar' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'blood_group' => 'required|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-|Blood group',
				'last_donated_at' => 'optional|date|Last donation date',
				'is_available' => 'optional|boolean|Donor availability status',
				'donar_profile_image' => 'optional|image|mimes:jpg,jpeg,png,webp|max:2048|Donor profile image',
				'email' => 'required|email|unique|User email address (will update user email if provided)',
				'blood_request_id' => 'optional|exists:blood_requests,id|If provided, the donor will be marked as a temporary donor (is_temporary_donor = "yes")'
			],
			'description' => 'Create or register the authenticated user as a donor. If email is provided, it will be updated for the user. The user\'s is_donar_request field will be set to "yes". If blood_request_id is provided, the donor will be marked as a temporary donor (is_temporary_donor will be set to "yes"), otherwise it will be set to "no". Response includes is_temporary_donor field which contains the blood_request_id if provided, or empty string if not.'
		],

		// Get donors request list by authenticated user's upazila
		'GET api/v1/donars/reques_list' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'page' => 'optional|integer|default:1|Page number',
				'per_page' => 'optional|integer|default:15|max:100|Number of items per page',
				'blood_group' => 'optional|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-|Filter by blood group',
				'available' => 'optional|boolean|true,false|Filter by availability status',
				'status' => 'optional|string|in:pending,approved,rejected|Filter by donor status'
			],
			'description' => 'Returns paginated list of donor requests (users with is_donar_request="yes") from the same upazila as the authenticated user. Supports filtering by blood group, availability, and status. User must have upazila_id assigned.'
		],

		// Update donor status (Admin only)
		'POST api/v1/donars/update-status' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'id' => 'required|exists:donars,id|The donor profile ID to update',
				'status' => 'nullable|string|in:pending,approved,rejected|The new status for the donor profile'
			],
			'description' => 'Update donor status. Only admins can update donor status. If status is set to "approved", the user will be assigned the "donor" role.'
		],

		// Update donor profile
		'PUT api/v1/donar/{id}' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'last_donated_at' => 'nullable|date',
				'is_available' => 'nullable|boolean',
				'blood_group' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
				'donar_profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
				'status' => 'nullable|string|in:pending,approved,rejected'
			],
			'description' => 'Update donor profile. Users can only update their own profile. Status field can only be updated by admins. All other fields can be updated by the donor.'
		],

		// Delete donor (Admin only)
		'DELETE api/v1/donar/{id}' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Only admins can delete donors'
		],

		// Donation APIs
		// Create donation and fulfill blood request
		'POST api/v1/donations' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'blood_request_id' => 'required|exists:blood_requests,id|The ID of the blood request to fulfill',
				'donation_date' => 'required|date|The date of the donation',
				'donar_id' => 'nullable|exists:donars,id|Admin can specify which donor. Regular users must use their own donor profile ID.',
				'status' => 'required|string|in:pending,processing,completed,cancelled|The status of the donation',
				'location' => 'required|string|max:255|Donation location address',
				'hospital_name' => 'required|string|max:255|Hospital name where donation will take place',
				'notes' => 'nullable|string|Additional notes about the donation',
				'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|Donation image (optional)'
			],
			'description' => 'Create a donation and fulfill a blood request. Admins can create donations for any donor by specifying donar_id, or for themselves if they have a donor profile. Regular users can only create donations for themselves using their own donor profile ID. Blood group must match between donor and request. If donation status is "completed", the blood request will be marked as "fulfilled" and donor stats will be updated. Note: Admin users without a donor profile must specify a donar_id. Image field is optional and accepts jpg, jpeg, png, or webp formats with max size of 2MB.'
		],

		// Update donation status
		'PUT api/v1/donations/{id}/status' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'status' => 'required|string|in:pending,processing,completed,cancelled|The new status for the donation'
			],
			'description' => 'Update donation status. Admins can update any donation status. Donors can update their own donation status. When status is changed to "completed", the blood request will be marked as "fulfilled" and donor stats will be updated automatically. If status is changed from "completed" to something else, donor stats will be decremented.'
		],

		// Update donation details (including image)
		'POST api/v1/donations/{id}' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'donation_date' => 'optional|date|The date of the donation',
				'location' => 'optional|string|max:255|Donation location address',
				'hospital_name' => 'optional|string|max:255|Hospital name where donation took place',
				'notes' => 'optional|string|Additional notes about the donation',
				'status' => 'optional|string|in:pending,processing,completed,cancelled|The status of the donation',
				'image' => 'optional|image|mimes:jpg,jpeg,png,webp|max:2048|Donation image (optional). If provided, old image will be deleted and replaced with new one.'
			],
			'description' => 'Update donation details including image. Admins can update any donation. Donors can update their own donations. All fields are optional - only send the fields you want to update. If image is provided, the old image will be automatically deleted. If status is updated to "completed", the blood request will be marked as "fulfilled" and donor stats will be updated. If status is changed from "completed" to something else, donor stats will be decremented.'
		],

		// Get donations by status
		'GET api/v1/donations/by-status' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'status' => 'optional|string|in:pending,processing,completed,cancelled|Filter donations by status. If not provided, returns all donations.',
				'page' => 'optional|integer|min:1|default:1|Page number for pagination',
				'per_page' => 'optional|integer|min:1|max:100|default:15|Number of items per page'
			],
			'description' => 'Get donations filtered by status. Admins see all donations from their upazila (filtered by status if provided). Donors see only their own donations (filtered by status if provided). Only admins and donors can access this endpoint.'
		],

		// Like/React to a donation
		'POST api/v1/donations/{id}/like' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'reaction' => 'optional|string|in:like,love,celebrate,support|default:like|Type of reaction'
			],
			'description' => 'Like or react to a donation. If user already reacted with the same reaction, it will be removed (unlike). If user reacted with a different reaction, it will be updated. Anyone can like/react to donations. Returns the updated likes count.'
		],

		// Comment on a donation
		'POST api/v1/donations/{id}/comment' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'comment' => 'required|string|max:1000|Comment text'
			],
			'description' => 'Add a comment to a donation. Anyone can comment on donations. Maximum comment length is 1000 characters. Returns the updated comments count.'
		],

		// Get all likes for a donation
		'GET api/v1/donations/{id}/likes' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'page' => 'optional|integer|min:1|default:1|Page number for pagination',
				'per_page' => 'optional|integer|min:1|max:100|default:20|Number of items per page'
			],
			'description' => 'Get all likes/reactions for a specific donation. Likes are returned in reverse chronological order (newest first).'
		],

		// Get all comments for a donation
		'GET api/v1/donations/{id}/comments' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'page' => 'optional|integer|min:1|default:1|Page number for pagination',
				'per_page' => 'optional|integer|min:1|max:100|default:20|Number of items per page'
			],
			'description' => 'Get all comments for a specific donation. Comments are returned in reverse chronological order (newest first).'
		],

		// Newsfeed APIs
		// Get newsfeed - completed donations based on user's zila
		'GET api/v1/newsfeed' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'query_params' => [
				'page' => 'optional|integer|min:1|default:1|Page number for pagination',
				'per_page' => 'optional|integer|min:1|max:100|default:15|Number of items per page'
			],
			'description' => 'Get newsfeed showing all completed donations from users in the same district (zila) as the authenticated user. Returns donations with like counts, comment counts, recent likes, and recent comments. Includes user interaction status (whether current user liked/commented). To like or comment on donations, use the donation-specific endpoints: POST /api/v1/donations/{id}/like and POST /api/v1/donations/{id}/comment'
		],

		// Admin APIs
		// Get list of admins from same district
		'GET api/v1/admins' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Returns list of admins from the same district (zila) as the authenticated user'
		],

		// Create admin profile
		'POST api/v1/admins' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'blood_group' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
				'admin_profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
			]
		],

		// Get specific admin details
		'GET api/v1/admins/{id}' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			]
		],

		// Organization APIs
		// Get organizations based on user's upazila
		'GET api/v1/organizations' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Returns list of organizations from the same upazila as the authenticated user. User must have upazila_id assigned in their profile. Response includes organization details with full image URL.'
		],

		// Get specific organization details
		'GET api/v1/organizations/{id}' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'description' => 'Returns details of a specific organization including zila, upazila, and associated users. Response includes full image URL.'
		],

		// Assign Admin Role to User (Organization Admin only)
		'POST api/v1/organizations/assign-admin' => [
			'headers' => [
				'Authorization' => 'Bearer {access_token}'
			],
			'body' => [
				'user_id' => 'required|integer|exists:users,id|The ID of the user to promote to admin'
			],
			'description' => 'Assign the "admin" role to a specific user and link them to the authenticated organization admin\'s organization. Only users with the "organization-admin" role can perform this action. The target user will receive the "admin" role and their organization_id will be set to the requester\'s organization_id.'
		],

	],

	'responses' => [
		'POST api/v1/public/reminder-categories' => [
			'success' => true,
			'code' => 200,
			'message' => 'Reminder categories fetched successfully',
			'data' => [
				[
					'id' => 1,
					'name' => 'Normal',
					'description' => 'General reminders',
					'users_count' => 10
				],
				[
					'id' => 2,
					'name' => 'Diabetic',
					'description' => 'For diabetic users',
					'users_count' => 5
				]
			]
		],
		'POST api/auth/login' => [
			'success' => true,
			'code' => 200,
			'message' => 'Login successful',
			'data' => [
				'access_token' => '1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
				'token_type' => 'Bearer',
				'user' => [
					'id' => 1,
					'name' => 'John Doe',
					'email' => 'john@example.com',
					'phone_number' => '01712345678',
					'date_of_birth' => '1990-01-01',
					'gender' => 'male',
					'roles' => ['donor'],
					'role' => 'donor',
					'location' => [
						'zila' => [
							'id' => 1,
							'name' => 'Dhaka'
						],
						'upazila' => [
							'id' => 2,
							'name' => 'Dhanmondi'
						]
					],
					'donor' => [
						'id' => 1,
						'blood_group' => 'A+',
						'available' => true,
						'last_donation_date' => '2024-01-15',
						'total_donations' => 5,
						'status' => 'approved',
						'profile_complete' => 'yes',
						'profile_image' => 'http://example.com/storage/donars/image.jpg'
					]
				]
			],
			'notes' => [
				'For admin users, the response includes an "admin" object instead of "donor" object with fields: id, blood_group, status, profile_image.',
				'Location object is included only if user has zila_id or upazila_id assigned.',
				'Old tokens are automatically deleted when a new login occurs.',
				'Device token is registered/updated if provided in the request.',
				'profile_complete indicates whether the donor profile is complete (yes) or incomplete (no). It can be set manually via the profile update API.'
			],
			'error_examples' => [
				'user_not_found' => [
					'success' => false,
					'code' => 404,
					'message' => 'User not found with this email'
				],
				'incorrect_password' => [
					'success' => false,
					'code' => 401,
					'message' => 'Incorrect password'
				],
				'validation_failed' => [
					'success' => false,
					'code' => 422,
					'message' => 'Validation failed',
					'data' => [
						'errors' => [
							'email' => ['The email field is required.'],
							'password' => ['The password must be at least 8 characters.']
						]
					]
				]
			]
		],
		// Authenticated user info response
		'GET api/v1/auth/user' => [
			'success' => true,
			'code' => 200,
			'message' => 'User information retrieved successfully',
			'data' => [
				'user' => [
					'id' => 1,
					'name' => 'Updated Name',
					'email' => 'newemail@example.com',
					'phone_number' => '01812345678',
					'gender' => 'female',
					'date_of_birth' => '1995-05-15',
					'zila' => ['id' => 2, 'name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম'],
					'upazila' => ['id' => 5, 'name' => 'Patiya', 'bn_name' => 'পটিয়া']
				]
			]
		],

		// Get users by upazila response
		'GET api/v1/auth/users/by-upazila' => [
			'success' => true,
			'code' => 200,
			'message' => 'Users retrieved successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 20,
				'total' => 50,
				'data' => [
					[
						'id' => 1,
						'name' => 'John Doe',
						'email' => 'john@example.com',
						'phone_number' => '01712345678',
						'gender' => 'male',
						'date_of_birth' => '1990-01-01',
						'roles' => ['donor'],
						'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
						'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
						'donor' => [
							'id' => 1,
							'blood_group' => 'A+',
							'available' => true,
							'status' => 'approved'
						],
						'images' => [
							[
								'id' => 1,
								'type' => 'profile',
								'url' => 'http://example.com/storage/users/profile1.jpg'
							]
						],
						'created_at' => '2024-01-01T00:00:00.000000Z'
					]
				]
			]
		],
		// Update user profile response (legacy)
		'PUT api/v1/user/update' => [
			'success' => true,
			'code' => 200,
			'message' => 'Profile updated successfully',
			'data' => [
				'user' => [
					'id' => 1,
					'name' => 'Updated Name',
					'email' => 'newemail@example.com',
					'phone_number' => '01812345678',
					'gender' => 'female',
					'date_of_birth' => '1995-05-15',
					'zila' => ['id' => 2, 'name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম'],
					'upazila' => ['id' => 5, 'name' => 'Patiya', 'bn_name' => 'পটিয়া']
				]
			]
		],

		// Get Profile Response (Unified Profile API)
		'GET api/v1/profile' => [
			'success' => true,
			'code' => 200,
			'message' => 'Profile retrieved successfully',
			'data' => [
				'user' => [
					'id' => 1,
					'name' => 'John Doe',
					'email' => 'john@example.com',
					'phone_number' => '01712345678',
					'gender' => 'male',
					'date_of_birth' => '1990-01-01',
					'type' => null,
					'roles' => ['donor'],
					'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
					'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
					'created_at' => '2024-01-01T00:00:00.000000Z',
					'updated_at' => '2024-01-01T00:00:00.000000Z'
				],
				'reminder_categories' => [
					['id' => 1, 'name' => 'Blood Donation Reminder', 'description' => 'Regular donation reminders'],
					['id' => 2, 'name' => 'Monthly Checkup', 'description' => 'Monthly health check reminders']
				],
				'devices_count' => 2,
				'donor' => [
					'id' => 1,
					'blood_group' => 'A+',
					'available' => true,
					'last_donation_date' => '2023-12-01',
					'total_donations' => 5,
					'status' => 'approved',
					'profile_complete' => 'yes',
					'profile_image' => 'http://domain.com/storage/donars/image.jpg'
				]
			],
			'notes' => [
				'For admin users, the response includes an "admin" object instead of "donor" object.',
				'For normal users without donor/admin roles, only the "user" object and basic fields are returned.',
				'reminder_categories contains all categories the user is subscribed to.',
				'devices_count shows the number of registered device tokens (actual tokens are not returned for security).'
			]
		],

		// Update Profile Response (Unified Profile API)
		'PUT api/v1/profile/update' => [
			'success' => true,
			'code' => 200,
			'message' => 'Profile updated successfully',
			'data' => [
				'user' => [
					'id' => 1,
					'name' => 'John Doe',
					'email' => 'john@example.com',
					'phone_number' => '01712345678',
					'gender' => 'male',
					'date_of_birth' => '1990-01-01',
					'type' => null,
					'roles' => ['donor'],
					'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
					'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
					'created_at' => '2024-01-01T00:00:00.000000Z',
					'updated_at' => '2024-01-02T10:30:00.000000Z'
				],
				'reminder_categories' => [
					['id' => 1, 'name' => 'Blood Donation Reminder', 'description' => 'Regular donation reminders'],
					['id' => 3, 'name' => 'Emergency Alerts', 'description' => 'Emergency blood request alerts']
				],
				'devices_count' => 3,
				'donor' => [
					'id' => 1,
					'blood_group' => 'A+',
					'available' => true,
					'last_donation_date' => '2024-01-15',
					'total_donations' => 5,
					'status' => 'approved',
					'profile_complete' => 'yes',
					'profile_image' => 'http://domain.com/storage/donars/image.jpg'
				]
			],
			'notes' => [
				'Response structure is the same as GET api/v1/profile.',
				'Only updated fields are reflected in the response.',
				'If password is updated, all old tokens are automatically revoked for security.',
				'Reminder categories are synced (replaced) with the provided array.',
				'Device token updates are reflected in devices_count.'
			],
			'error_examples' => [
				'validation_failed' => [
					'success' => false,
					'code' => 422,
					'message' => 'Validation failed',
					'data' => [
						'errors' => [
							'email' => ['The email has already been taken.'],
							'donor_blood_group' => ['The selected donor blood group is invalid.']
						]
					]
				],
				'incorrect_password' => [
					'success' => false,
					'code' => 401,
					'message' => 'Current password is incorrect',
					'data' => [
						'errors' => [
							'current_password' => ['The current password is incorrect.']
						]
					]
				],
				'unauthenticated' => [
					'success' => false,
					'code' => 401,
					'message' => 'User not authenticated'
				]
			]
		],

		// Update Profile Response (PATCH method)
		'PATCH api/v1/profile/update' => [
			'success' => true,
			'code' => 200,
			'message' => 'Profile updated successfully',
			'data' => [
				'user' => [
					'id' => 1,
					'name' => 'John Doe Updated',
					'email' => 'john@example.com',
					'phone_number' => '01712345678',
					'gender' => 'male',
					'date_of_birth' => '1990-01-01',
					'type' => null,
					'roles' => ['donor'],
					'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
					'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
					'created_at' => '2024-01-01T00:00:00.000000Z',
					'updated_at' => '2024-01-02T10:35:00.000000Z'
				],
				'reminder_categories' => [
					['id' => 1, 'name' => 'Blood Donation Reminder', 'description' => 'Regular donation reminders']
				],
				'devices_count' => 2,
				'donor' => [
					'id' => 1,
					'blood_group' => 'A+',
					'available' => true,
					'last_donation_date' => '2024-01-15',
					'total_donations' => 5,
					'status' => 'approved',
					'profile_complete' => 'yes',
					'profile_image' => 'http://domain.com/storage/donars/image.jpg'
				]
			],
			'notes' => [
				'Same response structure as PUT api/v1/profile/update.'
			]
		],
		// Logout
		'POST api/v1/auth/logout' => [
			'success' => true,
			'code' => 200,
			'message' => 'Logged out successfully',
			'data' => null
		],

		// Update password
		'POST api/v1/auth/update-password' => [
			'success' => true,
			'code' => 200,
			'message' => 'Password updated successfully',
			'data' => [
				'user' => [
					'id' => 1,
					'name' => 'Updated Name',
					'email' => 'newemail@example.com',
					'phone_number' => '01812345678',
					'gender' => 'female',
					'date_of_birth' => '1995-05-15',
					'zila' => ['id' => 2, 'name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম'],
					'upazila' => ['id' => 5, 'name' => 'Patiya', 'bn_name' => 'পটিয়া']
				]
			]
		],

		// Forgot password
		'POST api/auth/forgot-password' => [
			'success' => true,
			'code' => 200,
			'message' => 'OTP sent to your email',
			'data' => null
		],

		// OTP verify
		'POST api/auth/otp-verify' => [
			'success' => true,
			'code' => 200,
			'message' => 'OTP verified',
			'data' => [
				'token' => 'short_lived_otp_token'
			]
		],

		// Reset password
		'POST api/auth/reset-password' => [
			'success' => true,
			'code' => 200,
			'message' => 'Password reset successfully',
			'data' => null
		], // Logout
		'POST api/v1/auth/logout' => [
			'success' => true,
			'code' => 200,
			'message' => 'Logged out successfully',
			'data' => null
		],

		// Update password
		'POST api/v1/auth/update-password' => [
			'success' => true,
			'code' => 200,
			'message' => 'Password updated successfully',
			'data' => null
		],

		// Forgot password
		'POST api/auth/forgot-password' => [
			'success' => true,
			'code' => 200,
			'message' => 'OTP sent to your email',
			'data' => null
		],

		// OTP verify
		'POST api/auth/otp-verify' => [
			'success' => true,
			'code' => 200,
			'message' => 'OTP verified',
			'data' => [
				'token' => 'short_lived_otp_token'
			]
		],

		// Reset password
		'POST api/auth/reset-password' => [
			'success' => true,
			'code' => 200,
			'message' => 'Password reset successfully',
			'data' => null
		],
		// Location responses
		'GET api/public/zilas' => [
			'success' => true,
			'code' => 200,
			'message' => 'Zilas retrieved successfully',
			'data' => [
				['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
				['id' => 2, 'name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম']
			]
		],
		'GET api/public/zilas/{id}/upazilas' => [
			'success' => true,
			'code' => 200,
			'message' => 'Upazilas retrieved successfully',
			'data' => [
				['id' => 1, 'zila_id' => 1, 'name' => 'Savar', 'bn_name' => 'সাভার'],
				['id' => 2, 'zila_id' => 1, 'name' => 'Dhamrai', 'bn_name' => 'ধামরাই']
			]
		],
		// Response for Create User API
		'POST api/v1/register' => [
			'success' => true,
			'code' => 201,
			'message' => 'User created successfully',
			'data' => [
				'access_token' => "token",
				'token_type' => 'Bearer',
				'id' => 1,
				'name' => 'John Doe',
				'email' => 'john@example.com',
				'phone_number' => '01712345678',
				'zila_id' => 1,
				'upazila_id' => 2,
				'date_of_birth' => '1990-01-01',
				'gender' => 'male'
			]
		],
		// Get authenticated user API (requires token)
		'GET api/user-by-ip' => [
			'success' => true,
			'code' => 201,
			'message' => 'User created successfully',
			'data' => [
				'access_token' => "token",
				'token_type' => 'Bearer',
				'id' => 1,
				'name' => 'John Doe',
				'email' => 'john@example.com',
				'phone_number' => '01712345678',
				'zila_id' => 1,
				'upazila_id' => 2,
				'date_of_birth' => '1990-01-01',
				'gender' => 'male'
			]
		],
		// Create Blood Request Response
		'POST api/v1/blood-requests' => [
			'success' => true,
			'code' => 201,
			'message' => 'Blood request created successfully',
			'data' => [
				'id' => 1,
				'patient_name' => 'John Doe',
				'blood_group_needed' => 'A+',
				'units_needed' => 2,
				'urgency' => 'High',
				'hospital_name' => 'Dhaka Medical College',
				'hospital_address' => 'Dhaka, Bangladesh',
				'contact_name' => 'Jane Doe',
				'contact_phone' => '017XXXXXXXX',
				'contact_email' => 'jane@example.com',
				'medical_reason' => 'Surgery',
				'required_by' => '2025-10-25',
				'status' => 'pending',
				'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
				'upazila' => ['id' => 5, 'zila_id' => 1, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
				'created_at' => '2025-10-22T09:00:00.000000Z'
			]
		],

		// Get All Blood Requests Response
		'GET api/v1/blood-requests' => [
			'success' => true,
			'hasError' => false,
			'status' => 200,
			'message' => 'Blood requests fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 15,
				'total' => 50,
				'last_page' => 4,
				'from' => 1,
				'to' => 15,
				'next_page_url' => 'http://example.com/api/v1/blood-requests?page=2',
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 1,
						'patient_name' => 'John Doe',
						'blood_group_needed' => 'A+',
						'units_needed' => 2,
						'urgency' => 'High',
						'hospital_name' => 'Dhaka Medical College',
						'hospital_address' => 'Dhaka, Bangladesh',
						'contact_name' => 'Jane Doe',
						'contact_phone' => '017XXXXXXXX',
						'contact_email' => 'jane@example.com',
						'medical_reason' => 'Surgery',
						'required_by' => '2025-10-25',
						'status' => 'approved',
						'forward_to' => [1, 2, 3],
						'user' => [
							'id' => 1,
							'name' => 'John Doe',
							'email' => 'john@example.com'
						],
						'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
						'upazila' => ['id' => 5, 'zila_id' => 1, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
						'created_at' => '2025-10-22T09:00:00.000000Z'
					],
					[
						'id' => 2,
						'patient_name' => 'Alice Smith',
						'blood_group_needed' => 'B-',
						'units_needed' => 1,
						'urgency' => 'Medium',
						'hospital_name' => 'Chittagong Hospital',
						'hospital_address' => 'Chattogram, Bangladesh',
						'contact_name' => 'Bob Smith',
						'contact_phone' => '018XXXXXXXX',
						'contact_email' => 'bob@example.com',
						'medical_reason' => null,
						'required_by' => '2025-10-27',
						'status' => 'approved',
						'user' => [
							'id' => 2,
							'name' => 'Alice Smith',
							'email' => 'alice@example.com'
						],
						'zila' => ['id' => 2, 'name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম'],
						'upazila' => ['id' => 12, 'zila_id' => 2, 'name' => 'Patiya', 'bn_name' => 'পটিয়া'],
						'created_at' => '2025-10-22T10:00:00.000000Z'
					]
				]
			]
		],

		// Get Blood Requests by Status Response
		'GET api/v1/blood-requests/by-status' => [
			'success' => true,
			'hasError' => false,
			'status' => 200,
			'message' => 'Blood requests fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 15,
				'total' => 30,
				'last_page' => 2,
				'from' => 1,
				'to' => 15,
				'next_page_url' => 'http://example.com/api/v1/blood-requests/by-status?status=in_progress&page=2',
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 1,
						'patient_name' => 'John Doe',
						'blood_group_needed' => 'A+',
						'units_needed' => 2,
						'urgency' => 'High',
						'hospital_name' => 'Dhaka Medical College',
						'hospital_address' => 'Dhaka, Bangladesh',
						'contact_name' => 'Jane Doe',
						'contact_phone' => '017XXXXXXXX',
						'contact_email' => 'jane@example.com',
						'medical_reason' => 'Surgery',
						'required_by' => '2025-10-25',
						'status' => 'in_progress',
						'user' => [
							'id' => 1,
							'name' => 'John Doe',
							'email' => 'john@example.com'
						],
						'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
						'upazila' => ['id' => 5, 'zila_id' => 1, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
						'donations' => [
							[
								'id' => 1,
								'donar_id' => 1,
								'blood_request_id' => 1,
								'donation_date' => '2025-10-24',
								'status' => 'pending',
								'location' => 'Dhaka Medical College',
								'hospital_name' => 'Dhaka Medical College',
								'recipient_name' => 'John Doe',
								'notes' => null
							]
						],
						'created_at' => '2025-10-22T09:00:00.000000Z'
					],
					[
						'id' => 2,
						'patient_name' => 'Alice Smith',
						'blood_group_needed' => 'B-',
						'units_needed' => 1,
						'urgency' => 'Medium',
						'hospital_name' => 'Chittagong Hospital',
						'hospital_address' => 'Chattogram, Bangladesh',
						'contact_name' => 'Bob Smith',
						'contact_phone' => '018XXXXXXXX',
						'contact_email' => 'bob@example.com',
						'medical_reason' => null,
						'required_by' => '2025-10-27',
						'status' => 'in_progress',
						'user' => [
							'id' => 2,
							'name' => 'Alice Smith',
							'email' => 'alice@example.com'
						],
						'zila' => ['id' => 2, 'name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম'],
						'upazila' => ['id' => 12, 'zila_id' => 2, 'name' => 'Patiya', 'bn_name' => 'পটিয়া'],
						'donations' => [],
						'created_at' => '2025-10-22T10:00:00.000000Z'
					]
				]
			]
		],

		// Update Blood Request Status Response
		'PUT api/v1/blood-requests/{id}/status' => [
			'success' => true,
			'hasError' => false,
			'status' => 200,
			'message' => 'Blood request status updated successfully',
			'data' => [
				'id' => 1,
				'patient_name' => 'John Doe',
				'blood_group_needed' => 'A+'
			]
		],

		// Forward Blood Request Response
		'POST api/v1/blood-requests/{id}/forward' => [
			'success' => true,
			'status' => 200,
			'message' => 'Blood request forwarded successfully',
			'data' => [
				'blood_request' => [
					'id' => 1,
					'patient_name' => 'John Doe',
					'blood_group_needed' => 'A+',
					'units_needed' => 2,
					'urgency' => 'urgent',
					'status' => 'approved',
					'forward_to' => [1, 2, 3],
					'user' => [
						'id' => 5,
						'name' => 'Request Creator',
						'phone_number' => '01712345678'
					],
					'zila' => [
						'id' => 1,
						'name' => 'Dhaka'
					],
					'upazila' => [
						'id' => 2,
						'name' => 'Dhanmondi'
					]
				],
				'forwarded_to' => [1, 2, 3],
				'new_upazilas' => [1, 2, 3]
			],
			'error_examples' => [
				'access_denied' => [
					'success' => false,
					'status' => 403,
					'message' => 'Access denied. Only admins can forward blood requests.'
				],
				'validation_failed' => [
					'success' => false,
					'status' => 422,
					'message' => 'Validation failed',
					'data' => [
						'errors' => [
							'upazila_ids' => ['The upazila ids field is required.'],
							'upazila_ids.0' => ['The selected upazila ids.0 is invalid.']
						]
					]
				],
				'not_found' => [
					'success' => false,
					'status' => 404,
					'message' => 'No query results for model [Modules\\Genarel\\Models\\BloodRequest] {id}'
				]
			]
		],

		// Get Hero Slider Images Response
		'GET api/v1/hero-sliders/images' => [
			'success' => true,
			'code' => 200,
			'message' => 'Hero slider images fetched successfully',
			'data' => [
				[
					'id' => 1,
					'image_url' => 'http://example.com/storage/hero-sliders/slider1.jpg',
					'order' => 1,
					'zila' => 'Dhaka',
					'upazila' => 'Dhanmondi'
				],
				[
					'id' => 2,
					'image_url' => 'http://example.com/storage/hero-sliders/slider2.jpg',
					'order' => 2,
					'zila' => 'Dhaka',
					'upazila' => null
				],
				[
					'id' => 3,
					'image_url' => 'http://example.com/storage/hero-sliders/global-slider1.jpg',
					'order' => 3,
					'zila' => null,
					'upazila' => null
				]
			]
		],

		// Get All Notifications Response
		'GET api/v1/notifications' => [
			'success' => true,
			'code' => 200,
			'message' => 'Notifications fetched successfully',
			'data' => [
				'notifications' => [
					[
						'id' => 1,
						'user_id' => 1,
						'title' => 'Blood Donation Reminder',
						'message' => 'It\'s time for your next blood donation. Your contribution saves lives!',
						'type' => 'reminder',
						'data' => [
							'category_id' => 1,
							'category_name' => 'Normal',
							'send_type' => 'instant'
						],
						'is_read' => false,
						'created_at' => '2025-10-29T10:30:00.000000Z',
						'updated_at' => '2025-10-29T10:30:00.000000Z'
					],
					[
						'id' => 2,
						'user_id' => 1,
						'title' => 'Monthly Reminder',
						'message' => 'Don\'t forget your monthly blood donation appointment.',
						'type' => 'reminder',
						'data' => [
							'scheduled_reminder_id' => 5,
							'category_id' => 2,
							'category_name' => 'Regular Donor',
							'send_type' => 'scheduled',
							'frequency' => 'monthly'
						],
						'is_read' => true,
						'created_at' => '2025-10-28T08:15:00.000000Z',
						'updated_at' => '2025-10-28T09:20:00.000000Z'
					]
				],
				'pagination' => [
					'current_page' => 1,
					'last_page' => 3,
					'per_page' => 20,
					'total' => 45
				],
				'unread_count' => 12
			]
		],

		// Get Unread Count Response
		'GET api/v1/notifications/unread-count' => [
			'success' => true,
			'code' => 200,
			'message' => 'Unread count fetched successfully',
			'data' => [
				'unread_count' => 12
			]
		],

		// Mark Notification as Read Response
		'PUT api/v1/notifications/{id}/read' => [
			'success' => true,
			'code' => 200,
			'message' => 'Notification marked as read',
			'data' => [
				'notification' => [
					'id' => 1,
					'user_id' => 1,
					'title' => 'Blood Donation Reminder',
					'message' => 'It\'s time for your next blood donation.',
					'type' => 'reminder',
					'is_read' => true,
					'created_at' => '2025-10-29T10:30:00.000000Z',
					'updated_at' => '2025-10-29T11:15:00.000000Z'
				]
			]
		],

		// Mark All Notifications as Read Response
		'PUT api/v1/notifications/mark-all-read' => [
			'success' => true,
			'code' => 200,
			'message' => 'All notifications marked as read',
			'data' => null
		],

		// Donor API Responses
		// Get list of donors
		'GET api/v1/donar' => [
			'success' => true,
			'hasError' => false,
			'status' => 200,
			'message' => 'Donor list fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 15,
				'total' => 45,
				'last_page' => 3,
				'from' => 1,
				'to' => 15,
				'next_page_url' => 'http://example.com/api/v1/donar?page=2',
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 1,
						'name' => 'John Doe',
						'email' => 'john@example.com',
						'phone_number' => '01712345678',
						'date_of_birth' => '1990-01-01',
						'gender' => 'male',
						'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
						'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
						'donar' => [
							'id' => 1,
							'user_id' => 1,
							'blood_group' => 'A+',
							'available' => true,
							'last_donation_date' => '2025-09-15',
							'total_donations' => 5,
							'donar_profile_image' => 'donars/profile1.jpg',
							'image_url' => 'http://example.com/storage/donars/profile1.jpg'
						]
					],
					[
						'id' => 2,
						'name' => 'Jane Smith',
						'email' => 'jane@example.com',
						'phone_number' => '01812345678',
						'date_of_birth' => '1992-05-20',
						'gender' => 'female',
						'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
						'upazila' => ['id' => 6, 'name' => 'Gulshan', 'bn_name' => 'গুলশান'],
						'donar' => [
							'id' => 2,
							'user_id' => 2,
							'blood_group' => 'B+',
							'available' => true,
							'last_donation_date' => null,
							'total_donations' => 0,
							'donar_profile_image' => null,
							'image_url' => null
						]
					]
				]
			]
		],

		// Create donor profile
		'POST api/v1/donar' => [
			'success' => true,
			'code' => 201,
			'message' => 'Donor created successfully',
			'data' => [
				'user' => [
					'id' => 3,
					'name' => 'Alice Johnson',
					'email' => 'alice@example.com',
					'phone_number' => '01912345678',
					'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
					'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি']
				],
				'donar' => [
					'id' => 3,
					'user_id' => 3,
					'blood_group' => 'O+',
					'available' => true,
					'last_donation_date' => '2025-08-10',
					'total_donations' => 0,
					'donar_profile_image' => 'donars/profile3.jpg'
				],
				'image_url' => 'http://example.com/storage/donars/profile3.jpg'
			]
		],

		// Get specific donor details
		'GET api/v1/donar/{id}' => [
			'success' => true,
			'code' => 200,
			'message' => 'Donor details fetched successfully',
			'data' => [
				'id' => 1,
				'name' => 'John Doe',
				'email' => 'john@example.com',
				'phone_number' => '01712345678',
				'date_of_birth' => '1990-01-01',
				'gender' => 'male',
				'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
				'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
				'donar' => [
					'id' => 1,
					'user_id' => 1,
					'blood_group' => 'A+',
					'available' => true,
					'last_donation_date' => '2025-09-15',
					'total_donations' => 5,
					'status' => 'approved',
					'donar_profile_image' => 'donars/profile1.jpg',
					'image_url' => 'http://example.com/storage/donars/profile1.jpg'
				]
			]
		],


		// Get donors request list response
		'GET api/v1/donars/reques_list' => [
			'success' => true,
			'hasError' => false,
			'status' => 200,
			'message' => 'Donors by upazila fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 15,
				'total' => 25,
				'last_page' => 2,
				'from' => 1,
				'to' => 15,
				'next_page_url' => 'http://example.com/api/v1/donars/reques_list?page=2&blood_group=A+',
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 1,
						'name' => 'John Doe',
						'email' => 'john@example.com',
						'phone_number' => '01712345678',
						'date_of_birth' => '1990-01-01',
						'gender' => 'male',
						'is_donar_request' => 'yes',
						'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
						'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
						'donar' => [
							'id' => 1,
							'user_id' => 1,
							'blood_group' => 'A+',
							'available' => true,
							'last_donation_date' => '2025-09-15',
							'total_donations' => 5,
							'status' => 'approved',
							'donar_profile_image' => 'donars/profile1.jpg',
							'image_url' => 'http://example.com/storage/donars/profile1.jpg'
						]
					],
					[
						'id' => 2,
						'name' => 'Jane Smith',
						'email' => 'jane@example.com',
						'phone_number' => '01812345678',
						'date_of_birth' => '1992-05-20',
						'gender' => 'female',
						'is_donar_request' => 'yes',
						'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
						'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
						'donar' => [
							'id' => 2,
							'user_id' => 2,
							'blood_group' => 'B+',
							'available' => false,
							'last_donation_date' => null,
							'total_donations' => 0,
							'status' => 'pending',
							'donar_profile_image' => null,
							'image_url' => null
						]
					]
				]
			]
		],

		// Update donor status response
		'POST api/v1/donars/update-status' => [
			'success' => true,
			'hasError' => false,
			'status' => 200,
			'message' => 'Donor profile updated successfully',
			'data' => [
				'donar' => [
					'id' => 1,
					'user_id' => 1,
					'blood_group' => 'A+',
					'available' => true,
					'last_donation_date' => '2025-09-15',
					'total_donations' => 5,
					'status' => 'approved',
					'donar_profile_image' => 'donars/profile1.jpg'
				]
			]
		],

		// Update donor profile response
		'PUT api/v1/donar/{id}' => [
			'success' => true,
			'hasError' => false,
			'status' => 200,
			'message' => 'Donor profile updated successfully',
			'data' => [
				'user' => [
					'id' => 1,
					'name' => 'John Doe',
					'email' => 'john@example.com',
					'phone_number' => '01712345678'
				],
				'donar' => [
					'id' => 1,
					'user_id' => 1,
					'blood_group' => 'A+',
					'available' => true,
					'last_donation_date' => '2025-10-01',
					'total_donations' => 5,
					'status' => 'approved',
					'donar_profile_image' => 'donars/profile1.jpg'
				],
				'image_url' => 'http://example.com/storage/donars/profile1.jpg'
			]
		],

		// Delete donor
		'DELETE api/v1/donar/{id}' => [
			'success' => true,
			'code' => 200,
			'message' => 'Donor deleted successfully',
			'data' => null
		],

		// Donation API Responses
		// Create donation response
		'POST api/v1/donations' => [
			'success' => true,
			'code' => 201,
			'message' => 'Donation created successfully',
			'data' => [
				'donation' => [
					'id' => 1,
					'donar_id' => 1,
					'blood_request_id' => 1,
					'donation_date' => '2025-10-25',
					'status' => 'pending',
					'location' => 'Dhaka Medical College',
					'hospital_name' => 'Dhaka Medical College',
					'recipient_name' => 'John Doe',
					'notes' => null,
					'image' => 'donations/donation_image.jpg',
					'created_at' => '2025-10-22T10:00:00.000000Z',
					'updated_at' => '2025-10-22T10:00:00.000000Z',
					'donar' => [
						'id' => 1,
						'user_id' => 1,
						'blood_group' => 'A+',
						'available' => true,
						'last_donation_date' => null,
						'total_donations' => 0,
						'status' => 'approved'
					]
				],
				'blood_request' => [
					'id' => 1,
					'patient_name' => 'John Doe',
					'blood_group_needed' => 'A+',
					'units_needed' => 2,
					'urgency' => 'High',
					'hospital_name' => 'Dhaka Medical College',
					'status' => 'in_progress',
					'created_at' => '2025-10-22T09:00:00.000000Z'
				],
				'donar' => [
					'id' => 1,
					'user_id' => 1,
					'blood_group' => 'A+',
					'available' => true,
					'last_donation_date' => null,
					'total_donations' => 0,
					'status' => 'approved'
				],
				'image_url' => 'http://example.com/storage/donations/donation_image.jpg'
			]
		],

		// Update donation status response
		'PUT api/v1/donations/{id}/status' => [
			'success' => true,
			'code' => 200,
			'message' => 'Donation status updated successfully',
			'data' => [
				'donation' => [
					'id' => 1,
					'donar_id' => 1,
					'blood_request_id' => 1,
					'donation_date' => '2025-10-25',
					'status' => 'completed',
					'location' => 'Dhaka Medical College',
					'hospital_name' => 'Dhaka Medical College',
					'recipient_name' => 'John Doe',
					'notes' => null,
					'image' => 'donations/donation_image.jpg',
					'created_at' => '2025-10-22T10:00:00.000000Z',
					'updated_at' => '2025-10-22T11:00:00.000000Z',
					'donar' => [
						'id' => 1,
						'user_id' => 1,
						'blood_group' => 'A+',
						'available' => true,
						'last_donation_date' => '2025-10-25',
						'total_donations' => 1,
						'status' => 'approved'
					],
					'bloodRequest' => [
						'id' => 1,
						'patient_name' => 'John Doe',
						'blood_group_needed' => 'A+',
						'units_needed' => 2,
						'urgency' => 'High',
						'hospital_name' => 'Dhaka Medical College',
						'status' => 'fulfilled',
						'created_at' => '2025-10-22T09:00:00.000000Z'
					]
				],
				'blood_request' => [
					'id' => 1,
					'patient_name' => 'John Doe',
					'blood_group_needed' => 'A+',
					'units_needed' => 2,
					'urgency' => 'High',
					'hospital_name' => 'Dhaka Medical College',
					'status' => 'fulfilled',
					'created_at' => '2025-10-22T09:00:00.000000Z'
				]
			]
		],

		// Update donation details response
		'POST api/v1/donations/{id}' => [
			'success' => true,
			'code' => 200,
			'message' => 'Donation updated successfully',
			'data' => [
				'donation' => [
					'id' => 1,
					'donar_id' => 1,
					'blood_request_id' => 1,
					'donation_date' => '2025-10-25',
					'status' => 'completed',
					'location' => 'Updated Location',
					'hospital_name' => 'Updated Hospital Name',
					'notes' => 'Updated notes about the donation',
					'image' => 'donations/updated_donation_image.jpg',
					'created_at' => '2025-10-22T10:00:00.000000Z',
					'updated_at' => '2025-10-22T12:00:00.000000Z',
					'donar' => [
						'id' => 1,
						'user_id' => 1,
						'blood_group' => 'A+',
						'available' => true,
						'last_donation_date' => '2025-10-25',
						'total_donations' => 1,
						'status' => 'approved',
						'user' => [
							'id' => 1,
							'name' => 'John Doe',
							'email' => 'john@example.com',
							'phone_number' => '01712345678'
						]
					],
					'bloodRequest' => [
						'id' => 1,
						'patient_name' => 'John Doe',
						'blood_group_needed' => 'A+',
						'units_needed' => 2,
						'urgency' => 'High',
						'hospital_name' => 'Dhaka Medical College',
						'status' => 'fulfilled',
						'created_at' => '2025-10-22T09:00:00.000000Z'
					]
				],
				'image_url' => 'http://example.com/storage/donations/updated_donation_image.jpg'
			]
		],

		// Get donations by status response
		'GET api/v1/donations/by-status' => [
			'success' => true,
			'code' => 200,
			'message' => 'Donations fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 15,
				'total' => 25,
				'last_page' => 2,
				'from' => 1,
				'to' => 15,
				'next_page_url' => 'http://example.com/api/v1/donations/by-status?status=pending&page=2',
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 1,
						'donar_id' => 1,
						'blood_request_id' => 1,
						'donation_date' => '2025-10-25',
						'status' => 'pending',
						'location' => 'Dhaka Medical College',
						'hospital_name' => 'Dhaka Medical College',
						'recipient_name' => 'John Doe',
						'notes' => null,
						'image' => 'donations/donation_image1.jpg',
						'image_url' => 'http://example.com/storage/donations/donation_image1.jpg',
						'created_at' => '2025-10-22T10:00:00.000000Z',
						'updated_at' => '2025-10-22T10:00:00.000000Z',
						'donar' => [
							'id' => 1,
							'user_id' => 1,
							'blood_group' => 'A+',
							'available' => true,
							'last_donation_date' => null,
							'total_donations' => 0,
							'status' => 'approved',
							'image_url' => 'http://example.com/storage/donars/profile1.jpg',
							'user_info' => [
								'id' => 1,
								'name' => 'John Doe',
								'email' => 'john@example.com',
								'phone_number' => '01712345678'
							]
						],
						'bloodRequest' => [
							'id' => 1,
							'patient_name' => 'John Doe',
							'blood_group_needed' => 'A+',
							'units_needed' => 2,
							'urgency' => 'High',
							'hospital_name' => 'Dhaka Medical College',
							'status' => 'in_progress',
							'created_at' => '2025-10-22T09:00:00.000000Z'
						]
					],
					[
						'id' => 2,
						'donar_id' => 2,
						'blood_request_id' => 2,
						'donation_date' => '2025-10-26',
						'status' => 'processing',
						'location' => 'Chittagong Hospital',
						'hospital_name' => 'Chittagong Hospital',
						'recipient_name' => 'Alice Smith',
						'notes' => 'Urgent donation',
						'image' => null,
						'image_url' => null,
						'created_at' => '2025-10-23T08:00:00.000000Z',
						'updated_at' => '2025-10-23T09:00:00.000000Z',
						'donar' => [
							'id' => 2,
							'user_id' => 2,
							'blood_group' => 'B+',
							'available' => true,
							'last_donation_date' => '2025-09-15',
							'total_donations' => 3,
							'status' => 'approved',
							'image_url' => null,
							'user_info' => [
								'id' => 2,
								'name' => 'Jane Smith',
								'email' => 'jane@example.com',
								'phone_number' => '01812345678'
							]
						],
						'bloodRequest' => [
							'id' => 2,
							'patient_name' => 'Alice Smith',
							'blood_group_needed' => 'B+',
							'units_needed' => 1,
							'urgency' => 'Medium',
							'hospital_name' => 'Chittagong Hospital',
							'status' => 'in_progress',
							'created_at' => '2025-10-23T07:00:00.000000Z'
						]
					]
				]
			]
		],

		// Like donation response
		'POST api/v1/donations/{id}/like' => [
			'success' => true,
			'code' => 201,
			'message' => 'Reaction added successfully',
			'data' => [
				'liked' => true,
				'reaction' => 'like',
				'likes_count' => 15
			],
			'notes' => [
				'If user already reacted with the same reaction, the response will have code 200 with message "Reaction removed successfully" and liked: false.',
				'If user reacted with a different reaction, the response will have code 200 with message "Reaction updated successfully" and the new reaction type.',
				'Response always includes the updated likes_count.'
			]
		],

		// Comment on donation response
		'POST api/v1/donations/{id}/comment' => [
			'success' => true,
			'code' => 201,
			'message' => 'Comment added successfully',
			'data' => [
				'id' => 1,
				'user_id' => 2,
				'user_name' => 'Jane Smith',
				'comment' => 'Great work! Thank you for saving a life.',
				'created_at' => '2025-10-22T11:10:00.000000Z',
				'comments_count' => 5
			]
		],

		// Get likes response
		'GET api/v1/donations/{id}/likes' => [
			'success' => true,
			'code' => 200,
			'message' => 'Likes fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 20,
				'total' => 15,
				'last_page' => 1,
				'from' => 1,
				'to' => 15,
				'next_page_url' => null,
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 15,
						'user_id' => 5,
						'user_name' => 'Bob Wilson',
						'reaction' => 'love',
						'created_at' => '2025-10-22T12:00:00.000000Z'
					],
					[
						'id' => 14,
						'user_id' => 4,
						'user_name' => 'Charlie Brown',
						'reaction' => 'like',
						'created_at' => '2025-10-22T11:50:00.000000Z'
					],
					[
						'id' => 1,
						'user_id' => 2,
						'user_name' => 'Jane Smith',
						'reaction' => 'like',
						'created_at' => '2025-10-22T11:10:00.000000Z'
					]
				]
			]
		],

		// Get comments response
		'GET api/v1/donations/{id}/comments' => [
			'success' => true,
			'code' => 200,
			'message' => 'Comments fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 20,
				'total' => 15,
				'last_page' => 1,
				'from' => 1,
				'to' => 15,
				'next_page_url' => null,
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 15,
						'user_id' => 5,
						'user_name' => 'Bob Wilson',
						'comment' => 'Latest comment',
						'created_at' => '2025-10-22T12:00:00.000000Z'
					],
					[
						'id' => 14,
						'user_id' => 4,
						'user_name' => 'Charlie Brown',
						'comment' => 'Amazing contribution!',
						'created_at' => '2025-10-22T11:50:00.000000Z'
					],
					[
						'id' => 1,
						'user_id' => 2,
						'user_name' => 'Jane Smith',
						'comment' => 'Great work! Thank you for saving a life.',
						'created_at' => '2025-10-22T11:10:00.000000Z'
					]
				]
			]
		],

		// Newsfeed API Responses
		// Get newsfeed response
		'GET api/v1/newsfeed' => [
			'success' => true,
			'code' => 200,
			'message' => 'Newsfeed fetched successfully',
			'data' => [
				'current_page' => 1,
				'per_page' => 15,
				'total' => 30,
				'last_page' => 2,
				'from' => 1,
				'to' => 15,
				'next_page_url' => 'http://example.com/api/v1/newsfeed?page=2',
				'prev_page_url' => null,
				'data' => [
					[
						'id' => 1,
						'donar_id' => 1,
						'blood_request_id' => 1,
						'donation_date' => '2025-10-25',
						'status' => 'completed',
						'location' => 'Dhaka Medical College',
						'hospital_name' => 'Dhaka Medical College',
						'notes' => null,
						'image' => 'donations/donation_image1.jpg',
						'image_url' => 'http://example.com/storage/donations/donation_image1.jpg',
						'created_at' => '2025-10-22T10:00:00.000000Z',
						'updated_at' => '2025-10-22T10:00:00.000000Z',
						'likes_count' => 15,
						'comments_count' => 5,
						'user_liked' => true,
						'user_reaction' => 'like',
						'recent_likes' => [
							[
								'id' => 1,
								'user_id' => 2,
								'user_name' => 'Jane Smith',
								'reaction' => 'like',
								'created_at' => '2025-10-22T11:00:00.000000Z'
							],
							[
								'id' => 2,
								'user_id' => 3,
								'user_name' => 'Alice Johnson',
								'reaction' => 'love',
								'created_at' => '2025-10-22T11:05:00.000000Z'
							]
						],
						'recent_comments' => [
							[
								'id' => 1,
								'user_id' => 2,
								'user_name' => 'Jane Smith',
								'comment' => 'Great work! Thank you for saving a life.',
								'created_at' => '2025-10-22T11:10:00.000000Z'
							],
							[
								'id' => 2,
								'user_id' => 3,
								'user_name' => 'Alice Johnson',
								'comment' => 'You are a hero!',
								'created_at' => '2025-10-22T11:15:00.000000Z'
							]
						],
						'donar' => [
							'id' => 1,
							'user_id' => 1,
							'blood_group' => 'A+',
							'available' => true,
							'last_donation_date' => '2025-10-25',
							'total_donations' => 5,
							'status' => 'approved',
							'image_url' => 'http://example.com/storage/donars/profile1.jpg',
							'user_info' => [
								'id' => 1,
								'name' => 'John Doe',
								'email' => 'john@example.com',
								'phone_number' => '01712345678'
							]
						],
						'bloodRequest' => [
							'id' => 1,
							'patient_name' => 'John Doe',
							'blood_group_needed' => 'A+',
							'hospital_name' => 'Dhaka Medical College',
							'status' => 'fulfilled'
						]
					]
				]
			]
		],

		// Admin API Responses
		// Get list of admins
		'GET api/v1/admins' => [
			'success' => true,
			'code' => 200,
			'message' => 'Admin list fetched successfully',
			'data' => [
				[
					'id' => 1,
					'name' => 'Admin User',
					'email' => 'admin@example.com',
					'phone_number' => '01712345678',
					'date_of_birth' => '1985-01-01',
					'gender' => 'male',
					'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
					'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
					'admin' => [
						'id' => 1,
						'user_id' => 1,
						'blood_group' => 'A+',
						'status' => 'active',
						'admin_profile_image' => 'admins/profile1.jpg',
						'image_url' => 'http://example.com/storage/admins/profile1.jpg'
					]
				],
				[
					'id' => 2,
					'name' => 'Second Admin',
					'email' => 'admin2@example.com',
					'phone_number' => '01812345678',
					'date_of_birth' => '1988-05-15',
					'gender' => 'female',
					'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
					'upazila' => ['id' => 6, 'name' => 'Gulshan', 'bn_name' => 'গুলশান'],
					'admin' => [
						'id' => 2,
						'user_id' => 2,
						'blood_group' => 'B+',
						'status' => 'active',
						'admin_profile_image' => null,
						'image_url' => null
					]
				]
			]
		],

		// Create admin profile
		'POST api/v1/admins' => [
			'success' => true,
			'code' => 201,
			'message' => 'Admin created successfully',
			'data' => [
				'user' => [
					'id' => 3,
					'name' => 'New Admin',
					'email' => 'newadmin@example.com',
					'phone_number' => '01912345678',
					'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
					'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
					'admin' => [
						'id' => 3,
						'user_id' => 3,
						'blood_group' => 'O+',
						'status' => 'active',
						'admin_profile_image' => 'admins/profile3.jpg'
					]
				],
				'admin' => [
					'id' => 3,
					'user_id' => 3,
					'blood_group' => 'O+',
					'status' => 'active',
					'admin_profile_image' => 'admins/profile3.jpg'
				],
				'image_url' => 'http://example.com/storage/admins/profile3.jpg'
			]
		],

		// Get specific admin details
		'GET api/v1/admins/{id}' => [
			'success' => true,
			'code' => 200,
			'message' => 'Admin details fetched successfully',
			'data' => [
				'id' => 1,
				'name' => 'Admin User',
				'email' => 'admin@example.com',
				'phone_number' => '01712345678',
				'date_of_birth' => '1985-01-01',
				'gender' => 'male',
				'zila' => ['id' => 1, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
				'upazila' => ['id' => 5, 'name' => 'Dhanmondi', 'bn_name' => 'ধানমন্ডি'],
				'admin' => [
					'id' => 1,
					'user_id' => 1,
					'blood_group' => 'A+',
					'status' => 'active',
					'admin_profile_image' => 'admins/profile1.jpg',
					'image_url' => 'http://example.com/storage/admins/profile1.jpg'
				]
			]
		],

		// Emergency Contacts API Responses
		// Get emergency contacts
		'GET api/v1/emergencies' => [
			'success' => true,
			'code' => 200,
			'message' => 'Emergency contacts retrieved successfully',
			'data' => [
				'id' => 1,
				'upazila' => [
					'id' => 1,
					'name' => 'Savar',
					'bn_name' => 'সাভার'
				],
				'fire_service_number' => '999',
				'police_number' => '999',
				'hospital_number' => '01712345678'
			],
			'error_examples' => [
				'user_upazila_not_found' => [
					'success' => false,
					'code' => 404,
					'message' => 'User upazila not found.',
					'data' => []
				],
				'emergency_not_found' => [
					'success' => false,
					'code' => 404,
					'message' => 'Emergency contacts not found for your upazila.',
					'data' => []
				]
			]
		],

		// Create emergency contact
		'POST api/v1/emergencies' => [
			'success' => true,
			'code' => 201,
			'message' => 'Emergency contact created successfully',
			'data' => [
				'id' => 1,
				'upazila' => [
					'id' => 1,
					'name' => 'Savar',
					'bn_name' => 'সাভার'
				],
				'fire_service_number' => '999',
				'police_number' => '999',
				'hospital_number' => '01712345678',
				'created_at' => '2025-11-08T10:00:00.000000Z'
			],
			'error_examples' => [
				'access_denied' => [
					'success' => false,
					'code' => 403,
					'message' => 'Access denied. Only admins can create emergency contacts.',
					'data' => []
				],
				'user_upazila_not_found' => [
					'success' => false,
					'code' => 400,
					'message' => 'User upazila not found. Please update your profile with an upazila.',
					'data' => []
				],
				'already_exists' => [
					'success' => false,
					'code' => 409,
					'message' => 'Emergency contacts already exist for your upazila.',
					'data' => []
				],
				'validation_error' => [
					'success' => false,
					'code' => 422,
					'message' => 'Validation failed',
					'data' => [
						'fire_service_number' => ['Fire service number must not exceed 20 characters.'],
						'police_number' => ['Police number must not exceed 20 characters.']
					]
				]
			]
		],

		// Statistics API Responses
		// Get statistics
		'GET api/v1/statistics' => [
			'success' => true,
			'code' => 200,
			'message' => 'Statistics retrieved successfully',
			'data' => [
				'total_completed_donations' => 1250,
				'total_donors' => 850,
				'total_upazilas' => 64
			],
			'error_examples' => [
				'server_error' => [
					'success' => false,
					'code' => 500,
					'message' => 'Failed to retrieve statistics',
					'data' => [
						'error' => 'Database connection error'
					]
				]
			]
		],

		// App Update API Responses
		// Check for updates (Update Available)
		'POST api/public/app/check-update' => [
			'success' => true,
			'status' => 200,
			'message' => 'Update check completed',
			'data' => [
				'update_available' => true,
				'force_update' => false,
				'current_version_code' => 1,
				'current_version' => '1.0.0',
				'latest_version' => [
					'version' => '1.1.0',
					'version_code' => 2,
					'platform' => 'android',
					'download_url' => 'https://yoursite.com/apps/app-v1.1.0.apk',
					'update_type' => 'optional',
					'changelog' => 'Bug fixes and performance improvements',
					'release_notes' => 'Detailed release notes here...',
					'file_size' => 15728640,
					'file_size_mb' => 15.0
				]
			],
			'error_examples' => [
				'validation_failed' => [
					'success' => false,
					'status' => 422,
					'message' => 'Validation failed',
					'data' => [
						'errors' => [
							'current_version_code' => ['The current version code field is required.'],
							'platform' => ['The selected platform is invalid.']
						]
					]
				]
			]
		],

		// Check for updates (No Update Available)
		'POST api/v1/app/check-update' => [
			'success' => true,
			'status' => 200,
			'message' => 'Update check completed',
			'data' => [
				'update_available' => false,
				'current_version_code' => 2,
				'current_version' => '1.1.0'
			],
			'notes' => [
				'If user is authenticated, the system uses their zila_id and upazila_id for location-based updates.',
				'Priority order: upazila-specific > zila-specific > global versions.',
				'If android_version is provided, only versions compatible with that Android OS version are returned.',
				'If device_abi is provided, ABI-specific versions are prioritized, then global versions (null ABI) as fallback.',
				'If device_abi is not provided, only global versions (null ABI) are returned.',
				'force_update is true when update_type is "force" and update is available.'
			]
		],

		// Get all app versions
		'GET api/v1/app/versions' => [
			'success' => true,
			'status' => 200,
			'message' => 'App versions retrieved successfully',
			'data' => [
				[
					'id' => 1,
					'version' => '1.1.0',
					'version_code' => 2,
					'platform' => 'android',
					'download_url' => 'https://yoursite.com/apps/app-v1.1.0.apk',
					'update_type' => 'optional',
					'changelog' => 'Bug fixes',
					'release_notes' => 'Detailed notes...',
					'file_size' => 15728640,
					'is_active' => true,
					'zila_id' => null,
					'upazila_id' => null,
					'min_android_version' => null,
					'max_android_version' => null,
					'supported_android_versions' => null,
					'device_abi' => null,
					'created_at' => '2025-11-12T10:00:00.000000Z',
					'updated_at' => '2025-11-12T10:00:00.000000Z'
				],
				[
					'id' => 2,
					'version' => '1.0.0',
					'version_code' => 1,
					'platform' => 'android',
					'download_url' => 'https://yoursite.com/apps/app-v1.0.0.apk',
					'update_type' => 'optional',
					'changelog' => 'Initial release',
					'release_notes' => null,
					'file_size' => 15000000,
					'is_active' => false,
					'zila_id' => 1,
					'upazila_id' => 5,
					'min_android_version' => 8,
					'max_android_version' => 11,
					'supported_android_versions' => [8, 9, 10, 11],
					'device_abi' => 'arm64-v8a',
					'created_at' => '2025-11-01T08:00:00.000000Z',
					'updated_at' => '2025-11-01T08:00:00.000000Z'
				]
			]
		],

		// Create app version
		'POST api/v1/app/versions' => [
			'success' => true,
			'status' => 201,
			'message' => 'App version created successfully',
			'data' => [
				'id' => 3,
				'version' => '1.2.0',
				'version_code' => 3,
				'platform' => 'android',
				'download_url' => 'https://yoursite.com/apps/app-v1.2.0.apk',
				'update_type' => 'force',
				'changelog' => 'Major security update',
				'release_notes' => 'This update includes critical security patches...',
				'file_size' => 16200000,
				'is_active' => true,
				'zila_id' => null,
				'upazila_id' => null,
				'min_android_version' => null,
				'max_android_version' => null,
				'supported_android_versions' => null,
				'device_abi' => null,
				'created_at' => '2025-11-12T12:00:00.000000Z',
				'updated_at' => '2025-11-12T12:00:00.000000Z'
			],
			'error_examples' => [
				'validation_failed' => [
					'success' => false,
					'status' => 422,
					'message' => 'Validation failed',
					'data' => [
						'errors' => [
							'version_code' => ['The version code has already been taken for android platform.'],
							'download_url' => ['The download url must be a valid URL.']
						]
					]
				],
				'unauthenticated' => [
					'success' => false,
					'status' => 401,
					'message' => 'Unauthenticated.'
				]
			]
		],

		// Update app version
		'PUT api/v1/app/versions/{id}' => [
			'success' => true,
			'status' => 200,
			'message' => 'App version updated successfully',
			'data' => [
				'id' => 3,
				'version' => '1.2.1',
				'version_code' => 3,
				'platform' => 'android',
				'download_url' => 'https://yoursite.com/apps/app-v1.2.1.apk',
				'update_type' => 'force',
				'changelog' => 'Minor bug fixes',
				'release_notes' => 'Fixed critical bugs...',
				'file_size' => 16250000,
				'is_active' => true,
				'zila_id' => 1,
				'upazila_id' => 5,
				'min_android_version' => 8,
				'max_android_version' => 12,
				'supported_android_versions' => [8, 9, 10, 11, 12],
				'device_abi' => 'armeabi-v7a',
				'created_at' => '2025-11-12T12:00:00.000000Z',
				'updated_at' => '2025-11-12T14:30:00.000000Z'
			],
			'error_examples' => [
				'not_found' => [
					'success' => false,
					'status' => 404,
					'message' => 'No query results for model [Modules\\Genarel\\Models\\AppVersion] {id}'
				],
				'validation_failed' => [
					'success' => false,
					'status' => 422,
					'message' => 'Validation failed',
					'data' => [
						'errors' => [
							'max_android_version' => ['The max android version must be greater than or equal to min android version.']
						]
					]
				]
			]
		],

		// Organization API Responses
		'GET api/v1/organizations' => [
			'success' => true,
			'code' => 200,
			'message' => 'Organizations fetched successfully',
			'data' => [
				[
					'id' => 1,
					'name' => 'Red Crescent Society',
					'img' => 'organizations/image1.jpg',
					'img_url' => 'http://example.com/storage/organizations/image1.jpg',
					'details' => 'Organization description here',
					'zila_id' => 1,
					'upazila_id' => 5,
					'zila' => [
						'id' => 1,
						'name' => 'Dhaka',
						'bn_name' => 'ঢাকা'
					],
					'upazila' => [
						'id' => 5,
						'name' => 'Dhanmondi',
						'bn_name' => 'ধানমন্ডি'
					]
				]
			],
			'error_examples' => [
				'no_upazila' => [
					'success' => false,
					'code' => 200,
					'message' => 'User does not have an upazila set',
					'data' => []
				]
			]
		],

		'GET api/v1/organizations/{id}' => [
			'success' => true,
			'code' => 200,
			'message' => 'Organization fetched successfully',
			'data' => [
				'id' => 1,
				'name' => 'Red Crescent Society',
				'img' => 'organizations/image1.jpg',
				'img_url' => 'http://example.com/storage/organizations/image1.jpg',
				'details' => 'Organization description here',
				'zila_id' => 1,
				'upazila_id' => 5,
				'zila' => [
					'id' => 1,
					'name' => 'Dhaka',
					'bn_name' => 'ঢাকা'
				],
				'upazila' => [
					'id' => 5,
					'name' => 'Dhanmondi',
					'bn_name' => 'ধানমন্ডি'
				],
				'users' => []
			],
			'error_examples' => [
				'not_found' => [
					'success' => false,
					'code' => 404,
					'message' => 'Organization not found'
				]
			]
		],

		'POST api/v1/organizations/assign-admin' => [
			'success' => true,
			'code' => 200,
			'message' => 'User promoted to Admin and linked to Organization successfully.',
			'data' => [
				'id' => 10,
				'name' => 'New Admin',
				'email' => 'newadmin@example.com',
				'phone_number' => '01700000000',
				'organization_id' => 1,
				'roles' => [
					[
						'id' => 2,
						'name' => 'admin',
						'guard_name' => 'web'
					]
				]
			],
			'error_examples' => [
				'unauthorized' => [
					'success' => false,
					'code' => 403,
					'message' => 'Unauthorized. Only Organization Admins can perform this action.'
				],
				'no_organization' => [
					'success' => false,
					'code' => 400,
					'message' => 'Current user does not belong to any organization.'
				],
				'validation_failed' => [
					'success' => false,
					'code' => 422,
					'message' => 'The user id field is required.'
				]
			]
		],
	],
];
