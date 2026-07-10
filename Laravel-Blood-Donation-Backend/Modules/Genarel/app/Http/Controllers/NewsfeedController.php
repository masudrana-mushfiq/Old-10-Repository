<?php

namespace Modules\Genarel\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Donar\Models\Donation;

class NewsfeedController extends Controller {
    /**
     * Get newsfeed - all completed donations based on user's zila
     */
    public function index(Request $request) {
        $user = Auth::user();

        // Get pagination parameters
        $perPage = $request->get('per_page', 15);
        if ($perPage > 100) {
            $perPage = 100;
        }

        // Build query for completed donations
        $query = Donation::with([
            'donar' => function ($q) {
                $q->select([
                    'id',
                    'user_id',
                    'blood_group',
                    'available',
                    'last_donation_date',
                    'total_donations',
                    'status'
                ]);
            },
            'donar.user' => function ($q) {
                $q->select([
                    'id',
                    'name',
                    'email',
                    'phone_number'
                ]);
            },
            'donar.user.images' => function ($q) {
                $q->select([
                    'id',
                    'user_id',
                    'image_type',
                    'image_path',
                    'storage_disk'
                ])->where('image_type', 'donor_profile');
            },
            'bloodRequest' => function ($q) {
                $q->select([
                    'id',
                    'patient_name',
                    'blood_group_needed',
                    'hospital_name',
                    'status'
                ]);
            },
            'likes' => function ($q) {
                $q->select([
                    'id',
                    'donation_id',
                    'user_id',
                    'reaction',
                    'created_at'
                ]);
            },
            'likes.user' => function ($q) {
                $q->select([
                    'id',
                    'name'
                ]);
            },
            'comments' => function ($q) {
                $q->select([
                    'id',
                    'donation_id',
                    'user_id',
                    'comment',
                    'created_at'
                ])->latest()->limit(10); // Limit to latest 10 comments per donation
            },
            'comments.user' => function ($q) {
                $q->select([
                    'id',
                    'name'
                ]);
            }
        ])
            ->where('status', 'completed')
            ->whereHas('donar.user', function ($q) use ($user) {
                // Filter by user's zila
                if ($user->zila_id) {
                    $q->where('zila_id', $user->zila_id);
                }
            })
            ->orderBy('created_at', 'desc');

        $donations = $query->paginate($perPage);

        // Transform donations to include like/comment counts and user's interaction
        $donations->getCollection()->transform(function ($donation) use ($user) {
            // Add donation image URL if available
            if ($donation->image) {
                $donation->image_url = asset('storage/' . $donation->image);
            }

            // Add donor image URL if available
            if ($donation->donar && $donation->donar->donar_profile_image) {
                $donation->donar->image_url = asset('storage/' . $donation->donar->donar_profile_image);
            }

            // Add like count and check if current user liked
            $donation->likes_count = $donation->likes->count();
            $donation->user_liked = $donation->likes->where('user_id', $user->id)->isNotEmpty();
            $donation->user_reaction = $donation->likes->where('user_id', $user->id)->first()->reaction ?? null;

            // Add comment count
            $donation->comments_count = $donation->comments->count();

            // Format likes for response (limit to show first 5 users who liked)
            $donation->recent_likes = $donation->likes->take(5)->map(function ($like) {
                return [
                    'id' => $like->id,
                    'user_id' => $like->user_id,
                    'user_name' => $like->user->name ?? null,
                    'reaction' => $like->reaction,
                    'created_at' => $like->created_at
                ];
            });

            // Format comments for response
            $donation->recent_comments = $donation->comments->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'user_id' => $comment->user_id,
                    'user_name' => $comment->user->name ?? null,
                    'comment' => $comment->comment,
                    'created_at' => $comment->created_at
                ];
            });

            return $donation;
        });

        return apiResponse(true, 200, 'Newsfeed fetched successfully', $donations);
    }
}
