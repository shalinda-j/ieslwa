@extends('super-admin.layouts.app')

@section('title', 'SMTP Settings')
@section('page-title', 'SMTP / Email Settings')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-display font-bold text-slate-800">SMTP / Email Settings</h2>
        <p class="text-slate-500 text-sm mt-1">Configure outgoing mail server settings for system emails.</p>
    </div>
</div>

{{-- Tabs --}}
<div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200">
    <a href="{{ route('super-admin.settings.index') }}"
       class="px-4 py-2.5 text-sm font-semibold text-red-600 border-b-2 border-red-500 -mb-px">
        <i class="fas fa-envelope mr-1.5"></i> Email / SMTP
    </a>
    <a href="{{ route('super-admin.seo.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700 border-b-2 border-transparent -mb-px">
        <i class="fas fa-magnifying-glass-chart mr-1.5"></i> SEO &amp; Discoverability
    </a>
    @php $maintOn = ($siteSettings['maintenance_mode_enabled'] ?? '0') === '1'; @endphp
    <a href="{{ route('super-admin.site-status.index') }}"
       class="px-4 py-2.5 text-sm font-medium {{ $maintOn ? 'text-red-600' : 'text-slate-500' }} hover:text-slate-700 border-b-2 border-transparent -mb-px">
        <i class="fas fa-tools mr-1.5"></i> Site Status
        @if($maintOn)
            <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 align-middle">ON</span>
        @endif
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ═══════════════════════════════════════════════
         LEFT — Settings Form (2/3 width)
    ═══════════════════════════════════════════════ --}}
    <div class="lg:col-span-2 space-y-6">
        <form method="POST" action="{{ route('super-admin.settings.update') }}">
            @csrf
            @method('PUT')

            {{-- Validation Errors --}}
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Server-mail recommendation --}}
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 text-sm text-emerald-800">
                <i class="fas fa-circle-check mr-1"></i>
                <strong>Recommended:</strong> keep the driver on <strong>Server Mail (Sendmail)</strong>. This server sends email through its own built-in mail system — no SMTP host, username or password is required, and it is already working. Only switch to <strong>SMTP</strong> if you have a real external mailbox (Google Workspace or cPanel) and its password.
            </div>

            {{-- Card 1: Mail Driver --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-envelope text-red-600 text-sm"></i>
                    </div>
                    <h3 class="font-display font-bold text-slate-800">Mail Configuration</h3>
                </div>

                <div>
                    <label for="mail_mailer" class="block text-sm font-medium text-slate-700 mb-1.5">Mail Driver</label>
                    <select id="mail_mailer" name="mail_mailer"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                        <option value="sendmail" {{ ($settings['mail_mailer'] ?? 'sendmail') === 'sendmail' ? 'selected' : '' }}>Server Mail (Sendmail) — Recommended</option>
                        <option value="smtp"     {{ ($settings['mail_mailer'] ?? '') === 'smtp'     ? 'selected' : '' }}>SMTP Server (external mailbox)</option>
                        <option value="log"      {{ ($settings['mail_mailer'] ?? '') === 'log'          ? 'selected' : '' }}>Log (Development only)</option>
                        <option value="mailgun"  {{ ($settings['mail_mailer'] ?? '') === 'mailgun'      ? 'selected' : '' }}>Mailgun</option>
                    </select>
                    <p class="mt-1.5 text-xs text-slate-400">This server sends mail through its own built-in system (<strong>Sendmail</strong>) — no username or password needed. Choose <strong>SMTP</strong> only if you have a real external mailbox (e.g. Google Workspace or a cPanel mailbox) and its login.</p>
                </div>
            </div>

            {{-- Card 2: SMTP Server Details --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-server text-red-600 text-sm"></i>
                    </div>
                    <h3 class="font-display font-bold text-slate-800">SMTP Server Details</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="mail_host" class="block text-sm font-medium text-slate-700 mb-1.5">SMTP Host</label>
                        <input type="text" id="mail_host" name="mail_host"
                               value="{{ old('mail_host', $settings['mail_host'] ?? '') }}"
                               placeholder="smtp.gmail.com"
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                    </div>

                    <div>
                        <label for="mail_port" class="block text-sm font-medium text-slate-700 mb-1.5">SMTP Port</label>
                        <input type="number" id="mail_port" name="mail_port"
                               value="{{ old('mail_port', $settings['mail_port'] ?? '587') }}"
                               placeholder="587" min="1" max="65535"
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                    </div>

                    <div>
                        <label for="mail_encryption" class="block text-sm font-medium text-slate-700 mb-1.5">Encryption</label>
                        <select id="mail_encryption" name="mail_encryption"
                                class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                            <option value="tls" {{ ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS — Recommended</option>
                            <option value="ssl" {{ ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value=""    {{ ($settings['mail_encryption'] ?? 'tls') === ''  ? 'selected' : '' }}>None</option>
                        </select>
                    </div>

                    <div>
                        <label for="mail_username" class="block text-sm font-medium text-slate-700 mb-1.5">Username</label>
                        <input type="text" id="mail_username" name="mail_username"
                               value="{{ old('mail_username', $settings['mail_username'] ?? '') }}"
                               autocomplete="off"
                               placeholder="your@email.com"
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                    </div>

                    <div class="md:col-span-2" x-data="{ showPass: false }">
                        <label for="mail_password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'"
                                   id="mail_password" name="mail_password"
                                   autocomplete="new-password"
                                   placeholder="••••••••"
                                   class="w-full px-3 py-2.5 pr-11 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                            <button type="button"
                                    @click="showPass = !showPass"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors"
                                    :aria-label="showPass ? 'Hide password' : 'Show password'">
                                <i class="fas text-sm" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-amber-600">
                            <i class="fas fa-info-circle mr-1"></i>Leave blank to keep the existing password.
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            <i class="fas fa-shield-halved mr-1 text-red-500"></i>
                            <strong>Gmail / Google Workspace:</strong> a normal password will be rejected. Enable 2-Step Verification, then paste a
                            <a href="https://myaccount.google.com/apppasswords" target="_blank" rel="noopener" class="text-red-600 underline hover:text-red-700">16-character App Password</a>
                            (no spaces).
                        </p>
                    </div>
                </div>
            </div>

            {{-- Card 3: Sender Identity --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-id-card text-red-600 text-sm"></i>
                    </div>
                    <h3 class="font-display font-bold text-slate-800">Sender Identity</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="mail_from_address" class="block text-sm font-medium text-slate-700 mb-1.5">From Email Address</label>
                        <input type="email" id="mail_from_address" name="mail_from_address"
                               value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}"
                               placeholder="noreply@ieslwa.org.au"
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                    </div>

                    <div>
                        <label for="mail_from_name" class="block text-sm font-medium text-slate-700 mb-1.5">From Name</label>
                        <input type="text" id="mail_from_name" name="mail_from_name"
                               value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}"
                               placeholder="IESL WA"
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                    </div>
                </div>
            </div>

            {{-- Save Button --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-red-600/20 hover:shadow-red-600/30 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    <i class="fas fa-save mr-2"></i>
                    Save SMTP Settings
                </button>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════
         RIGHT — Status + Test + Presets (1/3 width)
    ═══════════════════════════════════════════════ --}}
    <div class="space-y-6">

        {{-- Connection Status Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-satellite-dish text-slate-500 text-sm"></i>
                </div>
                <h3 class="font-display font-bold text-slate-800">Connection Status</h3>
            </div>

            @php
                $driver = $settings['mail_mailer'] ?? 'log';
                $host   = $settings['mail_host'] ?? null;
                $user   = $settings['mail_username'] ?? null;
            @endphp

            @if($driver === 'log')
                <div class="flex items-start gap-2 p-3 bg-amber-50 border border-amber-200 rounded-lg mb-4">
                    <i class="fas fa-exclamation-triangle text-amber-500 mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-amber-700 font-medium">Development Mode — emails are logged, not sent.</p>
                </div>
            @elseif($driver === 'sendmail')
                <div class="flex items-start gap-2 p-3 bg-emerald-50 border border-emerald-200 rounded-lg mb-4">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-emerald-700 font-medium">Active — Server Mail (Sendmail). No SMTP login required.</p>
                </div>
            @elseif($host && $user)
                <div class="flex items-start gap-2 p-3 bg-emerald-50 border border-emerald-200 rounded-lg mb-4">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-emerald-700 font-medium">Configured — {{ $host }}</p>
                </div>
            @else
                <div class="flex items-start gap-2 p-3 bg-red-50 border border-red-200 rounded-lg mb-4">
                    <i class="fas fa-times-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-red-700 font-medium">Not configured — please fill in the settings.</p>
                </div>
            @endif

            <table class="w-full text-xs">
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['Driver',       $settings['mail_mailer'] ?? 'Not set'],
                        ['Host',         $settings['mail_host'] ?? 'Not set'],
                        ['Port',         $settings['mail_port'] ?? 'Not set'],
                        ['Encryption',   ($settings['mail_encryption'] ?? '') ?: 'None'],
                        ['From Address', $settings['mail_from_address'] ?? 'Not set'],
                        ['Password',     isset($settings['mail_password']) && $settings['mail_password'] ? '••••••••' : 'Not set'],
                    ] as [$label, $val])
                    <tr>
                        <td class="py-2 pr-3 text-slate-500 font-medium w-24">{{ $label }}</td>
                        <td class="py-2 text-slate-700 font-mono truncate">{{ $val }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Test Email Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-paper-plane text-red-600 text-sm"></i>
                </div>
                <h3 class="font-display font-bold text-slate-800">Send Test Email</h3>
            </div>

            <p class="text-xs text-slate-500 mb-4">Send a test email to verify your SMTP configuration is working correctly. Save your settings first — the test uses the saved configuration.</p>

            <input type="email" id="testEmailAddr"
                   placeholder="recipient@example.com"
                   class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition mb-3">

            <button type="button" onclick="sendTestEmail(event)"
                    class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                <i class="fas fa-paper-plane mr-2"></i>Send Test Email
            </button>

            <div id="testResult" class="hidden mt-3 p-3 rounded-lg text-sm"></div>
        </div>

        {{-- Quick Presets Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bolt text-slate-500 text-sm"></i>
                </div>
                <h3 class="font-display font-bold text-slate-800">Quick Presets</h3>
            </div>

            <p class="text-xs text-slate-500 mb-4">Click a provider to auto-fill the SMTP fields.</p>

            <div class="flex flex-wrap gap-2">
                @foreach([
                    ['gmail',    'Gmail'],
                    ['outlook',  'Outlook'],
                    ['yahoo',    'Yahoo'],
                    ['mailgun',  'Mailgun'],
                    ['sendgrid', 'SendGrid'],
                ] as [$key, $label])
                <button type="button" onclick="applyPreset('{{ $key }}')"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-200 hover:border-red-300 hover:bg-red-50 hover:text-red-700 transition-all text-slate-600">
                    {{ $label }}
                </button>
                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
function sendTestEmail(event) {
    const email = document.getElementById('testEmailAddr').value.trim();
    const resultDiv = document.getElementById('testResult');
    const btn = event.currentTarget;
    const originalBtnHtml = btn.innerHTML;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function showResult(ok, message) {
        resultDiv.className = 'mt-3 p-3 rounded-lg text-sm ' +
            (ok
                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                : 'bg-red-50 text-red-700 border border-red-200');
        resultDiv.textContent = '';
        const icon = document.createElement('i');
        icon.className = (ok ? 'fas fa-check-circle' : 'fas fa-times-circle') + ' mr-2';
        icon.setAttribute('aria-hidden', 'true');
        resultDiv.append(icon, document.createTextNode(message));
        resultDiv.classList.remove('hidden');
    }

    if (!email) {
        showResult(false, 'Please enter a recipient email address.');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';

    fetch('{{ route("super-admin.settings.test-email") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ test_email: email })
    })
    .then(async (response) => {
        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
            if (response.status === 419) {
                throw new Error('Your session has expired. Please refresh the page and try again.');
            }
            throw new Error('Server returned an unexpected response (' + response.status + '). Please refresh and try again.');
        }

        const data = await response.json();
        if (!response.ok && !data.success) {
            const firstError = data.errors && Object.values(data.errors)[0];
            data.message = (Array.isArray(firstError) ? firstError[0] : firstError) || data.message || 'Request failed.';
        }
        return data;
    })
    .then(data => {
        showResult(!!data.success, data.message || (data.success ? 'Test email sent successfully!' : 'Could not send test email.'));
    })
    .catch(err => {
        showResult(false, err.message || 'Could not send test email.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalBtnHtml;
    });
}

const presets = {
    gmail:    { host: 'smtp.gmail.com',           port: '587', enc: 'tls',  driver: 'smtp'    },
    outlook:  { host: 'smtp-mail.outlook.com',    port: '587', enc: 'tls',  driver: 'smtp'    },
    yahoo:    { host: 'smtp.mail.yahoo.com',       port: '465', enc: 'ssl',  driver: 'smtp'    },
    mailgun:  { host: 'smtp.mailgun.org',          port: '587', enc: 'tls',  driver: 'mailgun' },
    sendgrid: { host: 'smtp.sendgrid.net',         port: '587', enc: 'tls',  driver: 'smtp'    },
};

function applyPreset(name) {
    const p = presets[name];
    if (!p) return;
    document.querySelector('[name="mail_host"]').value       = p.host;
    document.querySelector('[name="mail_port"]').value       = p.port;
    document.querySelector('[name="mail_encryption"]').value = p.enc;
    document.querySelector('[name="mail_mailer"]').value     = p.driver;
}
</script>
@endpush
