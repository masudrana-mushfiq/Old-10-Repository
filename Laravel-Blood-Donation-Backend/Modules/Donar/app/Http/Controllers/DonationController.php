<?php

namespace Modules\Donar\Http\Controllers;

use App\Models\User;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Modules\Donar\Models\Donation;
use Modules\Donar\Models\Donars;
use Modules\Genarel\Models\BloodRequest;
use Modules\Genarel\Models\DonationLike;
use Modules\Genarel\Models\DonationComment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller {
    /**
     * Display a listing of all donations.
     * Super admin can see all donations and change status.
     */
    public function index(Request $request) {
        $user = Auth::user();

        // Check if user is super admin
        if (!$user->hasRole('super-admin')) {
            return redirect()->route('dashboard.index')
                ->with('error', 'Access denied. Only super-admins can view all donations.');
        }

        $query = Donation::with([
            'donar.user' => function ($q) {
                $q->select('id', 'name', 'email', 'phone_number');
            },
            'bloodRequest' => function ($q) {
                $q->select('id', 'patient_name', 'blood_group_needed', 'hospital_name', 'status');
            }
        ]);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by donor
        if ($request->has('donar_id') && $request->donar_id) {
            $query->where('donar_id', $request->donar_id);
        }

        // Filter by upazila
        if ($request->has('upazila_id') && $request->upazila_id) {
            $query->whereHas('donar.user', function ($q) use ($request) {
                $q->where('upazila_id', $request->upazila_id);
            });
        }

        // Search by donor name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('donar.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $donations = $query->latest('created_at')->paginate(25);

        // Get statistics
        $stats = [
            'total' => Donation::count(),
            'pending' => Donation::where('status', 'pending')->count(),
            'processing' => Donation::where('status', 'processing')->count(),
            'completed' => Donation::where('status', 'completed')->count(),
            'cancelled' => Donation::where('status', 'cancelled')->count(),
        ];

        // Get donors for filter dropdown
        // Now that relationship explicitly specifies foreign key, has() should work correctly
        $donors = Donars::with('user:id,name')
            ->has('donations')
            ->get()
            ->map(function ($donar) {
                return [
                    'id' => $donar->id,
                    'name' => $donar->user->name ?? 'Unknown'
                ];
            });

        $upazilas = \Modules\User\Models\Upazila::orderBy('name')->get();

        return view('donar::donations.index', compact('donations', 'stats', 'donors', 'upazilas'));
    }
    /**
     * Create a donation and fulfill a blood request.
     * Admins can create donations for any donor or themselves.
     * Regular users can only create donations for themselves.
     */
    public function createDonation(Request $request) {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('super-admin');

        $validated = $request->validate([
            'blood_request_id' => ['required', 'exists:blood_requests,id'],
            'donation_date' => ['required', 'date'],
            'donar_id' => ['nullable', 'exists:donars,id'], // Admin can specify which donor
            'status' => ['required', 'string', 'in:pending,processing,completed,cancelled'],
            'location' => ['required', 'string', 'max:255'],
            'hospital_name' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Get the blood request with relationships
        $bloodRequest = BloodRequest::with(['user', 'upazila'])->findOrFail($validated['blood_request_id']);

        // Check if request is already fulfilled or in progress
        if ($bloodRequest->status === 'fulfilled') {
            return apiResponse(false, 400, 'This blood request has already been fulfilled.', []);
        }

        // If already in_progress, we can still create another donation (multiple donors can fulfill same request)
        // But we'll update it to in_progress anyway if it's not already

        // Determine which donor to use
        if ($validated['donar_id'] ?? null) {
            // Admin specified a donor ID
            if (!$isAdmin) {
                return apiResponse(false, 403, 'Only admins can create donations for other donors.', []);
            }
            $donar = Donars::with('user')->findOrFail($validated['donar_id']);
        } else {
            // Use the authenticated user's donor profile
            $donar = Donars::with('user')->where('user_id', $user->id)->first();
            if (!$donar) {
                if ($isAdmin) {
                    // Admin must specify a donar_id if they don't have their own donor profile
                    return apiResponse(false, 400, 'As an admin, you must specify a donar_id to create a donation.', []);
                }
                return apiResponse(false, 400, 'You must have a donor profile to create a donation.', []);
            }
        }

        // Check if donor's blood group is compatible with the required blood group
        if (!$this->isBloodTypeCompatible($donar->blood_group, $bloodRequest->blood_group_needed)) {
            return apiResponse(false, 400, 'The donor\'s blood group is not compatible with the required blood group for transfusion.', []);
        }

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('donations', 'public');
        }

        // Create the donation with default status 'pending'
        $donationStatus = $validated['status'] ?? 'pending';
        $donation = Donation::create([
            'donar_id' => $donar->id,
            'blood_request_id' => $bloodRequest->id,
            'donation_date' => $validated['donation_date'],
            'status' => $donationStatus,
            'location' => $validated['location'] ?? $bloodRequest->hospital_name,
            'hospital_name' => $validated['hospital_name'] ?? $bloodRequest->hospital_name,
            'notes' => $validated['notes'] ?? null,
            'image' => $imagePath,
        ]);

        // Update blood request status to in_progress when donation is created (if not already fulfilled)
        if ($bloodRequest->status !== 'fulfilled' && $bloodRequest->status !== 'in_progress') {
            $bloodRequest->status = 'in_progress';
            $bloodRequest->save();
        }

        // Only update donor stats if donation is already completed
        if ($donationStatus === 'completed') {
            $donar->total_donations = ($donar->total_donations ?? 0) + 1;
            $donar->last_donation_date = $validated['donation_date'];
            $donar->save();

            // Mark blood request as fulfilled when donation is completed
            $bloodRequest->status = 'fulfilled';
            $bloodRequest->save();
        }

        // Send notifications when donation is created (based on status)
        try {
            // Get donor user info for notification
            $donorUser = $donar->user;
            $donorName = $donorUser ? $donar->user->name : 'একজন রক্তদাতা';

            // Define status-based notification messages
            $statusMessages = [
                'pending' => [
                    'title_creator' => 'রক্তদাতা অনুরোধ গ্রহণ করেছেন',
                    'message_creator' => "সুসংবাদ! {$donorName} আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) গ্রহণ করেছেন। {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ পাওয়ার প্রক্রিয়া শুরু হয়েছে।",
                    'title_admin' => 'রক্তদান অনুরোধ গ্রহণ',
                    'message_admin' => "একজন রক্তদাতা ({$donorName}) রক্তের অনুরোধ (#{$bloodRequest->id}) গ্রহণ করেছেন। {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ প্রয়োজন।",
                ],
                'processing' => [
                    'title_creator' => 'রক্তদান প্রক্রিয়াধীন',
                    'message_creator' => "{$donorName} এর রক্তদান প্রক্রিয়া চলছে। আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) এর জন্য {$bloodRequest->patient_name} এর রক্ত পাওয়ার প্রক্রিয়া সম্পন্ন হচ্ছে।",
                    'title_admin' => 'রক্তদান প্রক্রিয়াধীন',
                    'message_admin' => "রক্তদাতা ({$donorName}) এর রক্তদান প্রক্রিয়া চলছে। রক্তের অনুরোধ (#{$bloodRequest->id}) - {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ।",
                ],
                'completed' => [
                    'title_creator' => 'রক্তের অনুরোধ পূরণ হয়েছে',
                    'message_creator' => "অভিনন্দন! {$donorName} এর রক্তদান সম্পন্ন হয়েছে। আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) সফলভাবে পূরণ হয়েছে। {$bloodRequest->patient_name} এর জন্য প্রয়োজনীয় রক্ত পাওয়া গেছে।",
                    'title_admin' => 'রক্তদান সম্পন্ন হয়েছে',
                    'message_admin' => "রক্তদাতা ({$donorName}) এর রক্তদান সফলভাবে সম্পন্ন হয়েছে। রক্তের অনুরোধ (#{$bloodRequest->id}) পূরণ হয়েছে - {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ পাওয়া গেছে।",
                ],
                'cancelled' => [
                    'title_creator' => 'রক্তদান বাতিল হয়েছে',
                    'message_creator' => "দুঃখিত, {$donorName} এর রক্তদান বাতিল হয়েছে। আপনার রক্তের অনুরোধ (#{$bloodRequest->id}) এর জন্য রক্তদান বাতিল করা হয়েছে।",
                    'title_admin' => 'রক্তদান বাতিল হয়েছে',
                    'message_admin' => "রক্তদাতা ({$donorName}) এর রক্তদান বাতিল হয়েছে। রক্তের অনুরোধ (#{$bloodRequest->id}) - {$bloodRequest->patient_name} এর জন্য {$bloodRequest->blood_group_needed} রক্তের গ্রুপ।",
                ],
            ];

            $statusInfo = $statusMessages[$donationStatus] ?? $statusMessages['pending'];

            // Notify the blood request creator
            if ($bloodRequest->user) {
                $requestCreatorPayload = [
                    'blood_request_id' => (string) $bloodRequest->id,
                    'donation_id' => (string) $donation->id,
                    'donor_name' => $donorName,
                    'blood_group' => $donar->blood_group,
                    'status' => $donationStatus,
                    'route' => '/notifications',
                ];

                NotificationHelper::sendToUser(
                    $bloodRequest->user,
                    $statusInfo['title_creator'],
                    $statusInfo['message_creator'],
                    'donation_created',
                    $requestCreatorPayload,
                    true
                );

                Log::info("Donation creation notification sent to blood request creator {$bloodRequest->user->id} for request {$bloodRequest->id} with status: {$donationStatus}");
            }
        } catch (\Exception $e) {
            // Don't fail the request if notification fails
            Log::error("Error sending donation creation notifications: " . $e->getMessage(), [
                'donation_id' => $donation->id,
                'blood_request_id' => $bloodRequest->id,
                'status' => $donationStatus,
                'trace' => $e->getTraceAsString()
            ]);
        }

        return apiResponse(true, 201, 'Donation created successfully', [
            'donation' => $donation->load('donar'),
            'blood_request' => $bloodRequest->fresh(),
            'donar' => $donar->fresh(),
            'image_url' => $imagePath ? asset('storage/' . $imagePath) : null,
        ]);
    }

    /**
     * Update donation status.
     * Admins can update any donation status.
     * Donors can update their own donation status.
     * When status is changed to 'completed', the blood request will be marked as 'fulfilled'.
     */
    public function updateDonationStatus(Request $request, $id) {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('super-admin');

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,completed,cancelled'],
        ]);

        $donation = Donation::with(['donar', 'bloodRequest'])->findOrFail($id);

        // Check if user is admin or owns the donation (donor can update their own donations)
        $donorUser = $donation->donar->user;
        $isDonor = $user->hasRole('donor');
        $ownsDonation = $donorUser->id === $user->id;

        if (!$isAdmin && !($isDonor && $ownsDonation)) {
            return apiResponse(false, 403, 'You can only update your own donations.', []);
        }

        $oldStatus = $donation->status;
        $donation->status = $validated['status'];
        $donation->save();

        // If status changed to 'completed', update blood request and donor stats
        if ($validated['status'] === 'completed' && $oldStatus !== 'completed') {
            // Update donor profile stats FIRST (always update, regardless of blood request)
            $donar = $donation->donar;
            if ($donar) {
                $donar->total_donations = ($donar->total_donations ?? 0) + 1;

                // Update last donation date if this donation date is more recent
                if (
                    !$donar->last_donation_date ||
                    ($donation->donation_date && strtotime($donation->donation_date) > strtotime($donar->last_donation_date))
                ) {
                    $donar->last_donation_date = $donation->donation_date;
                }
                $donar->save();
                Log::info("Updated donor stats: Donor ID {$donar->id}, Total donations: {$donar->total_donations}");
            }

            // Update blood request status if exists
            $bloodRequest = $donation->bloodRequest;
            if ($bloodRequest) {
                $bloodRequest->status = 'fulfilled';
                $bloodRequest->save();

                // Send notifications when donation is completed
                try {
                    // Notify the donor who completed the donation
                    $donorUser = $donation->donar->user;
                    if ($donorUser) {
                        $donorNotificationPayload = [
                            'blood_request_id' => (string) $bloodRequest->id,
                            'donation_id' => (string) $donation->id,
                            'patient_name' => $bloodRequest->patient_name,
                            'status' => 'fulfilled',
                            'route' => '/notifications',
                        ];

                        NotificationHelper::sendToUser(
                            $donorUser,
                            'রক্তদান সম্পন্ন হয়েছে',
                            "অভিনন্দন! আপনি {$bloodRequest->patient_name} এর জন্য রক্তদান সফলভাবে সম্পন্ন করেছেন। আপনার মহানুভবতার জন্য ধন্যবাদ।",
                            'donation_completed',
                            $donorNotificationPayload,
                            true
                        );
                    }
                } catch (\Exception $e) {
                    // Don't fail the request if notification fails
                    Log::error("Error sending donation completion notifications: " . $e->getMessage(), [
                        'donation_id' => $donation->id,
                        'blood_request_id' => $bloodRequest->id ?? null,
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
        }

        // If status changed from 'completed' to something else, decrement the count
        if ($oldStatus === 'completed' && $validated['status'] !== 'completed') {
            $donar = $donation->donar;
            if ($donar) {
                $donar->total_donations = max(0, ($donar->total_donations ?? 1) - 1);
                $donar->save();
                Log::info("Decremented donor stats: Donor ID {$donar->id}, Total donations: {$donar->total_donations}");
            }
        }

        // Refresh donation with updated relationships
        $donation->refresh();
        $donation->load(['donar', 'bloodRequest']);

        return apiResponse(true, 200, 'Donation status updated successfully');
    }

    /**
     * Get donations filtered by status.
     * Admins see all donations from their upazila.
     * Donors see only their own donations.
     * Optimized for 1M+ users using subqueries and selective column loading.
     */
    public function getDonationsByStatus(Request $request) {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('super-admin');
        $isDonor = $user->hasRole('donor');

        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:pending,processing,completed,cancelled'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        // Get pagination parameters from request
        $perPage = $request->get('per_page', 15);
        if ($perPage > 100) {
            $perPage = 100;
        }

        // Build optimized query for 1M+ users
        // Select only needed columns to reduce memory usage
        $query = Donation::select([
            'donations.id',
            'donations.donar_id',
            'donations.blood_request_id',
            'donations.donation_date',
            'donations.status',
            'donations.location',
            'donations.hospital_name',
            'donations.notes',
            'donations.image',
            'donations.created_at',
            'donations.updated_at'
        ]);

        if ($isAdmin) {
            // Admin: Show all donations from their upazila
            // Use direct join instead of whereHas for maximum performance with 1M+ users
            if (!$user->upazila_id) {
                return apiResponse(false, 400, 'Admin user must have an upazila assigned.', []);
            }

            // Use direct join for better performance - faster than whereHas or subqueries
            // This leverages database indexes directly
            $query->join('donars', 'donations.donar_id', '=', 'donars.id')
                ->join('users', 'donars.user_id', '=', 'users.id')
                ->where('users.upazila_id', $user->upazila_id)
                ->groupBy([
                    'donations.id',
                    'donations.donar_id',
                    'donations.blood_request_id',
                    'donations.donation_date',
                    'donations.status',
                    'donations.location',
                    'donations.hospital_name',
                    'donations.notes',
                    'donations.image',
                    'donations.created_at',
                    'donations.updated_at'
                ]);
        } elseif ($isDonor) {
            // Donor: Show only their own donations
            // Use direct where clause (fastest approach)
            $donar = Donars::where('user_id', $user->id)->select('id')->first();
            if (!$donar) {
                return apiResponse(false, 400, 'You must have a donor profile to view donations.', []);
            }
            $query->where('donations.donar_id', $donar->id);
        } else {
            return apiResponse(false, 403, 'Access denied. Only admins and donors can view donations.', []);
        }

        // Filter by status if provided
        if (isset($validated['status'])) {
            $query->where('donations.status', $validated['status']);
        }

        // Order by created_at with index for better performance
        $query->orderBy('donations.created_at', 'desc');

        // Paginate results
        $donations = $query->paginate($perPage);

        // Get donation IDs for eager loading relationships
        $donationIds = $donations->pluck('id')->toArray();

        // Eager load relationships with only needed columns for better performance
        $donationsWithRelations = Donation::with([
            'donar' => function ($query) {
                $query->select([
                    'id',
                    'user_id',
                    'blood_group',
                    'available',
                    'last_donation_date',
                    'total_donations',
                    'status'
                ]);
            },
            'donar.user' => function ($query) {
                $query->select([
                    'id',
                    'name',
                    'email',
                    'phone_number'
                ]);
            },
            'donar.user.images' => function ($query) {
                $query->select([
                    'id',
                    'user_id',
                    'image_type',
                    'image_path',
                    'storage_disk'
                ])->where('image_type', 'donor_profile');
            },
            'bloodRequest' => function ($query) {
                // Return all fields from blood_requests table
            },
            'bloodRequest.user' => function ($query) {
                $query->select([
                    'id',
                    'name',
                    'email',
                    'phone_number',
                    'gender',
                    'date_of_birth',
                    'zila_id',
                    'upazila_id'
                ]);
            },
            'bloodRequest.user.zila' => function ($query) {
                $query->select(['id', 'name', 'bn_name']);
            },
            'bloodRequest.user.upazila' => function ($query) {
                $query->select(['id', 'name', 'bn_name']);
            }
        ])->whereIn('id', $donationIds)->get()->keyBy('id');

        // Transform donations to include related data
        $donations->getCollection()->transform(function ($donation) use ($donationsWithRelations) {
            $fullDonation = $donationsWithRelations->get($donation->id);

            if ($fullDonation) {
                // Add donor user info if available
                if ($fullDonation->donar && $fullDonation->donar->user) {
                    $donation->donar = $fullDonation->donar;
                    $donation->donar->user_info = [
                        'id' => $fullDonation->donar->user->id,
                        'name' => $fullDonation->donar->user->name,
                        'email' => $fullDonation->donar->user->email,
                        'phone_number' => $fullDonation->donar->user->phone_number,
                    ];
                }

                // Add blood request with creator details if available
                if ($fullDonation->bloodRequest) {
                    $donation->bloodRequest = $fullDonation->bloodRequest;

                    // Add creator (user) details
                    if ($fullDonation->bloodRequest->user) {
                        $donation->bloodRequest->creator = [
                            'id' => $fullDonation->bloodRequest->user->id,
                            'name' => $fullDonation->bloodRequest->user->name,
                            'email' => $fullDonation->bloodRequest->user->email,
                            'phone_number' => $fullDonation->bloodRequest->user->phone_number,
                            'gender' => $fullDonation->bloodRequest->user->gender,
                            'date_of_birth' => $fullDonation->bloodRequest->user->date_of_birth,
                            'zila' => $fullDonation->bloodRequest->user->zila ? [
                                'id' => $fullDonation->bloodRequest->user->zila->id,
                                'name' => $fullDonation->bloodRequest->user->zila->name,
                                'bn_name' => $fullDonation->bloodRequest->user->zila->bn_name,
                            ] : null,
                            'upazila' => $fullDonation->bloodRequest->user->upazila ? [
                                'id' => $fullDonation->bloodRequest->user->upazila->id,
                                'name' => $fullDonation->bloodRequest->user->upazila->name,
                                'bn_name' => $fullDonation->bloodRequest->user->upazila->bn_name,
                            ] : null,
                        ];
                    }
                }

                // Add donor image URL if available
                if ($fullDonation->donar && $fullDonation->donar->donar_profile_image) {
                    $donation->donar->image_url = asset('storage/' . $fullDonation->donar->donar_profile_image);
                }
            }

            // Add donation image URL if available
            if ($donation->image) {
                $donation->image_url = asset('storage/' . $donation->image);
            }

            return $donation;
        });

        return apiResponse(true, 200, 'Donations fetched successfully', $donations);
    }

    /**
     * Check if donor's blood type is compatible with the required blood type for transfusion.
     *
     * Blood type compatibility rules:
     * - O- can donate to: O-, O+, A-, A+, B-, B+, AB-, AB+ (universal donor)
     * - O+ can donate to: O+, A+, B+, AB+
     * - A- can donate to: A-, A+, AB-, AB+
     * - A+ can donate to: A+, AB+
     * - B- can donate to: B-, B+, AB-, AB+
     * - B+ can donate to: B+, AB+
     * - AB- can donate to: AB-, AB+
     * - AB+ can donate to: AB+ only
     *
     * @param string $donorBloodType The donor's blood type (e.g., 'A+', 'O-')
     * @param string $requiredBloodType The required blood type for the patient
     * @return bool True if compatible, false otherwise
     */
    private function isBloodTypeCompatible(string $donorBloodType, string $requiredBloodType): bool {
        // If exact match, always compatible
        if ($donorBloodType === $requiredBloodType) {
            return true;
        }

        // Define compatibility matrix
        $compatibilityMatrix = [
            'O-' => ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'], // Universal donor
            'O+' => ['O+', 'A+', 'B+', 'AB+'],
            'A-' => ['A-', 'A+', 'AB-', 'AB+'],
            'A+' => ['A+', 'AB+'],
            'B-' => ['B-', 'B+', 'AB-', 'AB+'],
            'B+' => ['B+', 'AB+'],
            'AB-' => ['AB-', 'AB+'],
            'AB+' => ['AB+'],
        ];

        // Check if donor blood type exists in compatibility matrix
        if (!isset($compatibilityMatrix[$donorBloodType])) {
            return false;
        }

        // Check if required blood type is in the list of compatible recipients
        return in_array($requiredBloodType, $compatibilityMatrix[$donorBloodType]);
    }

    /**
     * Like or react to a donation
     * Anyone can like/react to any donation
     */
    public function likeDonation(Request $request, $id) {
        $user = Auth::user();

        $validated = $request->validate([
            'reaction' => 'nullable|string|in:like,love,celebrate,support'
        ]);

        $donation = Donation::findOrFail($id);

        // Check if user already liked this donation
        $existingLike = DonationLike::where('donation_id', $id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingLike) {
            // If same reaction, unlike (remove)
            if ($existingLike->reaction === ($validated['reaction'] ?? 'like')) {
                $existingLike->delete();
                return apiResponse(true, 200, 'Reaction removed successfully', [
                    'liked' => false,
                    'reaction' => null,
                    'likes_count' => DonationLike::where('donation_id', $id)->count()
                ]);
            } else {
                // Update reaction
                $existingLike->reaction = $validated['reaction'] ?? 'like';
                $existingLike->save();
                return apiResponse(true, 200, 'Reaction updated successfully', [
                    'liked' => true,
                    'reaction' => $existingLike->reaction,
                    'likes_count' => DonationLike::where('donation_id', $id)->count()
                ]);
            }
        } else {
            // Create new like
            $like = DonationLike::create([
                'donation_id' => $id,
                'user_id' => $user->id,
                'reaction' => $validated['reaction'] ?? 'like'
            ]);

            return apiResponse(true, 201, 'Reaction added successfully', [
                'liked' => true,
                'reaction' => $like->reaction,
                'likes_count' => DonationLike::where('donation_id', $id)->count()
            ]);
        }
    }

    /**
     * Comment on a donation
     * Anyone can comment on any donation
     */
    public function commentDonation(Request $request, $id) {
        $user = Auth::user();

        $validated = $request->validate([
            'comment' => 'required|string|max:1000'
        ]);

        $donation = Donation::findOrFail($id);

        $comment = DonationComment::create([
            'donation_id' => $id,
            'user_id' => $user->id,
            'comment' => $validated['comment']
        ]);

        // Load user relationship
        $comment->load('user:id,name');

        return apiResponse(true, 201, 'Comment added successfully', [
            'id' => $comment->id,
            'user_id' => $comment->user_id,
            'user_name' => $comment->user->name,
            'comment' => $comment->comment,
            'created_at' => $comment->created_at,
            'comments_count' => DonationComment::where('donation_id', $id)->count()
        ]);
    }

    /**
     * Get all likes for a donation
     */
    public function getDonationLikes(Request $request, $id) {
        $perPage = $request->get('per_page', 20);
        if ($perPage > 100) {
            $perPage = 100;
        }

        $donation = Donation::findOrFail($id);

        $likes = DonationLike::with('user:id,name')
            ->where('donation_id', $id)
            ->latest()
            ->paginate($perPage);

        // Transform likes
        $likes->getCollection()->transform(function ($like) {
            return [
                'id' => $like->id,
                'user_id' => $like->user_id,
                'user_name' => $like->user->name ?? null,
                'reaction' => $like->reaction,
                'created_at' => $like->created_at
            ];
        });

        return apiResponse(true, 200, 'Likes fetched successfully', $likes);
    }

    /**
     * Get all comments for a donation
     */
    public function getDonationComments(Request $request, $id) {
        $perPage = $request->get('per_page', 20);
        if ($perPage > 100) {
            $perPage = 100;
        }

        $donation = Donation::findOrFail($id);

        $comments = DonationComment::with('user:id,name')
            ->where('donation_id', $id)
            ->latest()
            ->paginate($perPage);

        // Transform comments
        $comments->getCollection()->transform(function ($comment) {
            return [
                'id' => $comment->id,
                'user_id' => $comment->user_id,
                'user_name' => $comment->user->name ?? null,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at
            ];
        });

        return apiResponse(true, 200, 'Comments fetched successfully', $comments);
    }
    /**
     * Update donation status (Super admin only).
     */
    public function updateStatus(Request $request, $id) {
        $user = Auth::user();

        if (!$user->hasRole('super-admin')) {
            return redirect()->back()->with('error', 'Access denied. Only super-admins can change donation status.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,completed,cancelled'],
        ]);

        $donation = Donation::with(['donar', 'bloodRequest'])->findOrFail($id);
        $oldStatus = $donation->status;
        $donation->status = $validated['status'];
        $donation->save();

        // If status changed to 'completed', update blood request and donor stats
        if ($validated['status'] === 'completed' && $oldStatus !== 'completed') {
            $bloodRequest = $donation->bloodRequest;
            if ($bloodRequest) {
                $bloodRequest->status = 'fulfilled';
                $bloodRequest->save();
            }

            // Update donor profile stats
            $donar = $donation->donar;
            if ($donar) {
                $donar->total_donations = ($donar->total_donations ?? 0) + 1;

                // Update last donation date if this donation date is more recent
                if (
                    !$donar->last_donation_date ||
                    strtotime($donation->donation_date) > strtotime($donar->last_donation_date)
                ) {
                    $donar->last_donation_date = $donation->donation_date;
                }
                $donar->save();
            }
        }

        // If status changed from 'completed' to something else, decrement the count
        if ($oldStatus === 'completed' && $validated['status'] !== 'completed') {
            $donar = $donation->donar;
            if ($donar) {
                $donar->total_donations = max(0, ($donar->total_donations ?? 1) - 1);
                $donar->save();
            }
        }

        return redirect()->back()->with('success', 'Donation status updated successfully.');
    }

    /**
     * Update donation details via API (including image).
     * Admins can update any donation.
     * Donors can update their own donations.
     */
    public function updateDonation(Request $request, $id) {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('super-admin');

        $validated = $request->validate([
            'donation_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'hospital_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:pending,processing,completed,cancelled'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $donation = Donation::with(['donar', 'bloodRequest'])->findOrFail($id);

        // Check if user is admin or owns the donation
        $donorUser = $donation->donar->user;
        $isDonor = $user->hasRole('donor');
        $ownsDonation = $donorUser->id === $user->id;

        if (!$isAdmin && !($isDonor && $ownsDonation)) {
            return apiResponse(false, 403, 'You can only update your own donations.', []);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($donation->image && Storage::disk('public')->exists($donation->image)) {
                Storage::disk('public')->delete($donation->image);
            }

            // Store new image
            $imagePath = $request->file('image')->store('donations', 'public');
            $donation->image = $imagePath;
        }

        // Update other fields if provided
        if ($request->has('donation_date')) {
            $donation->donation_date = $validated['donation_date'];
        }

        if ($request->has('location')) {
            $donation->location = $validated['location'];
        }

        if ($request->has('hospital_name')) {
            $donation->hospital_name = $validated['hospital_name'];
        }

        if ($request->has('notes')) {
            $donation->notes = $validated['notes'];
        }

        // Handle status update if provided
        if ($request->has('status')) {
            $oldStatus = $donation->status;
            $donation->status = $validated['status'];

            // If status changed to 'completed', update blood request and donor stats
            if ($validated['status'] === 'completed' && $oldStatus !== 'completed') {
                $bloodRequest = $donation->bloodRequest;
                if ($bloodRequest) {
                    $bloodRequest->status = 'fulfilled';
                    $bloodRequest->save();
                }

                // Update donor profile stats
                $donar = $donation->donar;
                if ($donar) {
                    $donar->total_donations = ($donar->total_donations ?? 0) + 1;

                    // Update last donation date if this donation date is more recent
                    if (
                        !$donar->last_donation_date ||
                        ($donation->donation_date && strtotime($donation->donation_date) > strtotime($donar->last_donation_date))
                    ) {
                        $donar->last_donation_date = $donation->donation_date;
                    }
                    $donar->save();
                }
            }

            // If status changed from 'completed' to something else, decrement the count
            if ($oldStatus === 'completed' && $validated['status'] !== 'completed') {
                $donar = $donation->donar;
                if ($donar) {
                    $donar->total_donations = max(0, ($donar->total_donations ?? 1) - 1);
                    $donar->save();
                }
            }
        }

        $donation->save();

        return apiResponse(true, 200, 'Donation updated successfully', [
            'donation' => $donation->fresh(['donar.user', 'bloodRequest']),
            'image_url' => $donation->image ? asset('storage/' . $donation->image) : null,
        ]);
    }
}
