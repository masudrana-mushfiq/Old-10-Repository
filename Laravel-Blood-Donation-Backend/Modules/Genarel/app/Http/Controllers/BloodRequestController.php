<?php

namespace Modules\Genarel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Genarel\Models\BloodRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Modules\Donar\Models\Donars;
use Modules\Donar\Models\Donation;

class BloodRequestController extends Controller {
    /**
     * Show all blood requests (Web view for dashboard).
     */
    public function indexWeb(Request $request) {
        $user = Auth::user();
        $query = BloodRequest::with(['user', 'zila', 'upazila'])->latest();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('contact_phone', 'like', "%{$search}%")
                    ->orWhere('hospital_name', 'like', "%{$search}%")
                    ->orWhere('blood_group_needed', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by urgency
        if ($request->has('urgency') && $request->urgency != 'all') {
            $query->where('urgency', $request->urgency);
        }

        // Filter by blood group
        if ($request->has('blood_group') && $request->blood_group) {
            $query->where('blood_group_needed', $request->blood_group);
        }

        // Filter by zila
        if ($request->has('zila_id') && $request->zila_id) {
            $query->where('zila_id', $request->zila_id);
        }

        // Filter by upazila
        if ($request->has('upazila_id') && $request->upazila_id) {
            $query->where('upazila_id', $request->upazila_id);
        }

        $requests = $query->paginate(25);

        // Load forwarded upazilas for each request
        $allForwardedUpazilaIds = [];
        foreach ($requests as $req) {
            if ($req->forward_to && is_array($req->forward_to)) {
                $allForwardedUpazilaIds = array_merge($allForwardedUpazilaIds, $req->forward_to);
            }
        }

        // Get all unique forwarded upazilas with their details
        $forwardedUpazilas = [];
        if (!empty($allForwardedUpazilaIds)) {
            $forwardedUpazilas = \Modules\User\Models\Upazila::whereIn('id', array_unique($allForwardedUpazilaIds))
                ->get()
                ->keyBy('id');
        }

        // Get statistics (always from all records)
        $stats = [
            'total' => BloodRequest::count(),
            'pending' => BloodRequest::where('status', 'pending')->count(),
            'approved' => BloodRequest::where('status', 'approved')->count(),
            'fulfilled' => BloodRequest::where('status', 'fulfilled')->count(),
            'urgent' => BloodRequest::where('urgency', 'urgent')->count(),
        ];

        $zilas = \Modules\User\Models\Zila::orderBy('name')->get();
        $upazilas = \Modules\User\Models\Upazila::orderBy('name')->get();
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

        return view('genarel::blood-requests.index', compact('requests', 'stats', 'zilas', 'upazilas', 'bloodGroups', 'forwardedUpazilas'));
    }

    /**
     * Show all blood requests (API).
     */
    public function index(Request $request) {
        $user = Auth::user();

        // Get per_page from request, default to 15
        $perPage = $request->get('per_page', 15);

        // Validate per_page to prevent abuse
        if ($perPage > 100) {
            $perPage = 100;
        }

        // Show only approved blood requests:
        // 1. Where upazila_id matches user's upazila_id
        // 2. OR where forward_to (JSON array) contains user's upazila_id
        $requests = BloodRequest::with(['user', 'zila', 'upazila'])
            ->where('status', 'approved')
            ->where(function ($query) use ($user) {
                // Only show requests if user has an upazila_id
                if ($user->upazila_id) {
                    // Show requests in user's upazila
                    $query->where('upazila_id', $user->upazila_id);

                    // OR show requests that were forwarded to user's upazila
                    // forward_to is a JSON array of upazila IDs: [1, 2, 3]
                    // Use whereJsonContains with both integer and string to handle type variations
                    $query->orWhere(function ($q) use ($user) {
                        $q->whereNotNull('forward_to')
                            // Try as integer first (most common case)
                            ->where(function ($subQ) use ($user) {
                                $subQ->whereJsonContains('forward_to', (int)$user->upazila_id)
                                    // Also try as string in case JSON stores as strings
                                    ->orWhereJsonContains('forward_to', (string)$user->upazila_id);
                            });
                    });
                } else {
                    // If user has no upazila_id, return empty results
                    $query->whereRaw('1 = 0'); // Always false condition
                }
            })
            ->latest()
            ->paginate($perPage);

        return apiResponse(true, 200, 'Blood requests fetched successfully', $requests);
    }

    /**
     * Update blood request status (Web).
     */
    public function updateStatus(Request $request, $id) {
        $request->validate([
            'status' => 'required|in:pending,approved,fulfilled,cancelled'
        ]);

        $bloodRequest = BloodRequest::findOrFail($id);
        $bloodRequest->status = $request->status;
        $bloodRequest->save();

        return back()->with('success', 'Blood request status updated successfully!');
    }

    /**
     * Show form to create blood request (Web).
     */
    public function createWeb() {
        $zilas = \Modules\User\Models\Zila::orderBy('name')->get();
        $upazilas = \Modules\User\Models\Upazila::orderBy('name')->get();
        return view('genarel::blood-requests.create', compact('zilas', 'upazilas'));
    }

    /**
     * Store blood request from web form.
     */
    public function storeWeb(Request $request) {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'blood_group_needed' => 'required|string|max:10',
            'units_needed' => 'required|integer|min:1',
            'urgency' => 'required|string|max:100',
            'hospital_name' => 'nullable|string|max:255',
            'hospital_address' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'medical_reason' => 'nullable|string',
            'required_by' => 'required|date',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'status' => 'nullable|in:pending,approved,fulfilled,cancelled',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['status'] = $data['status'] ?? 'pending';

        BloodRequest::create($data);

        return redirect()->route('blood-requests.index')->with('success', 'Blood request created successfully!');
    }

    /**
     * Show form to edit blood request (Web).
     */
    public function editWeb($id) {
        $bloodRequest = BloodRequest::findOrFail($id);
        $zilas = \Modules\User\Models\Zila::orderBy('name')->get();
        $upazilas = \Modules\User\Models\Upazila::orderBy('name')->get();
        return view('genarel::blood-requests.edit', compact('bloodRequest', 'zilas', 'upazilas'));
    }

    /**
     * Update blood request from web form.
     */
    public function updateWeb(Request $request, $id) {
        $bloodRequest = BloodRequest::findOrFail($id);

        $request->validate([
            'patient_name' => 'required|string|max:255',
            'blood_group_needed' => 'required|string|max:10',
            'units_needed' => 'required|integer|min:1',
            'urgency' => 'required|string|max:100',
            'hospital_name' => 'nullable|string|max:255',
            'hospital_address' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'medical_reason' => 'nullable|string',
            'required_by' => 'required|date',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'status' => 'required|in:pending,approved,fulfilled,cancelled',
        ]);

        $data = $request->all();
        $bloodRequest->update($data);

        return redirect()->route('blood-requests.index')->with('success', 'Blood request updated successfully!');
    }

    /**
     * Delete blood request (Web - Super Admin only).
     */
    public function destroyWeb($id) {
        $bloodRequest = BloodRequest::findOrFail($id);
        $bloodRequest->delete();

        return redirect()->route('blood-requests.index')->with('success', 'Blood request deleted successfully!');
    }

    /**
     * Create a new blood request (API).
     */
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'patient_name' => 'required|string|max:255',
            'blood_group_needed' => 'required|string|max:10',
            'units_needed' => 'required|integer|min:1',
            'urgency' => 'required|string|max:100',
            'hospital_name' => 'nullable|string|max:255',
            'hospital_address' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'medical_reason' => 'nullable|string',
            'required_by' => 'required|date',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
        ]);

        if ($validator->fails()) {
            return apiResponse(false, 422, 'Validation failed', $validator->errors());
        }

        $data = $validator->validated();
        $data['user_id'] = Auth::id();

        $requestRecord = BloodRequest::create($data);

        // Load relationships for notification
        $requestRecord->load(['user', 'zila', 'upazila']);

        // Send notification to admins in the same upazila (or zila if upazila not set)
        try {
            // Prepare blood request details for notification
            $bloodRequestDetails = [
                'blood_request_id' => $requestRecord->id,
                'patient_name' => $requestRecord->patient_name,
                'blood_group_needed' => $requestRecord->blood_group_needed,
                'units_needed' => $requestRecord->units_needed,
                'urgency' => $requestRecord->urgency,
                'hospital_name' => $requestRecord->hospital_name,
                'hospital_address' => $requestRecord->hospital_address,
                'contact_name' => $requestRecord->contact_name,
                'contact_phone' => $requestRecord->contact_phone,
                'contact_email' => $requestRecord->contact_email,
                'required_by' => $requestRecord->required_by,
                'status' => $requestRecord->status,
                'zila' => $requestRecord->zila ? [
                    'id' => $requestRecord->zila->id,
                    'name' => $requestRecord->zila->name,
                    'bn_name' => $requestRecord->zila->bn_name ?? null,
                ] : null,
                'upazila' => $requestRecord->upazila ? [
                    'id' => $requestRecord->upazila->id,
                    'name' => $requestRecord->upazila->name,
                    'bn_name' => $requestRecord->upazila->bn_name ?? null,
                ] : null,
                'created_by' => $requestRecord->user ? [
                    'id' => $requestRecord->user->id,
                    'name' => $requestRecord->user->name,
                    'phone_number' => $requestRecord->user->phone_number,
                ] : null,
            ];

            // Prepare notification payload with route
            $notificationPayload = [
                'blood_request_id' => (string) $requestRecord->id,
                'blood_request_details' => $bloodRequestDetails,
                'route' => '/admin-blood-requests',
            ];

            $notificationResult = null;
            $urgencyText = $requestRecord->urgency === 'urgent' ? 'জরুরি' : ($requestRecord->urgency === 'critical' ? 'ক্রিটিকাল' : 'সাধারণ');
            $notificationMessage = "নতুন রক্তের অনুরোধ: {$requestRecord->patient_name} এর জন্য {$requestRecord->blood_group_needed} রক্তের গ্রুপ প্রয়োজন। জরুরিতা: {$urgencyText}";

            // Send notification to admins in upazila if available, otherwise send to zila admins
            // Idempotency check is handled inside sendToUpazilaAdmins method
            if ($requestRecord->upazila_id) {
                $notificationResult = NotificationHelper::sendToUpazilaAdmins(
                    $requestRecord->upazila_id,
                    'নতুন রক্তের অনুরোধ',
                    $notificationMessage,
                    'blood_request',
                    $notificationPayload
                );
            }
        } catch (\Exception $e) {
            // Don't fail the request if notification fails
            Log::error("Error sending blood request notification: " . $e->getMessage(), [
                'blood_request_id' => $requestRecord->id,
                'trace' => $e->getTraceAsString()
            ]);
        }

        // Format response similar to your apiResponse example
        $responseData = [
            'id' => $requestRecord->id,
            'patient_name' => $requestRecord->patient_name,
            'blood_group_needed' => $requestRecord->blood_group_needed,
            'units_needed' => $requestRecord->units_needed,
            'urgency' => $requestRecord->urgency,
            'hospital_name' => $requestRecord->hospital_name,
            'hospital_address' => $requestRecord->hospital_address,
            'contact_name' => $requestRecord->contact_name,
            'contact_phone' => $requestRecord->contact_phone,
            'contact_email' => $requestRecord->contact_email,
            'medical_reason' => $requestRecord->medical_reason,
            'required_by' => $requestRecord->required_by,
            'status' => $requestRecord->status,
            'zila' => $requestRecord->zila ?: null,
            'upazila' => $requestRecord->upazila ?: null,
            'created_at' => $requestRecord->created_at,
        ];

        return apiResponse(true, 201, 'Blood request created successfully', $responseData);
    }

    /**
     * Update blood request status (API - Admin only).
     */
    public function updateStatusApi(Request $request, $id) {
        $user = Auth::user();

        // Only admins can update status

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:pending,approved,rejected,in_progress,fulfilled'
        ]);

        if ($validator->fails()) {
            return apiResponse(false, 422, 'Validation failed', $validator->errors());
        }

        $bloodRequest = BloodRequest::with(['user', 'zila', 'upazila'])->findOrFail($id);
        $oldStatus = $bloodRequest->status;
        $bloodRequest->status = $request->status;
        $bloodRequest->save();

        // Reload relationships
        $bloodRequest->refresh();

        // Send notification to the request creator about status update
        if ($bloodRequest->user && $oldStatus !== $request->status) {
            try {
                $statusMessages = [
                    'approved' => [
                        'title' => 'রক্তের অনুরোধ অনুমোদিত',
                        'message' => "আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) সফলভাবে অনুমোদিত হয়েছে। {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ প্রয়োজন। রক্তদাতাদের কাছে আপনার অনুরোধ পাঠানো হয়েছে।",
                    ],
                    'rejected' => [
                        'title' => 'রক্তের অনুরোধ প্রত্যাখ্যান',
                        'message' => "দুঃখিত, আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) প্রত্যাখ্যান করা হয়েছে। আরও তথ্যের জন্য সহায়তা বিভাগে যোগাযোগ করুন।",
                    ],
                    'in_progress' => [
                        'title' => 'রক্তদাতা অনুরোধ গ্রহণ করেছেন',
                        'message' => "সুসংবাদ! একজন রক্তদাতা আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) গ্রহণ করেছেন। {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ পাওয়ার প্রক্রিয়া চলছে।",
                    ],
                    'fulfilled' => [
                        'title' => 'রক্তের অনুরোধ পূরণ হয়েছে',
                        'message' => "অভিনন্দন! আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) সফলভাবে পূরণ হয়েছে। {$bloodRequest->patient_name} এর জন্য প্রয়োজনীয় রক্ত পাওয়া গেছে।",
                    ],
                    'pending' => [
                        'title' => 'রক্তের অনুরোধ স্ট্যাটাস আপডেট',
                        'message' => "আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) এর স্ট্যাটাস পেন্ডিং এ আপডেট করা হয়েছে। আমরা শীঘ্রই আপনার অনুরোধ পর্যালোচনা করব।",
                    ],
                ];

                $statusInfo = $statusMessages[$request->status] ?? $statusMessages['pending'];

                // Prepare notification payload
                $notificationPayload = [
                    'blood_request_id' => (string) $bloodRequest->id,
                    'status' => $request->status,
                    'old_status' => $oldStatus,
                    'route' => '/notifications',
                ];

                // Send notification to the request creator
                NotificationHelper::sendToUser(
                    $bloodRequest->user,
                    $statusInfo['title'],
                    $statusInfo['message'],
                    'blood_request_status_update',
                    $notificationPayload,
                    true
                );

                Log::info("Blood request status update notification sent to user {$bloodRequest->user->id} for request {$bloodRequest->id} with status: {$request->status}");
            } catch (\Exception $e) {
                // Don't fail the request if notification fails
                Log::error("Error sending blood request status update notification to creator: " . $e->getMessage(), [
                    'blood_request_id' => $bloodRequest->id,
                    'user_id' => $bloodRequest->user->id ?? null,
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        // Send notifications to all donors with matching blood group when status is approved
        if ($request->status === 'approved' && $oldStatus !== 'approved') {
            try {
                // Get all approved donors with matching blood group and available status
                $matchingDonors = User::role('donor')
                    ->whereHas('donar', function ($query) use ($bloodRequest) {
                        $query->where('blood_group', $bloodRequest->blood_group_needed)
                            ->where('status', 'approved')
                            ->where('available', true);
                    })
                    ->with(['donar', 'zila', 'upazila'])
                    ->get();

                Log::info("Found {$matchingDonors->count()} donor(s) with blood group {$bloodRequest->blood_group_needed} for blood request {$bloodRequest->id}");

                if ($matchingDonors->isNotEmpty()) {
                    // Prepare blood request details for notification
                    $bloodRequestDetails = [
                        'blood_request_id' => $bloodRequest->id,
                        'patient_name' => $bloodRequest->patient_name,
                        'blood_group_needed' => $bloodRequest->blood_group_needed,
                        'units_needed' => $bloodRequest->units_needed,
                        'urgency' => $bloodRequest->urgency,
                        'hospital_name' => $bloodRequest->hospital_name,
                        'hospital_address' => $bloodRequest->hospital_address,
                        'contact_name' => $bloodRequest->contact_name,
                        'contact_phone' => $bloodRequest->contact_phone,
                        'contact_email' => $bloodRequest->contact_email,
                        'required_by' => $bloodRequest->required_by,
                        'status' => $bloodRequest->status,
                        'zila' => $bloodRequest->zila ? [
                            'id' => $bloodRequest->zila->id,
                            'name' => $bloodRequest->zila->name,
                            'bn_name' => $bloodRequest->zila->bn_name ?? null,
                        ] : null,
                        'upazila' => $bloodRequest->upazila ? [
                            'id' => $bloodRequest->upazila->id,
                            'name' => $bloodRequest->upazila->name,
                            'bn_name' => $bloodRequest->upazila->bn_name ?? null,
                        ] : null,
                    ];

                    // Prepare notification payload with route
                    $notificationPayload = [
                        'blood_request_id' => (string) $bloodRequest->id,
                        'blood_request_details' => $bloodRequestDetails,
                        'route' => '/notifications',
                    ];

                    $urgencyText = $bloodRequest->urgency === 'urgent' ? 'জরুরি' : ($bloodRequest->urgency === 'critical' ? 'ক্রিটিকাল' : 'সাধারণ');
                    $notificationMessage = "নতুন অনুমোদিত রক্তের অনুরোধ: {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ প্রয়োজন। জরুরিতা: {$urgencyText}";

                    // Send notification to all matching donors
                    $notificationResult = NotificationHelper::sendToUsers(
                        $matchingDonors,
                        'নতুন রক্তের অনুরোধ অনুমোদিত',
                        $notificationMessage,
                        'blood_request_approved',
                        $notificationPayload,
                        true
                    );

                    Log::info("Blood request approval notification sent to {$notificationResult['users_notified']} donor(s). Total devices: {$notificationResult['total_sent']}");
                } else {
                    Log::info("No matching donors found for blood group {$bloodRequest->blood_group_needed}");
                }
            } catch (\Exception $e) {
                // Don't fail the request if notification fails
                Log::error("Error sending blood request approval notifications: " . $e->getMessage(), [
                    'blood_request_id' => $bloodRequest->id,
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        return apiResponse(true, 200, 'Blood request status updated successfully', [
            'id' => $bloodRequest->id,
            'patient_name' => $bloodRequest->patient_name,
            'blood_group_needed' => $bloodRequest->blood_group_needed,
        ]);
    }

    /**
     * Forward blood request to one or more upazilas (API - Admin only).
     */
    public function forward(Request $request, $id) {
        $user = Auth::user();

        // Check if user is admin
        if (!$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            return apiResponse(false, 403, 'Access denied. Only admins can forward blood requests.');
        }

        $validator = Validator::make($request->all(), [
            'upazila_ids' => 'required|array|min:1',
            'upazila_ids.*' => 'required|integer|exists:upazilas,id',
        ]);

        if ($validator->fails()) {
            return apiResponse(false, 422, 'Validation failed', [
                'errors' => $validator->errors()
            ]);
        }

        // Get the blood request
        $bloodRequest = BloodRequest::find($id);

        if (!$bloodRequest) {
            return apiResponse(false, 404, 'Blood request not found', [
                'blood_request_id' => $id
            ]);
        }

        // Get current forward_to array or initialize as empty array
        $currentForwardTo = $bloodRequest->forward_to ?? [];

        // Merge new upazila IDs with existing ones (avoid duplicates)
        $newUpazilaIds = $request->input('upazila_ids');
        $mergedForwardTo = array_unique(array_merge($currentForwardTo, $newUpazilaIds));

        // Update the forward_to field
        $bloodRequest->forward_to = array_values($mergedForwardTo); // Re-index array
        $bloodRequest->save();

        // Load relationships for response
        $bloodRequest->load(['user', 'zila', 'upazila']);

        // Send notifications to admins in forwarded upazilas
        try {
            $upazilaIds = $request->input('upazila_ids');
            $forwardedCount = 0;

            foreach ($upazilaIds as $upazilaId) {
                // Skip if already in forward_to (to avoid duplicate notifications)
                if (in_array($upazilaId, $currentForwardTo)) {
                    continue;
                }

                // Get the forwarding upazila details
                $forwardingUpazila = \Modules\User\Models\Upazila::find($upazilaId);
                $upazilaName = $forwardingUpazila ? ($forwardingUpazila->bn_name ?? $forwardingUpazila->name) : '';

                // Prepare notification payload
                $notificationPayload = [
                    'blood_request_id' => (string) $bloodRequest->id,
                    'blood_request_details' => [
                        'patient_name' => $bloodRequest->patient_name,
                        'blood_group_needed' => $bloodRequest->blood_group_needed,
                        'units_needed' => $bloodRequest->units_needed,
                        'urgency' => $bloodRequest->urgency,
                        'hospital_name' => $bloodRequest->hospital_name,
                        'contact_phone' => $bloodRequest->contact_phone,
                    ],
                    'route' => '/admin-blood-requests',
                    'forwarded' => true,
                ];

                $urgencyText = $bloodRequest->urgency === 'urgent' ? 'জরুরি' : ($bloodRequest->urgency === 'critical' ? 'ক্রিটিকাল' : 'সাধারণ');
                $notificationMessage = "নতুন রক্তের অনুরোধ ফরওয়ার্ড ({$upazilaName}): {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ প্রয়োজন ({$bloodRequest->units_needed} ইউনিট)। জরুরিতা: {$urgencyText}। হাসপাতাল: {$bloodRequest->hospital_name}";

                // Send notification to admins in the forwarded upazila
                $result = NotificationHelper::sendToUpazilaAdmins(
                    $upazilaId,
                    'রক্তের অনুরোধ ফরওয়ার্ড',
                    $notificationMessage,
                    'blood_request_forwarded',
                    $notificationPayload
                );

                if ($result['success']) {
                    $forwardedCount++;
                }
            }

            Log::info("Blood request {$bloodRequest->id} forwarded to {$forwardedCount} upazila(s) by admin {$user->id}");
        } catch (\Exception $e) {
            // Don't fail the request if notification fails
            Log::error("Error sending forward notification: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
        }

        return apiResponse(true, 200, 'Blood request forwarded successfully', [
            'blood_request' => $bloodRequest,
            'forwarded_to' => $bloodRequest->forward_to,
            'new_upazilas' => $request->input('upazila_ids'),
        ]);
    }

    /**
     * Get all blood requests filtered by status (Admin and Donor only).
     */
    public function getByStatus(Request $request) {
        $user = Auth::user();

        // Check if user is admin or donor
        if (!$user->hasRole('admin') && !$user->hasRole('super-admin') && !$user->hasRole('donor')) {
            return apiResponse(false, 403, 'Access denied. Only admins and donors can view requests by status.', []);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,approved,rejected,in_progress,fulfilled'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        // Get per_page from request, default to 15
        $perPage = $validated['per_page'] ?? 15;

        // Build query
        $query = BloodRequest::with(['user', 'zila', 'upazila', 'donations'])
            ->where('status', $validated['status'])
            ->latest();

        // If user is donor (not admin), filter by their location
        if (!$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            if ($user->upazila_id) {
                $query->where('upazila_id', $user->upazila_id);
            } elseif ($user->zila_id) {
                $query->where('zila_id', $user->zila_id);
            }
        }

        $requests = $query->paginate($perPage);

        return apiResponse(true, 200, 'Blood requests fetched successfully', $requests);
    }
}
