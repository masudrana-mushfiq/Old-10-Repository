<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\Models\Organization;
use App\Models\User;

class OrganizationApiController extends Controller {
    /**
     * Get all organizations based on user's upazila
     */
    public function index(Request $request) {
        $user = Auth::user();

        if (!$user->upazila_id) {
            return apiResponse(false, 200, 'User does not have an upazila set', []);
        }

        $organizations = Organization::with(['zila', 'upazila'])
            ->where('upazila_id', $user->upazila_id)
            ->get()
            ->map(function ($org) {
                $org->img_url = $org->img ? asset('storage/' . $org->img) : null;
                return $org;
            });

        return apiResponse(true, 200, 'Organizations fetched successfully', $organizations);
    }

    /**
     * Get single organization
     */
    public function show($id) {
        $organization = Organization::with(['zila', 'upazila', 'users'])
            ->find($id);

        if (!$organization) {
            return apiResponse(false, 404, 'Organization not found');
        }

        $organization->img_url = $organization->img ? asset('storage/' . $organization->img) : null;

        return apiResponse(true, 200, 'Organization fetched successfully', $organization);
    }
    /**
     * Assign admin role to a user and link to organization
     */
    public function assignAdminRole(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $currentUser = Auth::user();

        // Check if current user is organization-admin
        if (!$currentUser->hasRole('organization-admin')) {
            return apiResponse(false, 403, 'Unauthorized. Only Organization Admins can perform this action.');
        }

        if (!$currentUser->organization_id) {
            return apiResponse(false, 400, 'Current user does not belong to any organization.');
        }

        $targetUser = User::find($request->user_id);

        // Check if user already has admin role
        if ($targetUser->hasRole('admin')) {
            // Remove 'admin' role
            $targetUser->removeRole('admin');
            $targetUser->assignRole('normal-user');
            // Remove organization_id if it matches current user's organization
            if ($targetUser->organization_id == $currentUser->organization_id) {
                $targetUser->organization_id = null;
            }

            $targetUser->save();

            return apiResponse(true, 200, 'Admin role removed from user successfully.', $targetUser);
        } else {
            // Remove 'normal-user' role if user has it
            if ($targetUser->hasRole('normal-user')) {
                $targetUser->removeRole('normal-user');
            }

            // Assign 'admin' role
            $targetUser->assignRole('admin');

            // Set organization_id
            $targetUser->organization_id = $currentUser->organization_id;
            $targetUser->save();

            return apiResponse(true, 200, 'User promoted to Admin and linked to Organization successfully.', $targetUser);
        }
    }
}
