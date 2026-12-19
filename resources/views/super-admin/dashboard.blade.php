@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'System Overview')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Admins -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
        <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-red-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Total Admins</p>
                <h3 class="text-3xl font-display font-bold text-slate-800 mt-1">{{ $totalAdmins ?? 0 }}</h3>
                <p class="text-xs text-red-500 mt-1 font-medium bg-red-50 inline-block px-2 py-0.5 rounded-full">
                    <i class="fas fa-shield-alt mr-1"></i> System Administrators
                </p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-user-shield text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
        <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-brand-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Total Users</p>
                <h3 class="text-3xl font-display font-bold text-slate-800 mt-1">{{ $totalUsers ?? 0 }}</h3>
                <p class="text-xs text-brand-500 mt-1 font-medium bg-brand-50 inline-block px-2 py-0.5 rounded-full">
                    <i class="fas fa-users mr-1"></i> Registered Members
                </p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-brand-500 to-brand-600 rounded-2xl flex items-center justify-center shadow-lg shadow-brand-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-users text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Logins Today -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
        <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-emerald-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Logins Today</p>
                <h3 class="text-3xl font-display font-bold text-emerald-600 mt-1">{{ $totalLoginsToday ?? 0 }}</h3>
                <p class="text-xs text-emerald-600 mt-1 font-medium bg-emerald-50 inline-block px-2 py-0.5 rounded-full">
                    <i class="fas fa-sign-in-alt mr-1"></i> Active Sessions
                </p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-sign-in-alt text-white text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Quick Actions -->
    <div class="admin-card h-full flex flex-col">
        <div class="admin-card-header">
            <h3 class="admin-card-title flex items-center gap-2">
                <i class="fas fa-bolt text-amber-500"></i> Quick Actions
            </h3>
        </div>
        <div class="p-6 flex-1">
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('super-admin.users.create') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-red-50 to-white hover:from-red-100 hover:-translate-y-1 transition-all duration-300 group border border-red-100 hover:border-red-200">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-red-200 text-red-600 transition-all">
                        <i class="fas fa-user-plus text-lg"></i>
                    </div>
                    <span class="text-sm text-slate-700 font-bold group-hover:text-red-700">Add Admin</span>
                </a>
                <a href="{{ route('super-admin.users.index') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-slate-50 to-white hover:from-slate-100 hover:-translate-y-1 transition-all duration-300 group border border-slate-100 hover:border-slate-200">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm text-slate-600 transition-all">
                        <i class="fas fa-users-cog text-lg"></i>
                    </div>
                    <span class="text-sm text-slate-700 font-bold">Manage Users</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-brand-50 to-white hover:from-brand-100 hover:-translate-y-1 transition-all duration-300 group border border-brand-100 hover:border-brand-200">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm text-brand-600 transition-all">
                        <i class="fas fa-sliders-h text-lg"></i>
                    </div>
                    <span class="text-sm text-slate-700 font-bold">Settings</span>
                </a>
                <a href="{{ route('admin.security.index') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-amber-50 to-white hover:from-amber-100 hover:-translate-y-1 transition-all duration-300 group border border-amber-100 hover:border-amber-200">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm text-amber-600 transition-all">
                        <i class="fas fa-shield-alt text-lg"></i>
                    </div>
                    <span class="text-sm text-slate-700 font-bold">Security</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Login Activity Chart -->
    <div class="admin-card lg:col-span-2">
        <div class="admin-card-header">
            <h3 class="admin-card-title flex items-center gap-2">
                <i class="fas fa-chart-line text-brand-500"></i> Login Activity (Last 7 Days)
            </h3>
        </div>
        <div class="p-6" style="height: 280px;">
            <canvas id="loginActivityChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Logins & Top IPs -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
    <!-- Recent Logins -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title flex items-center gap-2">
                <i class="fas fa-history text-brand-500"></i> Recent Logins
            </h3>
        </div>
        <div class="overflow-x-auto">
            @if(isset($latestLogins) && count($latestLogins) > 0)
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">IP Address</th>
                        <th scope="col">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestLogins as $login)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-brand-100 rounded-lg flex items-center justify-center text-brand-700 text-xs font-bold">
                                    {{ substr($login->user->name ?? 'U', 0, 1) }}
                                </div>
                                <span class="font-medium text-slate-800">{{ $login->user->name ?? 'Unknown' }}</span>
                            </div>
                        </td>
                        <td><code class="text-xs bg-slate-100 px-2 py-1 rounded">{{ $login->ip_address }}</code></td>
                        <td class="text-xs text-slate-500">{{ $login->login_at ? \Carbon\Carbon::parse($login->login_at)->format('M d, H:i') : '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-sign-in-alt text-3xl text-slate-300"></i>
                </div>
                <h4 class="empty-state-title">No Recent Logins</h4>
                <p class="empty-state-desc">Login activity will appear here.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Top IPs -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title flex items-center gap-2">
                <i class="fas fa-map-marker-alt text-amber-500"></i> Top IP Addresses
            </h3>
        </div>
        <div class="overflow-x-auto">
            @if(isset($topIps) && count($topIps) > 0)
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">IP Address</th>
                        <th scope="col" class="text-right">Login Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topIps as $ip)
                    <tr>
                        <td><code class="text-sm bg-slate-100 px-2 py-1 rounded">{{ $ip->ip_address }}</code></td>
                        <td class="text-right">
                            <span class="badge badge-primary">
                                {{ $ip->count }} logins
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-globe text-3xl text-slate-300"></i>
                </div>
                <h4 class="empty-state-title">No Data Available</h4>
                <p class="empty-state-desc">IP statistics will appear here.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('loginActivityChart').getContext('2d');
    const loginData = @json($loginActivityData ?? []);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: loginData.map(item => item.date),
            datasets: [{
                label: 'Logins',
                data: loginData.map(item => item.count),
                borderColor: '#2369e6',
                backgroundColor: 'rgba(35, 105, 230, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2369e6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 41, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endsection
