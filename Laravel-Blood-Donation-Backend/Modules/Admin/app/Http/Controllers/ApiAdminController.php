<?php

namespace Modules\Admin\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Modules\Admin\Models\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Modules\Genarel\Models\BloodRequest;
use Modules\Donar\Models\Donars;

class ApiAdminController extends Controller {
    /**
     * Display a list of admins from the same district as the authenticated user.
     */
    public function index() {
        $user = Auth::user();

        $admins = User::role('admin')
            ->with(['admin'])
            ->where('zila_id', $user->zila_id)
            ->where('organization_id', $user->organization_id)
            ->latest()
            ->get();

        // Add image URLs to response
        $admins->transform(function ($admin) {
            if ($admin->admin && $admin->admin->admin_profile_image) {
                $admin->admin->image_url = asset('storage/' . $admin->admin->admin_profile_image);
            }
            return $admin;
        });

        return apiResponse(true, 200, 'Admin list fetched successfully', $admins);
    }


    /**
     * Display the specified admin.
     */
    public function show($id) {
        $admin = User::role('admin')
            ->with(['admin', 'zila', 'upazila'])
            ->findOrFail($id);

        if ($admin->admin && $admin->admin->admin_profile_image) {
            $admin->admin->image_url = asset('storage/' . $admin->admin->admin_profile_image);
        }

        return apiResponse(true, 200, 'Admin details fetched successfully', $admin);
    }

    /**
     * Update the specified admin profile.
     */
    public function store(Request $request, $id) {
        $adminUser = Auth::user();

        // Check if user is updating their own profile or is a super-admin
        $user = User::role('admin')->findOrFail($id);

        if ($adminUser->id !== $user->id && !$adminUser->hasRole('admin')) {
            return apiResponse(false, 403, 'Access denied. You can only update your own profile or must be a super-admin.');
        }

        $validated = $request->validate([
            'blood_group' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'admin_profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Get or create admin profile
        $admin = $user->admin ?? Admin::create(['user_id' => $user->id]);

        // Handle image upload
        if ($request->hasFile('admin_profile_image')) {
            // Delete old image if exists (from user_images table)
            $oldImage = $user->image('admin_profile');
            if ($oldImage && $oldImage->image_path) {
                Storage::disk('public')->delete($oldImage->image_path);
            }
            // Delete from user_images table
            $user->images()->where('image_type', 'admin_profile')->delete();
            // Store new image directly to user_images table
            $imagePath = $request->file('admin_profile_image')->store('admins', 'public');
            $user->images()->create([
                'image_type' => 'admin_profile',
                'image_path' => $imagePath,
                'storage_disk' => 'public',
            ]);
        }

        // Update admin profile
        $admin->blood_group = $validated['blood_group'] ?? $admin->blood_group;
        $admin->save();

        return apiResponse(true, 200, 'Admin updated successfully', [
            'user' => $user->load(['admin']),
            'image_url' => $admin->admin_profile_image ? asset('storage/' . $admin->admin_profile_image) : null,
        ]);
    }
}
