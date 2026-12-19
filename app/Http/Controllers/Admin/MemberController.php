<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminApplicationRequest;
use App\Models\Member;
use App\Models\MemberApplication;
use App\Models\MembershipType;
use App\Models\User;
use App\Services\FileReplacement;
use App\Support\AdminActor;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of members — the single hub for both approved members
     * and pending membership applications.
     *
     * The "Pending" tab (`?view=pending_applications`) renders the application
     * approval queue (MemberApplication records awaiting secretary approval);
     * every other tab renders Member records filtered by status.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Member::class);
        $membershipTypes = MembershipType::active()->get();
        $pendingCount = MemberApplication::where('status', 'PENDING_SECRETARY_APPROVAL')->count();

        // Pending Applications tab — the unified approval queue.
        if ($request->input('view') === 'pending_applications') {
            $applications = MemberApplication::where('status', 'PENDING_SECRETARY_APPROVAL')
                ->latest()
                ->paginate(20);

            return view('admin.members.index', [
                'membershipTypes' => $membershipTypes,
                'pendingCount' => $pendingCount,
                'showingApplications' => true,
                'applications' => $applications,
            ]);
        }

        // Rejected Applications tab — applications the secretary has rejected.
        // Rejecting an application only flips its status to REJECTED (it is NOT
        // deleted — see MemberService::rejectApplication()), so the records live
        // here, visible and auditable, until an admin permanently destroys them.
        if ($request->input('view') === 'rejected_applications') {
            $rejectedApplications = MemberApplication::where('status', 'REJECTED')
                ->latest()
                ->paginate(20);

            return view('admin.members.index', [
                'membershipTypes' => $membershipTypes,
                'pendingCount' => $pendingCount,
                'showingRejectedApplications' => true,
                'rejectedApplications' => $rejectedApplications,
            ]);
        }

        $query = Member::with(['membershipType', 'user']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by membership type
        if ($request->filled('membership_type')) {
            $query->where('membership_type_id', $request->membership_type);
        }

        // Search
        if ($request->filled('search')) {
            // Escape special LIKE wildcard characters to prevent injection
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('membership_number', 'like', "%{$search}%");
            });
        }

        $members = $query->latest()->paginate(20);

        return view('admin.members.index', compact('members', 'membershipTypes', 'pendingCount'));
    }

    /**
     * Show the form for creating a new member.
     */
    public function create()
    {
        $this->authorize('create', Member::class);
        $membershipTypes = MembershipType::active()->get();

        return view('admin.members.create', compact('membershipTypes'));
    }

    /**
     * Store a newly created member.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Member::class);
        $validated = $request->validate([
            'membership_type_id' => 'required|exists:membership_types,id',
            'title' => 'nullable|string|max:20',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'nationality' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'qualification' => 'nullable|string',
            'institution' => 'nullable|string|max:255',
            'year_of_graduation' => 'nullable|integer|min:1900|max:'.(date('Y') + 10),
            'professional_experience' => 'nullable|string',
            'current_employer' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'status' => 'required|in:'.implode(',', MemberStatus::values()),
            'notes' => 'nullable|string',
        ]);

        $validated['membership_number'] = Member::generateMembershipNumber();
        $validated['application_date'] = now();

        if ($validated['status'] === 'approved') {
            $validated['approval_date'] = now();
            $validated['approved_by'] = AdminActor::id();
        }

        $member = Member::create($validated);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member created successfully.');
    }

    /**
     * Store a membership application submitted manually by an admin (e.g. a
     * paper / walk-in application entered on an applicant's behalf). Creates a
     * pending MemberApplication that flows through the normal approval queue,
     * just like a public submission.
     */
    public function storeApplication(AdminApplicationRequest $request)
    {
        $validated = $request->validated();

        $applicationData = [
            'applicant_name' => $validated['name'],
            'applicant_email' => $validated['email'],
            'applicant_phone' => $validated['phone'],
            'membership_type' => $validated['membership_type'],
            'qualifications' => $validated['qualifications'],
            'experience' => $validated['experience'],
            'status' => 'PENDING_SECRETARY_APPROVAL',
            'email_verified_at' => now(),
        ];

        if ($request->hasFile('cv')) {
            FileReplacement::file(
                $request->file('cv'),
                'member-applications/cv',
                fn (string $path) => MemberApplication::create(array_merge($applicationData, ['cv_path' => $path])),
                null,
                'local'
            );
        } else {
            MemberApplication::create($applicationData);
        }

        return redirect()
            ->route('admin.members.index', ['view' => 'pending_applications'])
            ->with('success', 'Application submitted. It is now in the Pending queue awaiting approval.');
    }

    /**
     * Display the specified member.
     */
    public function show(Member $member)
    {
        $this->authorize('view', $member);

        $member->load(['membershipType', 'user', 'approver', 'eventRegistrations.event']);

        return view('admin.members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit(Member $member)
    {
        $this->authorize('update', $member);
        $membershipTypes = MembershipType::active()->get();

        return view('admin.members.edit', compact('member', 'membershipTypes'));
    }

    /**
     * Update the specified member.
     */
    public function update(Request $request, Member $member)
    {
        $this->authorize('update', $member);
        $validated = $request->validate([
            'membership_type_id' => 'required|exists:membership_types,id',
            'title' => 'nullable|string|max:20',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:members,email,'.$member->id,
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'nationality' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'qualification' => 'nullable|string',
            'institution' => 'nullable|string|max:255',
            'year_of_graduation' => 'nullable|integer|min:1900|max:'.(date('Y') + 10),
            'professional_experience' => 'nullable|string',
            'current_employer' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'status' => 'required|in:'.implode(',', MemberStatus::values()),
            'notes' => 'nullable|string',
        ]);

        // If status changed to approved
        if ($validated['status'] === 'approved' && $member->status !== 'approved') {
            $validated['approval_date'] = now();
            $validated['approved_by'] = AdminActor::id();
        }

        $member->update($validated);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified member.
     */
    public function destroy(Member $member)
    {
        $this->authorize('delete', $member);
        $member->delete();

        Cache::forget('members_count');

        return redirect()->route('admin.members.index')
            ->with('success', 'Member deleted successfully.');
    }

    /**
     * Approve a member application.
     */
    public function approve(Member $member)
    {
        $this->authorize('approve', Member::class);

        try {
            $this->transitionMember($member, MemberStatus::APPROVED, [MemberStatus::PENDING], [
                'status' => MemberStatus::APPROVED->value,
                'approval_date' => now(),
                'approved_by' => AdminActor::id(),
            ]);
        } catch (\LogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        Cache::forget('members_count');

        return redirect()->back()
            ->with('success', 'Member approved successfully.');
    }

    /**
     * Reject a member application.
     */
    public function reject(Member $member)
    {
        $this->authorize('reject', Member::class);

        try {
            $this->transitionMember($member, MemberStatus::REJECTED, [MemberStatus::PENDING], [
                'status' => MemberStatus::REJECTED->value,
            ]);
        } catch (\LogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        Cache::forget('members_count');

        return redirect()->back()
            ->with('success', 'Member application rejected.');
    }

    private function transitionMember(Member $member, MemberStatus $target, array $allowedSources, array $attributes): void
    {
        DB::transaction(function () use ($member, $target, $allowedSources, $attributes): void {
            $lockedMember = Member::query()->lockForUpdate()->findOrFail($member->getKey());

            if ($lockedMember->status === $target->value) {
                return;
            }

            $allowed = array_map(fn (MemberStatus $status) => $status->value, $allowedSources);
            if (! in_array($lockedMember->status, $allowed, true)) {
                throw new \LogicException("Cannot move member from '{$lockedMember->status}' to '{$target->value}'.");
            }

            $lockedMember->update($attributes);
        });
    }

    private function webActorId(): ?int
    {
        return AdminActor::id();
    }

    /**
     * Confirm member cancellation.
     */
    public function confirmCancellation(Request $request, Member $member)
    {
        $this->authorize('update', $member);

        $validated = $request->validate([
            'status' => 'required|in:cancelled,inactive',
            'reason' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($member, $validated): void {
                $lockedMember = Member::query()->lockForUpdate()->findOrFail($member->getKey());
                $target = MemberStatus::from($validated['status']);

                if ($lockedMember->status === $target->value) {
                    return;
                }

                $allowedSources = [
                    MemberStatus::APPROVED->value,
                    MemberStatus::SUSPENDED->value,
                    MemberStatus::CANCEL_REQUESTED->value,
                ];
                if (! in_array($lockedMember->status, $allowedSources, true)) {
                    throw new \LogicException("Cannot move member from '{$lockedMember->status}' to '{$target->value}'.");
                }

                $lockedMember->update([
                    'status' => $target->value,
                    'cancelled_at' => now(),
                    'cancelled_by' => $this->webActorId(),
                    'cancellation_reason' => $validated['reason'] ?? $lockedMember->cancellation_reason,
                ]);
            });
        } catch (\LogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        // Notify member (optional)
        // $member->user->notify(new MemberCancellationConfirmed());

        return redirect()->back()
            ->with('success', 'Member cancellation confirmed.');
    }
}
