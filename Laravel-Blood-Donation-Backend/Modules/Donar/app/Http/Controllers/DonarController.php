<?php

namespace Modules\Donar\Http\Controllers;

use App\Models\User;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Modules\User\Models\Zila;
use Modules\Donar\Models\Donars;
use Modules\User\Models\Upazila;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class DonarController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $donars = User::role('donor')
            ->with(['donar', 'zila', 'upazila'])
            ->orderByDesc('id')
            ->paginate(15);
        return view('donar::index', compact('donars'));
    }

    /**
     * Show all donor requests (pending status) - Super admin can change status.
     */
    public function requests() {
        $donorRequests = User::whereHas('donar', function ($query) {
            $query->where('status', 'pending');
        })
            ->with(['donar', 'zila', 'upazila'])
            ->orderByDesc('id')
            ->paginate(15);

        return view('donar::requests', compact('donorRequests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        $zilas = Zila::orderBy('name')->get();
        $upazilas = collect();
        return view('donar::create', compact('zilas', 'upazilas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20', 'unique:users,phone_number'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female'],
            'zila_id' => ['nullable', 'exists:zilas,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            // Donar-specific fields
            'blood_group' => ['required', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'last_donated_at' => ['nullable', 'date'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $user = new User();
        $user->fill([
            'name' => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'email' => $validated['email'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'zila_id' => $validated['zila_id'] ?? null,
            'upazila_id' => $validated['upazila_id'] ?? null,
            'type' => 'donor',
            'password' => Hash::make($validated['password']),
        ]);
        $user->save();
        $user->assignRole('donor');
        // 2️⃣ Create the donor profile
        $donar = Donars::create([
            'user_id' => $user->id,
            'blood_group' => $validated['blood_group'],
            'available' => $request->boolean('is_available'),
            'last_donation_date' => $validated['last_donated_at'] ?? null,
            'total_donations' => 0, // initially zero
        ]);

        return redirect()->route('donar.index')->with('success', 'Donar created successfully');
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $donar = User::role('donor')->with(['zila', 'upazila', 'donar'])->findOrFail($id);
        return view('donar::show', compact('donar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id) {
        $donar = User::role('donor')->with('donar')->findOrFail($id);
        $zilas = Zila::orderBy('name')->get();
        $upazilas = isset($donar?->zila_id)
            ? Upazila::where('zila_id', $donar->zila_id)->orderBy('name')->get()
            : collect();
        return view('donar::edit', compact('donar', 'zilas', 'upazilas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        $donar = User::role('donor')->with('donar')->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20', 'unique:users,phone_number,' . $donar->id],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $donar->id],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female'],
            'zila_id' => ['nullable', 'exists:zilas,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'blood_group' => ['nullable', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'last_donated_at' => ['nullable', 'date'],
            'is_available' => ['nullable', 'boolean'],
            'status' => ['nullable', 'string', 'in:pending,approved,rejected'],
        ]);

        $donar->fill([
            'name' => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'email' => $validated['email'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'zila_id' => $validated['zila_id'] ?? null,
            'upazila_id' => $validated['upazila_id'] ?? null,
            'type' => 'donor',
        ]);
        if (!empty($validated['password'])) {
            $donar->password = Hash::make($validated['password']);
        }
        $donar->save();

        // Update donor profile
        if ($donar->donar) {
            if (isset($validated['blood_group'])) {
                $donar->donar->blood_group = $validated['blood_group'];
            }
            if (isset($validated['last_donated_at'])) {
                $donar->donar->last_donation_date = $validated['last_donated_at'];
            }
            if ($request->has('is_available')) {
                $donar->donar->available = $request->boolean('is_available');
            }
            if (isset($validated['status'])) {
                $donar->donar->status = $validated['status'];
                // Auto-assign donor role if approved
                if ($validated['status'] == 'approved' && !$donar->hasRole('donor')) {
                    $donar->assignRole('donor');
                }
            }
            $donar->donar->save();
        }

        if (!$donar->hasRole('donor')) {
            $donar->assignRole('donor');
        }

        return redirect()->route('donar.index')->with('success', 'Donar updated successfully');
    }

    /**
     * Update donor status (Super admin only).
     */
    public function updateStatus(Request $request, $id) {
        $user = \Illuminate\Support\Facades\Auth::user();

        if (!$user->hasRole('super-admin')) {
            return redirect()->back()->with('error', 'Access denied. Only super-admins can change donor status.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,approved,rejected'],
        ]);

        $donorUser = User::findOrFail($id);
        $donar = $donorUser->donar;

        if (!$donar) {
            return redirect()->back()->with('error', 'Donor profile not found.');
        }

        $donar->status = $validated['status'];
        $donar->save();

        // Auto-assign donor role if approved
        if ($validated['status'] == 'approved' && !$donorUser->hasRole('donor')) {
            $donorUser->assignRole('donor');
        }

        // Send status change notification to donor user (matches API behavior)
        try {
            $statusMessages = [
                'approved' => [
                    'title' => 'রক্তদাতা নিবন্ধন অনুমোদিত',
                    'message' => "অভিনন্দন! আপনার রক্তদাতা নিবন্ধন সফলভাবে অনুমোদিত হয়েছে। আপনি এখন একজন নিবন্ধিত রক্তদাতা।",
                ],
                'rejected' => [
                    'title' => 'রক্তদাতা নিবন্ধন প্রত্যাখ্যান',
                    'message' => "আপনার রক্তদাতা নিবন্ধন অনুরোধ প্রত্যাখ্যান করা হয়েছে। আরও তথ্যের জন্য সহায়তা বিভাগে যোগাযোগ করুন।",
                ],
                'pending' => [
                    'title' => 'রক্তদাতা নিবন্ধন স্ট্যাটাস আপডেট',
                    'message' => "আপনার রক্তদাতা নিবন্ধন অনুরোধের স্ট্যাটাস পেন্ডিং এ আপডেট করা হয়েছে।",
                ],
            ];

            $statusInfo = $statusMessages[$validated['status']] ?? $statusMessages['pending'];

            $notificationPayload = [
                'donor_id' => (string) $donar->id,
                'status' => $validated['status'],
                'route' => '/notifications',
            ];

            NotificationHelper::sendToUser(
                $donorUser,
                $statusInfo['title'],
                $statusInfo['message'],
                'donor_status_update',
                $notificationPayload,
                true
            );
        } catch (\Exception $e) {
            Log::error("Error sending donor status update notification (web): " . $e->getMessage(), [
                'donor_id' => $donar->id,
                'user_id' => $donorUser->id,
                'status' => $validated['status'],
                'trace' => $e->getTraceAsString()
            ]);
        }

        return redirect()->back()->with('success', 'Donor status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $donar = User::role('donor')->findOrFail($id);
        $donar->delete();
        return redirect()->route('donar.index')->with('success', 'Donar deleted successfully');
    }
}
