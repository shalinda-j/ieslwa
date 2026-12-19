<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\LoginActivity;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAdmins = User::role('Admin')->count();
        $totalUsers = User::count();
        $totalRoles = Role::count();
        $totalPermissions = Permission::count();

        $totalLoginsToday = LoginActivity::whereDate('login_at', today())->count();

        $latestLogins = LoginActivity::with('user')
            ->orderByDesc('login_at')
            ->limit(8)
            ->get();

        $topIps = LoginActivity::select('ip_address', DB::raw('COUNT(*) as count'))
            ->whereNotNull('ip_address')
            ->where('login_at', '>=', now()->subDays(30))
            ->groupBy('ip_address')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        $loginActivityData = $this->buildLoginActivityChart();

        return view('super-admin.dashboard', compact(
            'totalAdmins',
            'totalUsers',
            'totalRoles',
            'totalPermissions',
            'totalLoginsToday',
            'latestLogins',
            'topIps',
            'loginActivityData'
        ));
    }

    private function buildLoginActivityChart(): array
    {
        $days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $days->push([
                'date' => $date->format('M d'),
                'count' => LoginActivity::whereDate('login_at', $date)->count(),
            ]);
        }

        return $days->all();
    }
}
