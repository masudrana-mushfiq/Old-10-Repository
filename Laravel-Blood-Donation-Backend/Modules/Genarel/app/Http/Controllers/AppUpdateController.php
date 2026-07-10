<?php

namespace Modules\Genarel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Genarel\Models\AppVersion;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class AppUpdateController extends Controller {
	/**
	 * Check for app updates
	 *
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function checkUpdate(Request $request) {
		try {
			$validator = Validator::make($request->all(), [
				'current_version_code' => 'required|integer|min:1',
				'platform' => 'required|string|in:android,ios',
				'current_version' => 'nullable|string', // Optional: version name like "1.0.0"
				'android_version' => 'nullable|integer|min:1|max:15', // Android OS version (e.g., 8, 9, 10, 11, 12, 13, 14, 15)
				'device_abi' => 'nullable|string|in:arm64-v8a,armeabi-v7a,x86', // Device ABI (e.g., arm64-v8a, armeabi-v7a, x86)
			]);

			if ($validator->fails()) {
				return apiResponse(false, 422, 'Validation failed', $validator->errors());
			}

			$currentVersionCode = (int) $request->input('current_version_code');
			$platform = $request->input('platform');
			$currentVersion = $request->input('current_version');
			$androidVersion = $request->has('android_version') ? (int) $request->input('android_version') : null;
			$deviceAbi = $request->input('device_abi');

			// Get user location if authenticated
			$zilaId = null;
			$upazilaId = null;

			try {
				if (Auth::guard('sanctum')->check()) {
					$user = Auth::guard('sanctum')->user();
					if ($user) {
						$zilaId = $user->zila_id ?? null;
						$upazilaId = $user->upazila_id ?? null;
					}
				}
			} catch (\Exception $e) {
				Log::warning('Error getting user location for app update check', [
					'error' => $e->getMessage(),
					'platform' => $platform
				]);
				// Continue without user location
			}

			// Get the latest active version for the platform based on user location, Android version, and device ABI
			try {
				$latestVersion = AppVersion::getLatestVersion($platform, $zilaId, $upazilaId, $androidVersion, $deviceAbi);
			} catch (\Exception $e) {
				Log::error('Error fetching latest app version', [
					'error' => $e->getMessage(),
					'trace' => $e->getTraceAsString(),
					'platform' => $platform,
					'zila_id' => $zilaId,
					'upazila_id' => $upazilaId,
					'android_version' => $androidVersion,
					'device_abi' => $deviceAbi
				]);

				// Fallback: try to get any active version for the platform
				try {
					$latestVersion = AppVersion::active()
						->platform($platform)
						->orderBy('version_code', 'desc')
						->first();
				} catch (\Exception $fallbackError) {
					Log::error('Fallback query also failed', [
						'error' => $fallbackError->getMessage()
					]);
					return apiResponse(false, 500, 'Unable to check for updates. Please try again later.', []);
				}
			}

			if (!$latestVersion) {
				// No version found in database
				return apiResponse(true, 200, 'No update available', [
					'update_available' => false,
					'current_version_code' => $currentVersionCode,
					'current_version' => $currentVersion,
				]);
			}

			// Check if update is available
			$isUpdateAvailable = $currentVersionCode < (int) $latestVersion->version_code;

			// Check if update is required (force update)
			$isForceUpdate = false;
			if ($isUpdateAvailable && $latestVersion->update_type === 'force') {
				$isForceUpdate = true;
			}

			// Check if update is available (no min/max version restrictions)
			$canUpdate = true;

			$response = [
				'update_available' => $isUpdateAvailable && $canUpdate,
				'force_update' => $isForceUpdate && $canUpdate,
				'current_version_code' => $currentVersionCode,
				'current_version' => $currentVersion,
				'latest_version' => [
					'version' => $latestVersion->version ?? null,
					'version_code' => (int) ($latestVersion->version_code ?? 0),
					'platform' => $latestVersion->platform ?? $platform,
					'download_url' => $latestVersion->download_url ?? null,
					'update_type' => $latestVersion->update_type ?? 'optional',
					'changelog' => $latestVersion->changelog ?? null,
					'release_notes' => $latestVersion->release_notes ?? null,
					'file_size' => $latestVersion->file_size ?? null,
					'file_size_mb' => $latestVersion->file_size ? round($latestVersion->file_size / 1048576, 2) : null, // Convert bytes to MB
				],
			];

			return apiResponse(true, 200, 'Update check completed', $response);
		} catch (\Exception $e) {
			Log::error('Unexpected error in checkUpdate', [
				'error' => $e->getMessage(),
				'trace' => $e->getTraceAsString(),
				'request_data' => $request->all()
			]);

			return apiResponse(false, 500, 'An error occurred while checking for updates. Please try again later.', []);
		}
	}

	/**
	 * Get all app versions (for admin panel)
	 *
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getAllVersions(Request $request) {
		$platform = $request->input('platform', 'android');

		$versions = AppVersion::platform($platform)
			->orderBy('version_code', 'desc')
			->get();

		return apiResponse(true, 200, 'App versions retrieved successfully', $versions);
	}

	/**
	 * Create a new app version (for admin panel)
	 *
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function createVersion(Request $request) {
		$validator = Validator::make($request->all(), [
			'version' => 'required|string|max:50',
			'version_code' => 'required|integer|min:1',
			'platform' => 'required|string|in:android,ios',
			'download_url' => 'required|url',
			'update_type' => 'required|string|in:force,optional',
			'changelog' => 'nullable|string',
			'release_notes' => 'nullable|string',
			'file_size' => 'nullable|integer|min:0',
			'is_active' => 'nullable|boolean',
		]);

		if ($validator->fails()) {
			return apiResponse(false, 422, 'Validation failed', $validator->errors());
		}

		$version = AppVersion::create($request->all());

		return apiResponse(true, 201, 'App version created successfully', $version);
	}

	/**
	 * Update an app version (for admin panel)
	 *
	 * @param Request $request
	 * @param int $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function updateVersion(Request $request, $id) {
		$version = AppVersion::findOrFail($id);

		$validator = Validator::make($request->all(), [
			'version' => 'sometimes|string|max:50',
			'version_code' => 'sometimes|integer|min:1',
			'platform' => 'sometimes|string|in:android,ios',
			'download_url' => 'sometimes|url',
			'update_type' => 'sometimes|string|in:force,optional',
			'changelog' => 'nullable|string',
			'release_notes' => 'nullable|string',
			'min_version_code' => 'nullable|integer|min:1',
			'max_version_code' => 'nullable|integer|min:1',
			'file_size' => 'nullable|integer|min:0',
			'is_active' => 'nullable|boolean',
		]);

		if ($validator->fails()) {
			return apiResponse(false, 422, 'Validation failed', $validator->errors());
		}

		$version->update($request->all());

		return apiResponse(true, 200, 'App version updated successfully', $version);
	}

	/**
	 * Display a listing of app versions (Web - Admin).
	 */
	public function index() {
		$user = Auth::user();

		// Check if user is super-admin
		if (!$user->hasRole('super-admin')) {
			return redirect()->back()->with('error', 'Access denied. Only super-admins can manage app versions.');
		}

		$platform = request('platform', 'android');
		$versions = AppVersion::with(['zila', 'upazila'])
			->where('platform', $platform)
			->orderBy('version_code', 'desc')
			->get();

		return view('genarel::app-versions.index', compact('versions', 'platform'));
	}

	/**
	 * Show the form for creating a new app version (Web - Admin).
	 */
	public function create() {
		$user = Auth::user();

		// Check if user is super-admin
		if (!$user->hasRole('super-admin')) {
			return redirect()->back()->with('error', 'Access denied. Only super-admins can create app versions.');
		}

		// Get the next version code
		$nextVersionCode = AppVersion::max('version_code') ? AppVersion::max('version_code') + 1 : 1;

		// Get locations for dropdown
		$zilas = Zila::orderBy('name')->get();
		$upazilas = Upazila::orderBy('name')->get();

		return view('genarel::app-versions.create', compact('nextVersionCode', 'zilas', 'upazilas'));
	}

	/**
	 * Store a newly created app version (Web - Admin).
	 */
	public function store(Request $request) {
		$user = Auth::user();

		// Check if user is super-admin
		if (!$user->hasRole('super-admin')) {
			return redirect()->back()->with('error', 'Access denied. Only super-admins can create app versions.');
		}

		$validated = $request->validate([
			'version' => 'required|string|max:50',
			'version_code' => 'required|integer|min:1',
			'platform' => 'required|string|in:android,ios',
			'upload_type' => 'required|string|in:file,url',
			'apk_file' => [
				'required_if:upload_type,file',
				'file',
				'max:102400', // Max 100MB
				function ($attribute, $value, $fail) {
					if ($value) {
						$extension = strtolower($value->getClientOriginalExtension());
						$mimeType = $value->getMimeType();

						// Allow APK files by extension or MIME type
						$allowedExtensions = ['apk', 'ipa'];
						$allowedMimeTypes = [
							'application/vnd.android.package-archive', // APK MIME type
							'application/zip', // APK files are ZIP archives
							'application/octet-stream', // Sometimes APK files have this MIME type
							'application/x-zip-compressed', // Another ZIP variant
							'application/ipa', // IPA MIME type
						];

						if (!in_array($extension, $allowedExtensions) && !in_array($mimeType, $allowedMimeTypes)) {
							$fail('The ' . $attribute . ' must be a file of type: apk, ipa.');
						}
					}
				},
			],
			'download_url' => 'required_if:upload_type,url|nullable|url',
			'update_type' => 'required|string|in:force,optional',
			'changelog' => 'nullable|string',
			'release_notes' => 'nullable|string',
			'is_active' => 'nullable|boolean',
			'zila_id' => 'nullable|exists:zilas,id',
			'upazila_id' => 'nullable|exists:upazilas,id',
			'min_android_version' => 'nullable|integer|min:1|max:15',
			'max_android_version' => 'nullable|integer|min:1|max:15|gte:min_android_version',
			'supported_android_versions' => 'nullable|array',
			'supported_android_versions.*' => 'integer|min:1|max:15',
			'device_abi' => 'nullable|string|in:arm64-v8a,armeabi-v7a,x86',
		], [
			'apk_file.required_if' => 'APK file is required when uploading a file.',
			'download_url.required_if' => 'Download URL is required when using URL upload.',
			'max_android_version.gte' => 'Maximum Android version must be greater than or equal to minimum Android version.',
		]);

		$platform = $request->input('platform', 'android');
		$uploadType = $request->input('upload_type', 'file');

		// Handle APK file upload or URL
		if ($uploadType === 'file' && $request->hasFile('apk_file')) {
			$file = $request->file('apk_file');
			$extension = $file->getClientOriginalExtension();

			// Generate unique filename: app-v{version}-{version_code}.{ext}
			$filename = 'app-v' . $validated['version'] . '-' . $validated['version_code'] . '.' . $extension;
			$filename = str_replace([' ', '/', '\\'], '-', $filename); // Sanitize filename

			// Store in public/apps directory
			$filePath = $file->storeAs('apps', $filename, 'public');

			// Get file size
			$fileSize = $file->getSize();

			// Generate download URL
			$downloadUrl = asset('storage/' . $filePath);

			$validated['download_url'] = $downloadUrl;
			$validated['file_size'] = $fileSize;
		} elseif ($uploadType === 'url' && $request->has('download_url')) {
			// Use provided URL
			$validated['download_url'] = $request->input('download_url');
			// File size can be optional when using URL
			if (!$request->has('file_size') || !$request->input('file_size')) {
				$validated['file_size'] = null;
			}
		} else {
			return redirect()->back()
				->withInput()
				->with('error', 'Either APK file or download URL is required.');
		}

		$validated['is_active'] = $request->has('is_active') ? true : false;

		// Handle supported_android_versions - convert from JSON string to array
		if ($request->has('supported_android_versions') && is_string($request->input('supported_android_versions'))) {
			$validated['supported_android_versions'] = json_decode($request->input('supported_android_versions'), true);
		} elseif (empty($validated['supported_android_versions'])) {
			$validated['supported_android_versions'] = null;
		}

		// Remove fields that are not in database
		unset($validated['apk_file'], $validated['upload_type']);

		AppVersion::create($validated);

		return redirect()->route('app-versions.index', ['platform' => $platform])
			->with('success', 'App version created successfully!');
	}

	/**
	 * Show the form for editing the specified app version (Web - Admin).
	 */
	public function edit($id) {
		$user = Auth::user();

		// Check if user is super-admin
		if (!$user->hasRole('super-admin')) {
			return redirect()->back()->with('error', 'Access denied. Only super-admins can edit app versions.');
		}

		$version = AppVersion::findOrFail($id);

		// Get locations for dropdown
		$zilas = Zila::orderBy('name')->get();
		$upazilas = Upazila::orderBy('name')->get();

		return view('genarel::app-versions.edit', compact('version', 'zilas', 'upazilas'));
	}

	/**
	 * Update the specified app version (Web - Admin).
	 */
	public function update(Request $request, $id) {
		$user = Auth::user();

		// Check if user is super-admin
		if (!$user->hasRole('super-admin')) {
			return redirect()->back()->with('error', 'Access denied. Only super-admins can update app versions.');
		}

		$version = AppVersion::findOrFail($id);

		$validated = $request->validate([
			'version' => 'sometimes|string|max:50',
			'version_code' => 'sometimes|integer|min:1',
			'platform' => 'sometimes|string|in:android,ios',
			'upload_type' => 'sometimes|string|in:file,url',
			'apk_file' => [
				'nullable',
				'file',
				'max:102400', // Max 100MB
				function ($attribute, $value, $fail) {
					if ($value) {
						$extension = strtolower($value->getClientOriginalExtension());
						$mimeType = $value->getMimeType();

						// Allow APK files by extension or MIME type
						$allowedExtensions = ['apk', 'ipa'];
						$allowedMimeTypes = [
							'application/vnd.android.package-archive', // APK MIME type
							'application/zip', // APK files are ZIP archives
							'application/octet-stream', // Sometimes APK files have this MIME type
							'application/x-zip-compressed', // Another ZIP variant
							'application/ipa', // IPA MIME type
						];

						if (!in_array($extension, $allowedExtensions) && !in_array($mimeType, $allowedMimeTypes)) {
							$fail('The ' . $attribute . ' must be a file of type: apk, ipa.');
						}
					}
				},
			],
			'download_url' => 'nullable|url',
			'update_type' => 'sometimes|string|in:force,optional',
			'changelog' => 'nullable|string',
			'release_notes' => 'nullable|string',
			'is_active' => 'nullable|boolean',
			'zila_id' => 'nullable|exists:zilas,id',
			'upazila_id' => 'nullable|exists:upazilas,id',
			'min_android_version' => 'nullable|integer|min:1|max:15',
			'max_android_version' => 'nullable|integer|min:1|max:15|gte:min_android_version',
			'supported_android_versions' => 'nullable|array',
			'supported_android_versions.*' => 'integer|min:1|max:15',
			'device_abi' => 'nullable|string|in:arm64-v8a,armeabi-v7a,x86',
		], [
			'max_android_version.gte' => 'Maximum Android version must be greater than or equal to minimum Android version.',
		]);

		$uploadType = $request->input('upload_type', $version->download_url ? 'url' : 'file');

		// Handle APK file upload or URL update
		if ($uploadType === 'file' && $request->hasFile('apk_file')) {
			// Delete old file
			if ($version->download_url) {
				// Extract path from URL
				$parsedUrl = parse_url($version->download_url);
				$oldPath = isset($parsedUrl['path']) ? str_replace('/storage/', '', $parsedUrl['path']) : null;
				if ($oldPath) {
					Storage::disk('public')->delete($oldPath);
				}
			}

			$file = $request->file('apk_file');
			$platform = $request->input('platform', $version->platform);
			$extension = $file->getClientOriginalExtension();

			// Generate unique filename
			$versionName = $validated['version'] ?? $version->version;
			$versionCode = $validated['version_code'] ?? $version->version_code;
			$filename = 'app-v' . $versionName . '-' . $versionCode . '.' . $extension;
			$filename = str_replace([' ', '/', '\\'], '-', $filename);

			// Store in public/apps directory
			$filePath = $file->storeAs('apps', $filename, 'public');

			// Get file size
			$fileSize = $file->getSize();

			// Generate download URL
			$downloadUrl = asset('storage/' . $filePath);

			$validated['download_url'] = $downloadUrl;
			$validated['file_size'] = $fileSize;
		} elseif ($uploadType === 'url' && $request->has('download_url')) {
			// Update URL
			$validated['download_url'] = $request->input('download_url');
			// Keep existing file_size if not provided
			if (!$request->has('file_size') || !$request->input('file_size')) {
				unset($validated['file_size']);
			}
		}

		$validated['is_active'] = $request->has('is_active') ? true : false;

		// Handle supported_android_versions - convert from JSON string to array
		if ($request->has('supported_android_versions') && is_string($request->input('supported_android_versions'))) {
			$validated['supported_android_versions'] = json_decode($request->input('supported_android_versions'), true);
		} elseif ($request->has('supported_android_versions') && empty($request->input('supported_android_versions'))) {
			$validated['supported_android_versions'] = null;
		}

		// Remove fields that are not in database
		unset($validated['apk_file'], $validated['upload_type']);

		$version->update($validated);

		return redirect()->route('app-versions.index', ['platform' => $version->platform])
			->with('success', 'App version updated successfully!');
	}

	/**
	 * Remove the specified app version (Web - Admin).
	 */
	public function destroy($id) {
		$user = Auth::user();

		// Check if user is super-admin
		if (!$user->hasRole('super-admin')) {
			return redirect()->back()->with('error', 'Access denied. Only super-admins can delete app versions.');
		}

		$version = AppVersion::findOrFail($id);

		// Delete APK file from storage
		if ($version->download_url) {
			// Extract path from URL
			$parsedUrl = parse_url($version->download_url);
			$oldPath = isset($parsedUrl['path']) ? str_replace('/storage/', '', $parsedUrl['path']) : null;
			if ($oldPath) {
				Storage::disk('public')->delete($oldPath);
			}
		}

		$platform = $version->platform;
		$version->delete();

		return redirect()->route('app-versions.index', ['platform' => $platform])
			->with('success', 'App version deleted successfully!');
	}
}
