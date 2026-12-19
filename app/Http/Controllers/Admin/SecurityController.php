<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpRestriction;
use App\Services\SecurityService;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    protected $securityService;

    public function __construct(SecurityService $securityService)
    {
        $this->securityService = $securityService;
    }

    /**
     * Display security dashboard
     */
    public function index()
    {
        $stats = $this->securityService->getStatistics();
        $recentEvents = $stats['recent_events'];
        $ipRestrictions = IpRestriction::orderBy('created_at', 'desc')->get();

        return view('admin.security.index', compact('stats', 'recentEvents', 'ipRestrictions'));
    }

    /**
     * Store IP restriction
     */
    public function storeIpRestriction(Request $request)
    {
        $validated = $request->validate([
            'ip_address' => 'required|ip',
            'type' => 'required|in:whitelist,blacklist',
            'reason' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $currentIp = $request->ip();
        $ip = $validated['ip_address'];
        $type = $validated['type'];

        if ($type === 'blacklist' && $ip === $currentIp) {
            return back()->withInput()->with('error', 'You cannot blacklist your current IP address.');
        }

        if ($type === 'whitelist' && ! IpRestriction::active()->whitelist()->exists() && $ip !== $currentIp) {
            return back()->withInput()->with('error', 'The first active whitelist entry must be your current IP address to avoid locking yourself out.');
        }

        if (IpRestriction::where('ip_address', $ip)->where('type', $type)->exists()) {
            return back()->withInput()->with('error', 'A '.$type.' rule for this IP address already exists.');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        IpRestriction::create($validated);

        // Log the event
        $this->securityService->logEvent('ip_restriction_added', \App\Support\AdminActor::id(), [
            'ip_address' => $validated['ip_address'],
            'type' => $validated['type'],
        ]);

        return redirect()->route('admin.security.index')
            ->with('success', 'IP restriction added successfully!');
    }

    /**
     * Delete IP restriction
     */
    public function destroyIpRestriction(Request $request, $id)
    {
        $restriction = IpRestriction::findOrFail($id);
        $currentIp = $request->ip();

        if ($restriction->type === 'whitelist' && $restriction->is_active && $restriction->ip_address === $currentIp) {
            $otherWhitelists = IpRestriction::active()
                ->whitelist()
                ->where('id', '!=', $restriction->id)
                ->exists();

            if ($otherWhitelists) {
                return back()->with('error', 'You cannot remove your own whitelist entry while other active whitelist entries exist.');
            }
        }

        // Log the event before deletion
        $this->securityService->logEvent('ip_restriction_removed', \App\Support\AdminActor::id(), [
            'ip_address' => $restriction->ip_address,
            'type' => $restriction->type,
        ]);

        $restriction->delete();

        return redirect()->route('admin.security.index')
            ->with('success', 'IP restriction removed successfully!');
    }

    /**
     * Update reCAPTCHA settings
     */
    public function updateRecaptchaSettings(Request $request)
    {
        $request->validate([
            'site_key' => 'nullable|string|max:255',
            'secret_key' => 'nullable|string|max:255',
            'enabled_forms' => 'nullable|array',
            'enabled_forms.*' => 'string|in:membership_application,contact,login,partners',
        ]);

        \App\Models\Setting::set(
            'recaptcha_site_key',
            trim((string) $request->input('site_key', '')),
            'string',
            'security',
            'reCAPTCHA Site Key'
        );

        // Never overwrite a stored secret with a blank field, and keep the secret
        // encrypted at rest (RecaptchaService decrypts it on read).
        if ($request->filled('secret_key')) {
            \App\Models\Setting::set(
                'recaptcha_secret_key',
                encrypt(trim((string) $request->secret_key)),
                'string',
                'security',
                'reCAPTCHA Secret Key'
            );
        }

        $enabledForms = array_values(array_intersect(
            (array) ($request->enabled_forms ?? []),
            ['membership_application', 'contact', 'login', 'partners']
        ));
        \App\Models\Setting::set('recaptcha_enabled_forms', json_encode($enabledForms), 'json', 'security', 'Forms with reCAPTCHA enabled');

        return redirect()->route('admin.security.index')
            ->with('success', 'reCAPTCHA settings updated successfully!');
    }
}
