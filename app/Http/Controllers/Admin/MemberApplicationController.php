<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Mail\MembershipApplicationRejected;
use App\Models\Member;
use App\Models\MemberApplication;
use App\Services\MemberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class MemberApplicationController extends Controller
{
    protected MemberService $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService = $memberService;
    }

    /**
     * Display the pending application queue independently from member management.
     */
    public function index()
    {
        $applications = MemberApplication::where(
            'status',
            ApplicationStatus::PENDING_SECRETARY_APPROVAL->value
        )->latest()->paginate(20);

        return view('admin.member_applications.index', compact('applications'));
    }

    /**
     * Display the specified resource.
     */
    public function show(MemberApplication $application)
    {
        // Access is already gated by the `admin.access` middleware on the route group,
        // consistent with index/approve/reject/cancel. The previous fine-grained
        // `view member applications` permission check 403'd real Admin-role users and
        // super admins, whose roles/guard never carry that Spatie permission.
        return view('admin.member_applications.show', compact('application'));
    }

    /**
     * Download the applicant's uploaded CV/Resume.
     *
     * Files are stored on the private `local` disk (storage/app/), so they are
     * never web-accessible directly — only authenticated admins (gated by the
     * `admin.access` middleware on the route group) can fetch them here.
     */
    public function cv(MemberApplication $application)
    {
        abort_unless($application->cv_path, 404, 'No document uploaded for this application.');

        abort_unless(Storage::disk('local')->exists($application->cv_path), 404, 'The uploaded document could not be found.');

        return Storage::disk('local')->download(
            $application->cv_path,
            'CV - '.$application->applicant_name.'.'.pathinfo($application->cv_path, PATHINFO_EXTENSION)
        );
    }

    /**
     * Approve the application.
     */
    public function approve(Request $request, MemberApplication $application)
    {
        if ($application->status !== 'PENDING_SECRETARY_APPROVAL') {
            return back()->with('error', 'Only pending applications can be approved.');
        }

        try {
            $member = $this->memberService->approveApplication($application);

            return redirect()->route('admin.members.index', ['view' => 'pending_applications'])
                ->with('success', 'Application approved and member created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to approve application: '.$e->getMessage());
        }
    }

    /**
     * Reject the application.
     */
    public function reject(Request $request, MemberApplication $application)
    {
        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $this->memberService->rejectApplication($application, $validated['reason'] ?? null);
        } catch (\Exception $e) {
            Log::warning('Application reject failed', ['application' => $application->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'This application cannot be rejected: '.$e->getMessage());
        }

        // Send rejection notification email
        try {
            if ($application->applicant_email) {
                Mail::to($application->applicant_email)
                    ->send(new MembershipApplicationRejected($application));
            }
        } catch (\Exception $e) {
            Log::error('Failed to send rejection email: '.$e->getMessage());
        }

        // Land the admin on the Rejected tab so they can confirm the application
        // moved there (it is preserved, not deleted) and permanently remove it if
        // they wish. This matches the client expectation: Reject -> Rejected tab.
        return redirect()
            ->route('admin.members.index', ['view' => 'rejected_applications'])
            ->with('success', 'Application rejected and moved to the Rejected tab. Notification sent.');
    }

    /**
     * Cancel the application.
     */
    public function cancel(Request $request, MemberApplication $application)
    {
        try {
            $this->memberService->cancelApplication($application, $request->reason);
        } catch (\Exception $e) {
            Log::warning('Application cancel failed', ['application' => $application->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'This application cannot be cancelled: '.$e->getMessage());
        }

        return back()->with('success', 'Application cancelled.');
    }

    /**
     * Permanently delete an application (the ONLY path that removes the row).
     *
     * Rejecting an application merely flips its status to REJECTED — the record
     * is deliberately preserved for audit. This method is the explicit, deliberate
     * "remove it for good" action exposed in the Rejected tab. To make accidental
     * data loss impossible it refuses anything that is not in a terminal state
     * (REJECTED or CANCELLED): a pending or already-approved application can never
     * be silently hard-deleted through this endpoint.
     *
     * Registered by Route::resource('applications', ...) as the standard
     * admin.applications.destroy (DELETE) route; gated by the group's admin.access
     * middleware like every other action in this controller.
     */
    public function destroy(Request $request, MemberApplication $application)
    {
        $application->refresh();

        $deletable = [
            ApplicationStatus::REJECTED->value,
            ApplicationStatus::CANCELLED->value,
        ];

        if (! in_array($application->status, $deletable, true)) {
            return back()->with('error', 'Only rejected or cancelled applications can be permanently deleted.');
        }

        $linkedMember = Member::withTrashed()->where('member_application_id', $application->id)->first();

        if ($linkedMember && ! $linkedMember->trashed()) {
            return back()->with('error', 'This application is linked to a member record. Delete the member first, then delete the application.');
        }

        $cvPath = $application->cv_path;

        try {
            DB::transaction(function () use ($application, $linkedMember): void {
                if ($linkedMember) {
                    $linkedMember->forceDelete();
                }

                if (! $application->delete()) {
                    throw new \RuntimeException('Failed to permanently delete the application.');
                }
            });
        } catch (\Throwable $e) {
            Log::error('Application destroy failed', ['application' => $application->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'This application could not be permanently deleted because related records still reference it.');
        }

        // Delete the private CV only after the database transaction has committed.
        // A database failure therefore leaves the application and its file intact.
        if ($cvPath) {
            Storage::disk('local')->delete($cvPath);
        }

        return back()->with('success', 'Application permanently deleted.');
    }
}
