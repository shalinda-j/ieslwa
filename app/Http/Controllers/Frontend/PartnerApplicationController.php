<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PartnerApplicationRequest;
use App\Mail\PartnerApplicationNotification;
use App\Mail\PartnerApplicationReceived;
use App\Models\PartnerApplication;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PartnerApplicationController extends Controller
{
    /**
     * Show the "Become a Partner" application form.
     */
    public function create()
    {
        return view('frontend.partners.apply');
    }

    /**
     * Store a new partnership enquiry, then notify the applicant + the org.
     * Mail is sent AFTER the DB save and outside any transaction so a mail
     * outage never loses a submission.
     */
    public function store(PartnerApplicationRequest $request)
    {
        $validated = $request->validated();

        // Same address within 24 hours is almost always a duplicate or bot replay:
        // show the normal thank-you page without creating rows or sending mail.
        $recentDuplicate = PartnerApplication::where('email', $validated['email'])
            ->where('created_at', '>=', now()->subDay())
            ->exists();

        if ($recentDuplicate) {
            return redirect()->route('partners.thank-you');
        }

        $application = PartnerApplication::create([
            'organization_name' => $validated['organization_name'],
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'tier_of_interest' => $validated['tier_of_interest'] ?? null,
            'message' => $validated['message'] ?? null,
            'ip_address' => $request->ip(),
            'status' => 'PENDING',
        ]);

        // 1) Confirmation to the applicant.
        try {
            Mail::to($application->email)->send(new PartnerApplicationReceived($application));
        } catch (\Throwable $e) {
            Log::error('Failed to send partner application confirmation email: '.$e->getMessage());
        }

        // 2) Notification to the organisation — the address configured in
        //    Admin → Sponsors → Partner enquiries, falling back to the
        //    membership notify address, then the general contact email.
        try {
            $notifyEmail = Setting::get('partner_notification_email')
                ?: Setting::get('membership_notification_email')
                ?: Setting::get('contact_email', 'info@ieslwa.org');
            $notifyEmail = filter_var($notifyEmail, FILTER_VALIDATE_EMAIL) ? $notifyEmail : 'info@ieslwa.org';

            Mail::to($notifyEmail)->send(new PartnerApplicationNotification($application, $request->ip()));
        } catch (\Throwable $e) {
            Log::error('Failed to send partner application notification email: '.$e->getMessage());
        }

        return redirect()->route('partners.thank-you');
    }

    /**
     * Thank-you screen shown after a successful submission.
     */
    public function thankYou()
    {
        return view('frontend.partners.thank-you');
    }
}
