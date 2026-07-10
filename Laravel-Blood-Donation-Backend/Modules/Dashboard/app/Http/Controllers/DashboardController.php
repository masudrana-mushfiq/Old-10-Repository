<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Genarel\Models\BloodRequest;
use Modules\Reminder\Models\Reminder;
use Modules\Reminder\Models\ReminderCategory;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch real statistics - handle missing tables gracefully
        try {
            $stats = [
                'total_users' => User::count(),
                'super_admins' => User::role('super-admin')->count(),
                'admins' => User::role('admin')->count(),
                'donors' => User::role('donor')->count(),
                'normal_users' => User::role('normal-user')->count(),
                'total_blood_requests' => BloodRequest::count(),
                'pending_requests' => BloodRequest::where('status', 'pending')->count(),
                'approved_requests' => BloodRequest::where('status', 'approved')->count(),
                'fulfilled_requests' => BloodRequest::where('status', 'fulfilled')->count(),
                'total_reminders' => $this->safeCount(Reminder::class),
                'urgent_requests' => BloodRequest::where('urgency', 'urgent')->count(),
            ];
        } catch (\Exception $e) {
            // If any table doesn't exist, set defaults
            $stats = [
                'total_users' => User::count(),
                'super_admins' => User::role('super-admin')->count(),
                'admins' => User::role('admin')->count(),
                'donors' => User::role('donor')->count(),
                'normal_users' => User::role('normal-user')->count(),
                'total_blood_requests' => 0,
                'pending_requests' => 0,
                'approved_requests' => 0,
                'fulfilled_requests' => 0,
                'total_reminders' => 0,
                'urgent_requests' => 0,
            ];
        }

        // Recent blood requests - handle gracefully if table doesn't exist
        try {
            $recentRequests = BloodRequest::with(['user', 'zila', 'upazila'])
                ->latest()
                ->take(10)
                ->get();
        } catch (\Exception $e) {
            $recentRequests = collect();
        }

        // Recent users
        try {
            $recentUsers = User::with(['zila', 'upazila'])
                ->latest()
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            $recentUsers = collect();
        }

        // Requests by status - handle gracefully
        try {
            $requestsByStatus = BloodRequest::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status');
        } catch (\Exception $e) {
            $requestsByStatus = collect();
        }

        // Blood requests by month (last 6 months) - handle gracefully
        try {
            $requestsByMonth = BloodRequest::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as total')
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        } catch (\Exception $e) {
            $requestsByMonth = collect();
        }

        // Get locations data
        try {
            $zilas = Zila::withCount('upazilas')->latest()->get();
            $upazilas = Upazila::with('zila')->latest()->take(20)->get();
            $totalZilas = Zila::count();
            $totalUpazilas = Upazila::count();
        } catch (\Exception $e) {
            $zilas = collect();
            $upazilas = collect();
            $totalZilas = 0;
            $totalUpazilas = 0;
        }

        return view('dashboard::index', compact('user', 'stats', 'recentRequests', 'recentUsers', 'zilas', 'upazilas', 'totalZilas', 'totalUpazilas'));
    }

    /**
     * Safely count records from a model that might not have its table yet
     */
    private function safeCount($model)
    {
        try {
            return $model::count();
        } catch (\Exception $e) {
            return 0;
        }
    }
}

