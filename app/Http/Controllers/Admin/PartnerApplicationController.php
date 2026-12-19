<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PartnerApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\PartnerApplication;
use Illuminate\Http\Request;

class PartnerApplicationController extends Controller
{
    /**
     * List partnership enquiries with status filter tabs + counts.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $applications = PartnerApplication::newest()
            ->forStatus($status)
            ->paginate(25)
            ->withQueryString();

        $counts = [
            'all' => PartnerApplication::count(),
            PartnerApplicationStatus::PENDING->value => PartnerApplication::forStatus(PartnerApplicationStatus::PENDING)->count(),
            PartnerApplicationStatus::REVIEWING->value => PartnerApplication::forStatus(PartnerApplicationStatus::REVIEWING)->count(),
            PartnerApplicationStatus::APPROVED->value => PartnerApplication::forStatus(PartnerApplicationStatus::APPROVED)->count(),
            PartnerApplicationStatus::REJECTED->value => PartnerApplication::forStatus(PartnerApplicationStatus::REJECTED)->count(),
        ];

        return view('admin.partner_applications.index', compact('applications', 'status', 'counts'));
    }

    /**
     * Show a single partnership enquiry.
     */
    public function show(PartnerApplication $partner_application)
    {
        return view('admin.partner_applications.show', ['application' => $partner_application]);
    }

    /**
     * Mark the enquiry as under review.
     */
    public function markReviewing(Request $request, PartnerApplication $partner_application)
    {
        $partner_application->update([
            'status' => PartnerApplicationStatus::REVIEWING,
            'reviewed_by' => \App\Support\AdminActor::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.partner-applications.show', $partner_application)
            ->with('success', 'Partner enquiry marked as under review.');
    }

    /**
     * Mark the enquiry as approved.
     */
    public function approve(Request $request, PartnerApplication $partner_application)
    {
        $partner_application->update([
            'status' => PartnerApplicationStatus::APPROVED,
            'reviewed_by' => \App\Support\AdminActor::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.partner-applications.index')
            ->with('success', 'Partner enquiry marked as approved.');
    }

    /**
     * Mark the enquiry as rejected.
     */
    public function reject(Request $request, PartnerApplication $partner_application)
    {
        $partner_application->update([
            'status' => PartnerApplicationStatus::REJECTED,
            'reviewed_by' => \App\Support\AdminActor::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.partner-applications.index')
            ->with('success', 'Partner enquiry marked as rejected.');
    }

    /**
     * Permanently delete a partnership enquiry.
     */
    public function destroy(PartnerApplication $partner_application)
    {
        $partner_application->delete();

        return redirect()->route('admin.partner-applications.index')
            ->with('success', 'Partner enquiry permanently deleted.');
    }
}
