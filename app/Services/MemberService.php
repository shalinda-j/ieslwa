<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\MemberApplication;
use App\Models\MembershipType;
use App\Models\User;
use App\Notifications\ApplicationApproved;
use App\Notifications\NewMemberIdAssigned;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MemberService
{
    /**
     * Approve a member application and create the member record.
     */
    public function approveApplication(MemberApplication $application): Member
    {
        // Reload and lock inside the same transaction as every approval write.
        // A stale controller-bound model must never be trusted for this decision.
        [$member, $user, $created] = DB::transaction(function () use ($application) {
            $lockedApplication = MemberApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->getKey());

            if ($lockedApplication->status === ApplicationStatus::APPROVED->value) {
                $member = $lockedApplication->member
                    ?? Member::where('email', $lockedApplication->applicant_email)->first();

                if (! $member) {
                    throw new \LogicException('Approved application has no member record.');
                }

                if ($member->member_application_id
                    && $member->member_application_id !== $lockedApplication->id) {
                    throw new \LogicException('Approved application resolves to a member owned by another application.');
                }

                if (! $member->member_application_id) {
                    $member->update(['member_application_id' => $lockedApplication->id]);
                }

                return [$member, $member->user, false];
            }

            $this->ensureApplicationCanTransitionTo($lockedApplication, ApplicationStatus::APPROVED);

            $user = $this->createOrFindUser($lockedApplication);
            $this->ensureIdentityHasNoMembership($lockedApplication, $user);
            $member = $this->createMember($lockedApplication, $user);
            $this->updateApplicationStatus($lockedApplication);
            Cache::forget('members_count');

            return [$member, $user, true];
        });

        if ($created) {
            $this->sendNotifications($member, $user);
        }

        return $member;
    }

    protected function createOrFindUser(MemberApplication $application): User
    {
        $user = User::where('email', $application->applicant_email)
            ->lockForUpdate()
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $application->applicant_name,
                'email' => $application->applicant_email,
                'password' => Hash::make(Str::random(16)),
                'is_active' => true,
            ]);
            $user->markEmailAsVerified();
        }

        return $user;
    }

    protected function ensureIdentityHasNoMembership(MemberApplication $application, User $user): void
    {
        $existingMember = Member::withTrashed()
            ->where(function ($query) use ($application, $user) {
                $query->where('user_id', $user->id)
                    ->orWhereRaw('LOWER(email) = ?', [Str::lower($application->applicant_email)]);
            })
            ->lockForUpdate()
            ->first();

        if ($existingMember) {
            throw new \LogicException('This identity already has a membership record.');
        }
    }

    protected function createMember(MemberApplication $application, User $user): Member
    {
        $membershipType = $this->resolveMembershipType($application->membership_type);
        $nameParts = $this->splitName($application->applicant_name);

        return Member::create([
            'member_application_id' => $application->id,
            'user_id' => $user->id,
            'first_name' => $nameParts['first'],
            'last_name' => $nameParts['last'],
            'email' => $application->applicant_email,
            'phone' => $application->applicant_phone,
            'membership_type_id' => $membershipType?->id,
            'qualification' => $application->qualifications,
            'professional_experience' => $application->experience,
            'status' => MemberStatus::APPROVED->value,
            'membership_number' => Member::generateMembershipNumber(),
            'application_date' => $application->created_at,
            'approval_date' => now(),
            'approved_by' => $this->webActorId(),
            'email_verified_at' => $application->email_verified_at,
        ]);
    }

    protected function updateApplicationStatus(MemberApplication $application): void
    {
        $application->update([
            'status' => ApplicationStatus::APPROVED->value,
            'approved_by' => $this->webActorId(),
            'approved_at' => now(),
        ]);
    }

    protected function sendNotifications(Member $member, User $user): void
    {
        // Best-effort: a notification delivery failure (e.g. the notifications
        // table missing, or a mail outage) must never surface as an approval
        // failure. Log it and move on — the member is already created.
        try {
            $user->notify(new ApplicationApproved($member));

            if (auth()->user() instanceof User) {
                auth()->user()->notify(new NewMemberIdAssigned($member));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send membership approval notifications: '.$e->getMessage());
        }
    }

    protected function resolveMembershipType(?string $type): ?MembershipType
    {
        if (! $type) {
            return MembershipType::active()->first();
        }

        return MembershipType::where('slug', strtolower($type))
            ->orWhere('name', $type)
            ->first() ?? MembershipType::active()->first();
    }

    protected function splitName(string $fullName): array
    {
        $parts = explode(' ', trim($fullName), 2);

        return [
            'first' => $parts[0],
            'last' => $parts[1] ?? '',
        ];
    }

    /**
     * Reject a member application. Validates that the application is in a state
     * from which rejection is legal — an already-APPROVED application cannot be
     * silently retro-rejected because that would leave the Member record orphaned.
     */
    public function rejectApplication(MemberApplication $application, ?string $reason = null): void
    {
        DB::transaction(function () use ($application, $reason) {
            $lockedApplication = MemberApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->getKey());

            $this->ensureApplicationCanTransitionTo($lockedApplication, ApplicationStatus::REJECTED);

            $lockedApplication->update([
                'status' => ApplicationStatus::REJECTED->value,
                'approved_by' => $this->webActorId(),
                'rejection_reason' => $reason,
            ]);
        });
    }

    /**
     * Cancel a member application. If a Member record was already created (because
     * the app was previously APPROVED), the Member is also moved to CANCELLED so
     * the two records stay consistent. Wrapped in a transaction so neither
     * orphans the other on failure.
     */
    public function cancelApplication(MemberApplication $application, ?string $reason = null): void
    {
        DB::transaction(function () use ($application, $reason) {
            $lockedApplication = MemberApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->getKey());

            $this->ensureApplicationCanTransitionTo($lockedApplication, ApplicationStatus::CANCELLED);
            $previousStatus = $lockedApplication->status;

            $lockedApplication->update([
                'status' => ApplicationStatus::CANCELLED->value,
                'cancelled_by' => $this->webActorId(),
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            if ($previousStatus === ApplicationStatus::APPROVED->value) {
                $member = Member::query()
                    ->where('member_application_id', $lockedApplication->id)
                    ->lockForUpdate()
                    ->first();

                if (! $member) {
                    $legacyMatches = Member::query()
                        ->whereNull('member_application_id')
                        ->whereRaw('LOWER(email) = ?', [Str::lower($lockedApplication->applicant_email)])
                        ->lockForUpdate()
                        ->limit(2)
                        ->get();

                    if ($legacyMatches->count() !== 1) {
                        throw new \LogicException('Approved application has no unambiguous linked member record.');
                    }

                    $member = $legacyMatches->sole();
                    $member->update(['member_application_id' => $lockedApplication->id]);
                }

                if ($member->status === MemberStatus::APPROVED->value) {
                    $member->update([
                        'status' => MemberStatus::CANCELLED->value,
                        'cancelled_at' => now(),
                        'cancellation_reason' => $reason,
                    ]);
                }
            }

            Cache::forget('members_count');
        });
    }

    /**
     * Statistics use the canonical MemberStatus enum values rather than
     * magic strings so adding/renaming a status updates everywhere at once.
     */
    public function getStatistics(): array
    {
        return [
            'total' => Member::count(),
            'approved' => Member::where('status', MemberStatus::APPROVED->value)->count(),
            'pending' => Member::where('status', MemberStatus::PENDING->value)->count(),
            'suspended' => Member::where('status', MemberStatus::SUSPENDED->value)->count(),
            'by_type' => MembershipType::withCount('members')->get(),
        ];
    }

    /**
     * State machine: which source statuses are valid for each target.
     * Approving / rejecting an already-terminal application is rejected
     * with an InvalidArgumentException so the caller can surface a clear error.
     */
    private function ensureApplicationCanTransitionTo(MemberApplication $application, ApplicationStatus $target): void
    {
        $allowedSources = match ($target) {
            ApplicationStatus::APPROVED => [
                ApplicationStatus::PENDING_SECRETARY_APPROVAL->value,
            ],
            ApplicationStatus::REJECTED => [
                ApplicationStatus::PENDING_EMAIL_VERIFICATION->value,
                ApplicationStatus::PENDING_SECRETARY_APPROVAL->value,
            ],
            ApplicationStatus::CANCELLED => [
                ApplicationStatus::PENDING_EMAIL_VERIFICATION->value,
                ApplicationStatus::PENDING_SECRETARY_APPROVAL->value,
                ApplicationStatus::APPROVED->value,
            ],
            default => [],
        };

        if (! in_array($application->status, $allowedSources, true)) {
            throw new \InvalidArgumentException(
                "Cannot move application from '{$application->status}' to '{$target->value}'."
            );
        }
    }

    private function webActorId(): ?int
    {
        $actor = auth()->user();

        return $actor instanceof User ? $actor->getKey() : null;
    }
}
