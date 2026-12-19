<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function index()
    {
        $totalUsers = \App\Models\User::count();
        $totalAdmins = \App\Models\User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin', 'Admin']);
        })->count();
        $totalLoginsToday = \App\Models\LoginActivity::whereDate('login_at', today())->count();

        // Login Activity Chart Data (last 7 days)
        $loginActivityData = \App\Models\LoginActivity::selectRaw('DATE(login_at) as date, COUNT(*) as count')
            ->whereDate('login_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top IPs
        $topIps = \App\Models\LoginActivity::select('ip_address')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('ip_address')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Latest Logins
        $latestLogins = \App\Models\LoginActivity::with('user')
            ->latest('login_at')
            ->limit(10)
            ->get();

        return view('super-admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalLoginsToday',
            'loginActivityData',
            'topIps',
            'latestLogins'
        ));
    }
}
