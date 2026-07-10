<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * Verify token for chat service
     * This endpoint is called by the chat microservice to validate Sanctum tokens
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyToken(Request $request)
    {
        try {
            // Get authenticated user (Sanctum middleware handles token validation)
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'error' => 'Unauthorized'
                ], 401);
            }

            // Return user data in format expected by chat service
            return response()->json([
                'sub' => $user->id,
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email ?? null,
                'phone_number' => $user->phone_number ?? null,
            ]);
        } catch (\Exception $e) {
            Log::error('Chat token verification failed: ' . $e->getMessage());

            return response()->json([
                'error' => 'Token verification failed'
            ], 401);
        }
    }

    /**
     * Get user info for chat
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserInfo(Request $request)
    {
        try {
            $user = $request->user();

            return apiResponse(true, 200, 'User information retrieved', [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number,
                'avatar' => null, // Add if you have avatar field
            ]);
        } catch (\Exception $e) {
            return apiResponse(false, 500, 'Failed to retrieve user information', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get list of users for chat (excluding current user)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUsers(Request $request)
    {
        try {
            $currentUserId = $request->user()->id;
            $search = $request->input('search', '');

            $query = User::where('id', '!=', $currentUserId)
                ->select('id', 'name', 'email', 'phone_number');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%");
                });
            }

            $users = $query->limit(50)->get();

            return apiResponse(true, 200, 'Users retrieved successfully', $users);
        } catch (\Exception $e) {
            return apiResponse(false, 500, 'Failed to retrieve users', [
                'error' => $e->getMessage()
            ]);
        }
    }
}

