<?php



namespace Modules\Genarel\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller {
    /**
     * Get FCM token for a user by ID.
     *
     * @param int $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFcmToken($userId) {
        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'fcm_token' => $user->devices
        ]);
    }

    /**
     * Delete a user by ID (Public API - No authentication required).
     */
    public function destroy(Request $request, $id) {
        $user = User::with(['donar', 'admin'])->findOrFail($id);

        // Delete donor profile image if exists
        if ($user->donar && $user->donar->donar_profile_image) {
            Storage::disk('public')->delete($user->donar->donar_profile_image);
        }

        // Delete admin profile image if exists
        if ($user->admin && $user->admin->admin_profile_image) {
            Storage::disk('public')->delete($user->admin->admin_profile_image);
        }

        // Delete related records (cascade will handle most, but we'll clean up explicitly)
        if ($user->donar) {
            $user->donar->delete();
        }

        if ($user->admin) {
            $user->admin->delete();
        }

        // Delete the user
        $user->delete();

        return apiResponse(true, 200, 'User deleted successfully');
    }
}
