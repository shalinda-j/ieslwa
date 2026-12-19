@extends('admin.layouts.app')

@section('title', 'Security')
@section('page-title', 'Security Center')

@push('styles')
<style>
    .security-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .security-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        background: linear-gradient(180deg, #ffffff 0%, #fafbfc 100%);
    }

    .audit-table {
        width: 100%;
    }

    .audit-table th {
        background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        color: #94a3b8;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
    }

    .audit-table td {
        padding: 1rem 1.5rem;
        background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        color: #e2e8f0;
        border-bottom: 1px solid rgba(51, 65, 85, 0.5);
    }

    .audit-table tr:last-child td {
        border-bottom: none;
    }

    .status-check {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-icon.success {
        color: #22c55e;
    }

    .status-icon.warning {
        color: #f59e0b;
    }

    .status-icon.error {
        color: #ef4444;
    }

    .risk-badge {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .risk-badge.high {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .risk-badge.medium {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
    }

    .risk-badge.low {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }
</style>
@endpush

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="security-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">System Status</p>
                <h3 class="text-xl font-bold text-green-600 mt-1">Healthy</h3>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-shield-alt text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="security-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">Failed Logins (30d)</p>
                <h3 class="text-xl font-bold text-slate-800 mt-1">{{ $stats['failed_logins'] ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-amber-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="security-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">Blocked IPs</p>
                <h3 class="text-xl font-bold text-slate-800 mt-1">{{ $stats['blocked_ips'] ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-ban text-red-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="security-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">Whitelisted IPs</p>
                <h3 class="text-xl font-bold text-slate-800 mt-1">{{ $stats['whitelisted_ips'] ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Security Audit -->
<div class="security-card mb-8">
    <div class="security-card-header">
        <h3 class="text-sm font-semibold text-slate-700">
            Security Audit
        </h3>
    </div>
    <div class="overflow-hidden rounded-b-2xl">
        <table class="audit-table">
            <thead>
                <tr>
                    <th scope="col">Area</th>
                    <th scope="col">Current Status</th>
                    <th scope="col">Risk Level</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $audit = $stats['security_audit'] ?? [];
                @endphp

                <!-- Security Headers -->
                <tr>
                    <td>Security Headers</td>
                    <td>
                        <span class="status-check">
                            @if(($audit['security_headers']['status'] ?? '') === 'implemented')
                                <i class="fas fa-check-square status-icon success"></i>
                                <span>{{ $audit['security_headers']['message'] ?? 'Implemented' }}</span>
                            @else
                                <i class="fas fa-times status-icon error"></i>
                                <span>{{ $audit['security_headers']['message'] ?? 'None implemented' }}</span>
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="risk-badge {{ $audit['security_headers']['risk'] ?? 'high' }}">
                            {{ strtoupper($audit['security_headers']['risk'] ?? 'HIGH') }}
                        </span>
                    </td>
                </tr>

                <!-- HTTPS Enforcement -->
                <tr>
                    <td>HTTPS Enforcement</td>
                    <td>
                        <span class="status-check">
                            @if(($audit['https_enforcement']['status'] ?? '') === 'enforced')
                                <i class="fas fa-check-square status-icon success"></i>
                                <span>{{ $audit['https_enforcement']['message'] ?? 'Enforced in production' }}</span>
                            @else
                                <i class="fas fa-times status-icon error"></i>
                                <span>{{ $audit['https_enforcement']['message'] ?? 'Not enforced in code' }}</span>
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="risk-badge {{ $audit['https_enforcement']['risk'] ?? 'medium' }}">
                            {{ strtoupper($audit['https_enforcement']['risk'] ?? 'MEDIUM') }}
                        </span>
                    </td>
                </tr>

                <!-- CSRF Protection -->
                <tr>
                    <td>CSRF Protection</td>
                    <td>
                        <span class="status-check">
                            <i class="fas fa-check-square status-icon success"></i>
                            <span>{{ $audit['csrf_protection']['message'] ?? 'Present' }}</span>
                        </span>
                    </td>
                    <td>
                        <span class="risk-badge low">LOW</span>
                    </td>
                </tr>

                <!-- IP Restriction Middleware -->
                <tr>
                    <td>IP Restriction Middleware</td>
                    <td>
                        <span class="status-check">
                            @if(($audit['ip_restriction']['status'] ?? '') === 'configured')
                                <i class="fas fa-check-square status-icon success"></i>
                                <span>{{ $audit['ip_restriction']['message'] ?? 'Configured with logic' }}</span>
                            @elseif(($audit['ip_restriction']['status'] ?? '') === 'empty_logic')
                                <i class="fas fa-exclamation-triangle status-icon warning"></i>
                                <span>{{ $audit['ip_restriction']['message'] ?? 'Exists but empty logic' }}</span>
                            @else
                                <i class="fas fa-times status-icon error"></i>
                                <span>{{ $audit['ip_restriction']['message'] ?? 'Not found' }}</span>
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="risk-badge {{ $audit['ip_restriction']['risk'] ?? 'low' }}">
                            {{ strtoupper($audit['ip_restriction']['risk'] ?? 'LOW') }}
                        </span>
                    </td>
                </tr>

                <!-- Rate Limiting -->
                <tr>
                    <td>Rate Limiting</td>
                    <td>
                        <span class="status-check">
                            @if(($audit['rate_limiting']['status'] ?? '') === 'configured')
                                <i class="fas fa-check-square status-icon success"></i>
                                <span>{{ $audit['rate_limiting']['message'] ?? 'Configured' }}</span>
                            @else
                                <i class="fas fa-times status-icon error"></i>
                                <span>{{ $audit['rate_limiting']['message'] ?? 'Not configured' }}</span>
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="risk-badge {{ $audit['rate_limiting']['risk'] ?? 'medium' }}">
                            {{ strtoupper($audit['rate_limiting']['risk'] ?? 'MEDIUM') }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- reCAPTCHA Configuration -->
<div class="security-card mb-8">
    <div class="security-card-header">
        <h3 class="text-sm font-semibold text-slate-700">
            reCAPTCHA V2 Configuration
        </h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.security.recaptcha.update') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Site Key</label>
                    <input type="text" name="site_key" value="{{ \App\Models\Setting::get('recaptcha_site_key') }}"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition" placeholder="Enter Site Key">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Secret Key</label>
                    <input type="password" name="secret_key" value="" autocomplete="new-password"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        placeholder="{{ filled(\App\Models\Setting::get('recaptcha_secret_key')) ? 'Secret key saved — leave blank to keep it' : 'Enter Secret Key' }}">
                    <p class="text-xs text-slate-400 mt-1">Stored encrypted. Leave blank to keep the current key.</p>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-3">Enable on Forms</label>
                <div class="flex flex-wrap gap-4">
                    @php
                        $enabledForms = json_decode(\App\Models\Setting::get('recaptcha_enabled_forms', '[]'), true);
                    @endphp

                    <label class="flex items-center space-x-2 cursor-pointer bg-slate-50 px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-100 transition">
                        <input type="checkbox" name="enabled_forms[]" value="membership_application"
                            {{ in_array('membership_application', $enabledForms) ? 'checked' : '' }}
                            class="rounded text-blue-600 focus:ring-blue-500 w-4 h-4">
                        <span class="text-sm font-medium text-slate-700">Membership Application</span>
                    </label>

                    <label class="flex items-center space-x-2 cursor-pointer bg-slate-50 px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-100 transition">
                        <input type="checkbox" name="enabled_forms[]" value="login"
                            {{ in_array('login', $enabledForms) ? 'checked' : '' }}
                            class="rounded text-blue-600 focus:ring-blue-500 w-4 h-4">
                        <span class="text-sm font-medium text-slate-700">Login Page</span>
                    </label>

                    <label class="flex items-center space-x-2 cursor-pointer bg-slate-50 px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-100 transition">
                        <input type="checkbox" name="enabled_forms[]" value="contact"
                            {{ in_array('contact', $enabledForms) ? 'checked' : '' }}
                            class="rounded text-blue-600 focus:ring-blue-500 w-4 h-4">
                        <span class="text-sm font-medium text-slate-700">Contact Form</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition shadow-sm">
                    Save Configuration
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- IP Restrictions -->
    <div class="security-card">
        <div class="security-card-header flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-700">
                IP Restrictions
            </h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.security.ip-restrictions.store') }}" method="POST" class="mb-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <div class="md:col-span-4">
                        <input type="text" name="ip_address" placeholder="Enter IP address" required
                               class="w-full border-2 border-slate-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                    <div class="md:col-span-3">
                        <select name="type" class="w-full border-2 border-slate-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                            <option value="blacklist">Block</option>
                            <option value="whitelist">Allow</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <input type="text" name="reason" placeholder="Reason (optional)"
                               class="w-full border-2 border-slate-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium transition cursor-pointer flex justify-center items-center">
                            <i class="fas fa-plus mr-2"></i>Add
                        </button>
                    </div>
                </div>
            </form>

            <div class="divide-y divide-slate-100">
                @forelse($ipRestrictions ?? [] as $ip)
                <div class="py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $ip->type === 'blacklist' ? 'bg-red-100' : 'bg-green-100' }}">
                            <i class="fas {{ $ip->type === 'blacklist' ? 'fa-ban text-red-600' : 'fa-check text-green-600' }}"></i>
                        </div>
                        <div>
                            <p class="font-mono font-medium text-slate-800">{{ $ip->ip_address }}</p>
                            @if($ip->reason)
                            <p class="text-sm text-slate-500">{{ $ip->reason }}</p>
                            @endif
                        </div>
                    </div>
                    <form action="{{ route('admin.security.ip-restrictions.destroy', $ip->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-1 rounded-lg transition">
                            <i class="fas fa-trash-alt mr-1"></i>Remove
                        </button>
                    </form>
                </div>
                @empty
                <div class="py-8 text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-slate-400 text-2xl"></i>
                    </div>
                    <p class="text-slate-400">No IP restrictions configured</p>
                    <p class="text-sm text-slate-300 mt-1">Add IPs to block or whitelist above</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="security-card">
        <div class="security-card-header">
            <h3 class="text-sm font-semibold text-slate-700">
                Recent Security Events
            </h3>
        </div>
        <div class="divide-y divide-slate-100 max-h-[500px] overflow-y-auto">
            @forelse($recentEvents ?? [] as $event)
            <div class="p-4 hover:bg-slate-50 transition">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0
                        @if($event->event_type === 'failed_login') bg-red-100
                        @elseif($event->event_type === 'ip_blocked') bg-amber-100
                        @elseif($event->event_type === 'login') bg-green-100
                        @else bg-blue-100
                        @endif">
                        <i class="fas
                            @if($event->event_type === 'failed_login') fa-times-circle text-red-600
                            @elseif($event->event_type === 'ip_blocked') fa-ban text-amber-600
                            @elseif($event->event_type === 'login') fa-sign-in-alt text-green-600
                            @else fa-info-circle text-blue-600
                            @endif"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800">
                            {{ str_replace('_', ' ', ucfirst($event->event_type)) }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $event->user?->name ?? 'Anonymous' }} • {{ $event->ip_address }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">{{ $event->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-8 text-center">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-history text-slate-400 text-2xl"></i>
                </div>
                <p class="text-slate-400">No recent security events</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection