<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\MembershipApplicationRequest;
use App\Mail\MembershipApplicationNotification;
use App\Models\MemberApplication;
use App\Models\MembershipType;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewMemberApplication;
use App\Notifications\VerifyMemberApplicationEmail;
use App\Services\FileReplacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class MembershipController extends Controller
{
    public function apply()
    {
        $membershipTypes = MembershipType::active()->get();

        return view('frontend.membership.apply', compact('membershipTypes'));
    }

    public function store(MembershipApplicationRequest $request)
    {
        $validated = $request->validated();

        $data = [
            'applicant_name' => $validated['name'],
            'applicant_email' => $validated['email'],
            'applicant_phone' => $validated['phone'],
            'membership_type' => $validated['membership_type'],
            'qualifications' => $validated['qualifications'],
            'experience' => $validated['experience'],
            'status' => 'PENDING_EMAIL_VERIFICATION',
            'email_verified_at' => null,
        ];

        $application = null;
        if ($request->hasFile('cv')) {
            FileReplacement::file(
                $request->file('cv'),
                'member-applications/cv',
                function (string $path) use (&$application, $data): void {
                    $application = MemberApplication::create(array_merge($data, ['cv_path' => $path]));
                },
                null,
                'local'
            );
        } else {
            $application = MemberApplication::create($data);
        }

        // Do not expose an unverified application to the approval queue. The
        // notification contains the temporary signed verification URL.
        try {
            $application->notify(new VerifyMemberApplicationEmail($application));
        } catch (\Throwable $e) {
            Log::error('Failed to send membership verification email: '.$e->getMessage());
        }

        return redirect()->route('membership.apply')
            ->with('success', 'Your membership application has been submitted. Please check your inbox and verify your email address.');
    }

    public function verifyEmail(Request $request, $id, $hash)
    {
        [$application, $verifiedNow] = DB::transaction(function () use ($id, $hash) {
            $application = MemberApplication::query()->lockForUpdate()->findOrFail($id);

            if (! hash_equals((string) $hash, sha1($application->applicant_email))) {
                abort(403);
            }

            if ($application->email_verified_at) {
                return [$application, false];
            }

            $application->update([
                'email_verified_at' => now(),
                'status' => 'PENDING_SECRETARY_APPROVAL',
            ]);

            return [$application, true];
        });

        if ($verifiedNow) {
            try {
                $notifyEmail = Setting::get('membership_notification_email')
                    ?: Setting::get('contact_email', 'info@ieslwa.org');
                Mail::to($notifyEmail)
                    ->send(new MembershipApplicationNotification($application, $request->ip()));

                $recipients = User::role(['secretary', 'admin', 'super-admin'])->get();
                if ($recipients->isEmpty()) {
                    $recipients = User::where('email', 'admin@iesl.org')->get();
                }
                Notification::send($recipients, new NewMemberApplication($application));
            } catch (\Throwable $e) {
                Log::error('Failed to notify admins of new member application: '.$e->getMessage());
            }
        }

        return redirect()->route('home')
            ->with('success', 'Your email has been verified! We will review your application soon.');
    }

    public function cancel(Request $request, $id, $hash)
    {
        $application = MemberApplication::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($application->applicant_email))) {
            abort(403);
        }

        if ($application->status === 'APPROVED' || $application->status === 'REJECTED') {
            return redirect()->route('home')->with('error', 'Cannot cancel processed application.');
        }

        return view('frontend.membership.cancel', compact('application'));
    }

    public function confirmCancellation(Request $request, $id, $hash)
    {
        DB::transaction(function () use ($id, $hash) {
            $application = MemberApplication::query()->lockForUpdate()->findOrFail($id);

            if (! hash_equals((string) $hash, sha1($application->applicant_email))) {
                abort(403);
            }

            if ($application->status === 'APPROVED' || $application->status === 'REJECTED') {
                abort(409, 'Cannot cancel processed application.');
            }

            $application->update([
                'status' => 'CANCELLED',
                'cancelled_at' => now(),
                'cancellation_reason' => 'Applicant requested cancellation via email link.',
            ]);
        });

        return redirect()->route('home')->with('success', 'Your application has been cancelled successfully.');
    }

    public function entryRequirements()
    {
        $page = Page::where('slug', 'entry-requirements')->first();

        return view('frontend.membership.entry-requirements', compact('page'));
    }

    public function codeOfEthics()
    {
        $page = Page::where('slug', 'code-of-ethics')->first();

        return view('frontend.membership.code-of-ethics', compact('page'));
    }
}
