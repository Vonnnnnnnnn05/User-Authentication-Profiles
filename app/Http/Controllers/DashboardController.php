<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the user dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $recentActivity = UserActivityLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'recentActivity' => $recentActivity,
        ]);
    }

    /**
     * Show the admin dashboard.
     */
    public function admin(Request $request): View
    {
        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $recentUsers = User::orderBy('created_at', 'desc')->take(10)->get();
        $recentActivity = UserActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'adminUsers' => $adminUsers,
            'regularUsers' => $regularUsers,
            'verifiedUsers' => $verifiedUsers,
            'recentUsers' => $recentUsers,
            'recentActivity' => $recentActivity,
        ]);
    }
}
