<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ContactRequest;
use App\Mail\ContactFormAutoReply;
use App\Mail\ContactFormSubmitted;
use App\Models\ContactSubmission;
use App\Models\Setting;
use App\Services\SpamSignals;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');

        return view('frontend.contact.index', compact('settings'));
    }

    public function store(ContactRequest $request)
    {
        $validated = $request->validated();
        $ip = $request->ip();

        $hash = sha1(strtolower(trim($validated['email'])).'|'.trim($validated['message']));

        $existing = ContactSubmission::where('submission_hash', $hash)
            ->where('created_at', '>=', now()->subHours(24))
            ->first();

        if ($existing) {
            return redirect()->route('contact')
                ->with('success', 'Thank you for your message! We will get back to you soon.');
        }

        if ($ip && ContactSubmission::where('ip_address', $ip)
            ->where('created_at', '>=', now()->subDay())
            ->count() >= 5) {
            Log::info('Contact daily IP quota exceeded', ['ip' => $ip]);
            SpamSignals::recordStrikeAndMaybeBlock($ip, 'public_form', 5, 120);

            return redirect()->route('contact')
                ->with('success', 'Thank you for your message! We will get back to you soon.');
        }

        $submission = ContactSubmission::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'inquiry_type' => $validated['inquiry_type'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
            'submission_hash' => $hash,
            'ip_address' => $request->ip(),
        ]);

        $contactEmail = Setting::get('contact_email', 'info@ieslwa.org');
        $contactEmail = filter_var($contactEmail, FILTER_VALIDATE_EMAIL) ?: 'info@ieslwa.org';

        try {
            Mail::to($contactEmail)->send(new ContactFormSubmitted($validated));
        } catch (\Throwable $e) {
            Log::error('Failed to send admin contact email: '.$e->getMessage());
        }

        try {
            Mail::to($validated['email'])->send(new ContactFormAutoReply($validated));
        } catch (\Throwable $e) {
            Log::error('Failed to send user auto-reply: '.$e->getMessage());
        }

        return redirect()->route('contact')
            ->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
