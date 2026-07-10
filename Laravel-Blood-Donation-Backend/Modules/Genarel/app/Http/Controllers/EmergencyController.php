<?php

namespace Modules\Genarel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Genarel\Models\Emergency;
use Modules\User\Models\Upazila;

class EmergencyController extends Controller {
    /**
     * Get emergency contacts based on user's upazila (API - Authenticated).
     */
    public function getByUserUpazila(Request $request) {
        $user = Auth::user();

        if (!$user->upazila_id) {
            return apiResponse(false, 404, 'User upazila not found.', []);
        }

        $emergency = Emergency::with('upazila')
            ->where('upazila_id', $user->upazila_id)
            ->first();

        if (!$emergency) {
            return apiResponse(false, 404, 'Emergency contacts not found for your upazila.', []);
        }

        return apiResponse(true, 200, 'Emergency contacts retrieved successfully', [
            'id' => $emergency->id,
            'upazila' => [
                'id' => $emergency->upazila->id,
                'name' => $emergency->upazila->name,
                'bn_name' => $emergency->upazila->bn_name,
            ],
            'fire_service_number' => $emergency->fire_service_number,
            'police_number' => $emergency->police_number,
            'hospital_number' => $emergency->hospital_number,
        ]);
    }

    /**
     * Create emergency contact (API - Authenticated, Admin only).
     */
    public function storeApi(Request $request) {
        $user = Auth::user();

        // Only admins can create emergency contacts via API
        if (!$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            return apiResponse(false, 403, 'Access denied. Only admins can create emergency contacts.', []);
        }

        // Get upazila_id from authenticated user
        if (!$user->upazila_id) {
            return apiResponse(false, 400, 'User upazila not found. Please update your profile with an upazila.', []);
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'fire_service_number' => 'nullable|string|max:20',
            'police_number' => 'nullable|string|max:20',
            'hospital_number' => 'nullable|string|max:20',
        ], [
            'fire_service_number.max' => 'Fire service number must not exceed 20 characters.',
            'police_number.max' => 'Police number must not exceed 20 characters.',
            'hospital_number.max' => 'Hospital number must not exceed 20 characters.',
        ]);

        if ($validator->fails()) {
            return apiResponse(false, 422, 'Validation failed', $validator->errors());
        }

        // Check if emergency contact already exists for this upazila
        $existingEmergency = Emergency::where('upazila_id', $user->upazila_id)->first();
        if ($existingEmergency) {
            return apiResponse(false, 409, 'Emergency contacts already exist for your upazila.', []);
        }

        // Create emergency contact with user's upazila_id
        $data = $validator->validated();
        $data['upazila_id'] = $user->upazila_id;

        $emergency = Emergency::create($data);
        $emergency->load('upazila');

        return apiResponse(true, 201, 'Emergency contact created successfully', [
            'id' => $emergency->id,
            'upazila' => [
                'id' => $emergency->upazila->id,
                'name' => $emergency->upazila->name,
                'bn_name' => $emergency->upazila->bn_name,
            ],
            'fire_service_number' => $emergency->fire_service_number,
            'police_number' => $emergency->police_number,
            'hospital_number' => $emergency->hospital_number,
            'created_at' => $emergency->created_at->toISOString(),
        ]);
    }

    /**
     * Display a listing of emergency contacts (Web - Dashboard).
     */
    public function index(Request $request) {
        $query = Emergency::with('upazila')->latest();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('upazila', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('bn_name', 'like', "%{$search}%");
            })->orWhere('fire_service_number', 'like', "%{$search}%")
                ->orWhere('police_number', 'like', "%{$search}%")
                ->orWhere('hospital_number', 'like', "%{$search}%");
        }

        // Filter by upazila
        if ($request->has('upazila_id') && $request->upazila_id) {
            $query->where('upazila_id', $request->upazila_id);
        }

        $emergencies = $query->paginate(25);
        $upazilas = Upazila::orderBy('name')->get();

        return view('genarel::emergencies.index', compact('emergencies', 'upazilas'));
    }

    /**
     * Show the form for creating a new emergency contact.
     */
    public function create() {
        $upazilas = Upazila::orderBy('name')->get();
        return view('genarel::emergencies.create', compact('upazilas'));
    }

    /**
     * Store a newly created emergency contact.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'upazila_id' => 'required|exists:upazilas,id|unique:emergencies,upazila_id',
            'fire_service_number' => 'nullable|string|max:20',
            'police_number' => 'nullable|string|max:20',
            'hospital_number' => 'nullable|string|max:20',
        ], [
            'upazila_id.unique' => 'Emergency contacts already exist for this upazila.',
        ]);

        Emergency::create($validated);

        return redirect()->route('emergencies.index')
            ->with('success', 'Emergency contacts created successfully!');
    }

    /**
     * Show the form for editing the specified emergency contact.
     */
    public function edit($id) {
        $emergency = Emergency::findOrFail($id);
        $upazilas = Upazila::orderBy('name')->get();
        return view('genarel::emergencies.edit', compact('emergency', 'upazilas'));
    }

    /**
     * Update the specified emergency contact.
     */
    public function update(Request $request, $id) {
        $emergency = Emergency::findOrFail($id);

        $validated = $request->validate([
            'upazila_id' => 'required|exists:upazilas,id|unique:emergencies,upazila_id,' . $id,
            'fire_service_number' => 'nullable|string|max:20',
            'police_number' => 'nullable|string|max:20',
            'hospital_number' => 'nullable|string|max:20',
        ], [
            'upazila_id.unique' => 'Emergency contacts already exist for this upazila.',
        ]);

        $emergency->update($validated);

        return redirect()->route('emergencies.index')
            ->with('success', 'Emergency contacts updated successfully!');
    }

    /**
     * Remove the specified emergency contact.
     */
    public function destroy($id) {
        $emergency = Emergency::findOrFail($id);
        $emergency->delete();

        return redirect()->route('emergencies.index')
            ->with('success', 'Emergency contacts deleted successfully!');
    }
}
