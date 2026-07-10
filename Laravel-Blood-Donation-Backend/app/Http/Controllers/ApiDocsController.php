<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

class ApiDocsController extends Controller {
	public function index() {
		$examples = config('api_docs.examples', []);
		$responses = config('api_docs.responses', []);

		// Enhanced category mapping with priority order
		// Patterns are checked in order, so more specific patterns should come first
		$categoryPatterns = [
			// Authentication patterns
			'/auth\/(login|logout|register|forgot-password|reset-password|otp-verify|update-password)/i' => 'Authentication',
			'/\/login$/i' => 'Authentication',
			'/\/logout$/i' => 'Authentication',

			// User Registration
			'/register/i' => 'User Registration',

			// Blood Requests
			'/blood-request/i' => 'Blood Requests',
			'/blood_request/i' => 'Blood Requests',

			// Donations (separate from Donors)
			'/donation/i' => 'Donation',
			'/donations/i' => 'Donation',

			// Donors
			'/donar/i' => 'Donors',
			'/donor/i' => 'Donors',

			// Notifications
			'/notification/i' => 'Notifications',

			// Hero Sliders
			'/hero-slider/i' => 'Hero Sliders',
			'/hero_slider/i' => 'Hero Sliders',

			// Public API
			'/public\//i' => 'Public API',

			// Admin Management
			'/admin/i' => 'Admin Management',
			'/admins/i' => 'Admin Management',

			// Organization Management
			'/organizations/i' => 'Organization Management',

			// User Management
			'/user-by-ip/i' => 'User Management',
			'/users/i' => 'User Management',
			'/profile/i' => 'User Profile',

			// Reminders
			'/reminder/i' => 'Reminders',

			// App Updates
			'/app\/check-update/i' => 'App Updates',
			'/app\/versions/i' => 'App Updates',
			'/app-update/i' => 'App Updates',

			// Other common patterns
			'/category/i' => 'Categories',
			'/categories/i' => 'Categories',
		];

		// Exact path matches (checked first for specificity)
		$exactMatches = [
			'auth' => 'Authentication',
			'login' => 'Authentication',
			'logout' => 'Authentication',
			'register' => 'User Registration',
			'update-password' => 'Authentication',
			'forgot-password' => 'Authentication',
			'otp-verify' => 'Authentication',
			'reset-password' => 'Authentication',
			'blood-requests' => 'Blood Requests',
			'blood_requests' => 'Blood Requests',
			'donations' => 'Donation',
			'donation' => 'Donation',
			'donar' => 'Donors',
			'donars' => 'Donors',
			'notifications' => 'Notifications',
			'hero-sliders' => 'Hero Sliders',
			'hero_sliders' => 'Hero Sliders',
			'public' => 'Public API',
			'user-by-ip' => 'User Management',
			'users' => 'User Management',
			'profile' => 'User Profile',
			'admins' => 'Admin Management',
			'organizations' => 'Organization Management',
			'assign-admin' => 'Organization Management',
			'reminder-categories' => 'Reminders',
			'reminders' => 'Reminders',
		];

		// Function to determine category from URI
		$getCategory = function ($uri) use ($categoryPatterns, $exactMatches) {
			// Normalize URI
			$uri = trim($uri);
			$parts = explode('/', $uri);

			// First, check exact matches in URI parts
			foreach ($parts as $part) {
				$part = trim($part);
				if (!empty($part) && isset($exactMatches[$part])) {
					return $exactMatches[$part];
				}
			}

			// Then check regex patterns
			foreach ($categoryPatterns as $pattern => $category) {
				if (preg_match($pattern, $uri)) {
					return $category;
				}
			}

			// Fallback to "Other" category
			return 'Other';
		};

		// Collect all keys from config (like "POST api/auth/login")
		$configRoutes = collect(array_keys(array_merge($examples, $responses)));

		// Map each config entry into structured data
		$routes = $configRoutes->map(function ($key) use ($examples, $responses, $getCategory) {
			// Split "POST api/auth/login" into method + uri
			[$method, $uri] = explode(' ', $key, 2);

			$example = $examples[$key] ?? [];
			$response = $responses[$key] ?? [];

			// Extract structured data
			$headers = $example['headers'] ?? [];
			$body = $example['body'] ?? [];
			$queryParams = $example['query_params'] ?? [];
			$description = $example['description'] ?? null;

			// Remove structured fields from body to get remaining fields
			$bodyFields = array_diff_key($body, ['headers' => '', 'query_params' => '', 'description' => '']);
			if (empty($bodyFields) && !empty($body) && !isset($body['headers']) && !isset($body['query_params'])) {
				$bodyFields = $body;
			}

			return [
				'methods' => [$method],
				'uri' => $uri,
				'category' => $getCategory($uri),
				'description' => $description,
				'headers' => $headers,
				'body' => $bodyFields,
				'query_params' => $queryParams,
				'response' => $response,
			];
		});

		// Group by category
		$groupedRoutes = $routes->groupBy('category')->map(function ($categoryRoutes) {
			return $categoryRoutes->sortBy('uri')->values()->all();
		})->sortKeys();

		return view('api-docs', [
			'groupedRoutes' => $groupedRoutes->all(),
		]);
	}
}
