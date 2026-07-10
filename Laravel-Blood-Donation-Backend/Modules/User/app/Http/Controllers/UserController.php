<?php

namespace Modules\User\Http\Controllers;

use App\Models\User;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;
use Modules\Admin\Models\Admin;
use Modules\Admin\Models\Organization;
use Modules\Dashboard\Http\Middleware\SuperAdminMiddleware;
use Spatie\Permission\Models\Role;

class UserController extends Controller {
    /**
     * Display a listing of users.
     */
    public function index(Request $request) {
        $query = User::with(['zila', 'upazila', 'roles']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->role($request->role);
        }

        // Filter by gender
        if ($request->has('gender') && $request->gender) {
            $query->where('gender', $request->gender);
        }

        // Filter by zila
        if ($request->has('zila_id') && $request->zila_id) {
            $query->where('zila_id', $request->zila_id);
        }

        // Filter by upazila
        if ($request->has('upazila_id') && $request->upazila_id) {
            $query->where('upazila_id', $request->upazila_id);
        }

        $users = $query->latest()->paginate(25);

        // Get statistics
        $stats = [
            'total' => User::count(),
            'male' => User::where('gender', 'male')->count(),
            'female' => User::where('gender', 'female')->count(),
            'donors' => User::role('donor')->count(),
            'admins' => User::role('admin')->count(),
            'super_admins' => User::role('super-admin')->count(),
        ];

        $roles = Role::all();
        $zilas = \Modules\User\Models\Zila::orderBy('name')->get();
        $upazilas = \Modules\User\Models\Upazila::orderBy('name')->get();

        return view('user::index', compact('users', 'stats', 'roles', 'zilas', 'upazilas'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create() {
        $roles = Role::all();
        $zilas = \Modules\User\Models\Zila::orderBy('name')->get();
        $upazilas = \Modules\User\Models\Upazila::orderBy('name')->get();
        $organizations = Organization::orderBy('name')->get();
        return view('user::create', compact('roles', 'zilas', 'upazilas', 'organizations'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request) {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('super-admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|unique:users,phone_number',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:8',
            'date_of_birth' => 'required|date|before:today|after:1900-01-01',
            'gender' => 'required|in:male,female',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'role' => $isSuperAdmin ? 'nullable' : 'required|exists:roles,name',
            'roles' => $isSuperAdmin ? 'required_without:role|array|min:1' : 'nullable',
            'roles.*' => 'exists:roles,name',
            // Admin-specific fields
            'blood_group' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'status' => 'nullable|string|in:active,inactive',
            'admin_profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'zila_id' => $validated['zila_id'] ?? null,
            'upazila_id' => $validated['upazila_id'] ?? null,
            'organization_id' => $validated['organization_id'] ?? null,
        ]);

        // Super admin can assign multiple roles
        if ($isSuperAdmin && !empty($validated['roles'])) {
            $user->syncRoles($validated['roles']);
            $hasAdminRole = in_array('admin', $validated['roles']);
        } else {
            // Single role assignment
            $role = $validated['role'] ?? 'normal-user';
            $user->syncRoles([$role]);
            $hasAdminRole = ($role === 'admin');
        }

        // Create admin profile if role includes admin
        if ($hasAdminRole) {
            $imagePath = null;
            if ($request->hasFile('admin_profile_image')) {
                $imagePath = $request->file('admin_profile_image')->store('admins', 'public');
            }

            Admin::create([
                'user_id' => $user->id,
                'blood_group' => $validated['blood_group'] ?? null,
                'status' => $validated['status'] ?? 'active',
                'admin_profile_image' => $imagePath,
            ]);
        }

        // Send notification to the newly created user
        try {
            $notificationPayload = [
                'user_id' => (string) $user->id,
                'route' => '/notifications',
            ];

            NotificationHelper::sendToUser(
                $user,
                'অ্যাকাউন্ট তৈরি হয়েছে',
                "আপনার অ্যাকাউন্ট সফলভাবে তৈরি হয়েছে। আপনার প্রোফাইল সম্পূর্ণ করুন।",
                'user_created',
                $notificationPayload,
                true
            );
        } catch (\Exception $e) {
            // Don't fail the request if notification fails
            Log::error("Error sending user creation notification: " . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    /**
     * Show the specified user.
     */
    public function show($id) {
        $user = User::with(['zila', 'upazila', 'roles', 'admin', 'donar'])->findOrFail($id);
        return view('user::show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id) {
        $user = User::with(['roles', 'admin'])->findOrFail($id);
        $roles = Role::all();
        $zilas = \Modules\User\Models\Zila::orderBy('name')->get();
        $upazilas = \Modules\User\Models\Upazila::orderBy('name')->get();
        $organizations = Organization::orderBy('name')->get();
        return view('user::edit', compact('user', 'roles', 'zilas', 'upazilas', 'organizations'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, $id) {
        $authUser = Auth::user();
        $isSuperAdmin = $authUser->hasRole('super-admin');
        $user = User::with('admin')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|unique:users,phone_number,' . $id,
            'email' => 'nullable|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'date_of_birth' => 'required|date|before:today|after:1900-01-01',
            'gender' => 'required|in:male,female',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'role' => $isSuperAdmin ? 'nullable' : 'required|exists:roles,name',
            'roles' => $isSuperAdmin ? 'required_without:role|array|min:1' : 'nullable',
            'roles.*' => 'exists:roles,name',
            // Admin-specific fields
            'blood_group' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'status' => 'nullable|string|in:active,inactive',
            'admin_profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->name = $validated['name'];
        $user->phone_number = $validated['phone_number'];
        $user->email = $validated['email'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->date_of_birth = $validated['date_of_birth'];
        $user->gender = $validated['gender'];
        $user->zila_id = $validated['zila_id'] ?? null;
        $user->upazila_id = $validated['upazila_id'] ?? null;
        $user->organization_id = $validated['organization_id'] ?? null;
        $user->save();

        // Super admin can assign multiple roles
        if ($isSuperAdmin && !empty($validated['roles'])) {
            $user->syncRoles($validated['roles']);
            $hasAdminRole = in_array('admin', $validated['roles']);
        } else {
            // Single role assignment
            $role = $validated['role'] ?? $user->roles->first()->name ?? 'normal-user';
            $user->syncRoles([$role]);
            $hasAdminRole = ($role === 'admin');
        }

        // Handle admin profile based on assigned roles
        // Check if user had admin role before update
        $hadAdminRole = $user->admin !== null;

        if ($hasAdminRole) {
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
            $admin->status = $validated['status'] ?? $admin->status;
            $admin->save();
        } else {
            // If role is changed from admin to something else, delete admin profile
            if ($user->admin) {
                // Delete admin profile image if exists
                if ($user->admin->admin_profile_image) {
                    Storage::disk('public')->delete($user->admin->admin_profile_image);
                }
                $user->admin->delete();
            }
        }

        // Send notification to the user about profile update
        try {
            $notificationPayload = [
                'user_id' => (string) $user->id,
                'route' => '/notifications',
            ];

            // Determine notification message based on what was updated
            $title = 'প্রোফাইল আপডেট হয়েছে';
            $message = "আপনার প্রোফাইল সফলভাবে আপডেট করা হয়েছে।";

            // If admin status changed, add specific message
            if ($hasAdminRole && !$hadAdminRole) {
                $message = "আপনার অ্যাকাউন্টে অ্যাডমিন ভূমিকা যোগ করা হয়েছে।";
            } elseif (!$hasAdminRole && $hadAdminRole) {
                $message = "আপনার অ্যাকাউন্ট থেকে অ্যাডমিন ভূমিকা সরানো হয়েছে।";
            }

            NotificationHelper::sendToUser(
                $user,
                $title,
                $message,
                'user_updated',
                $notificationPayload,
                true
            );
        } catch (\Exception $e) {
            // Don't fail the request if notification fails
            Log::error("Error sending user update notification: " . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified user.
     */
    public function destroy($id) {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }
}
