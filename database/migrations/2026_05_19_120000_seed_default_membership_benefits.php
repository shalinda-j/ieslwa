<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Backfill sensible default benefits per tier when admins haven't yet edited
     * them. Idempotent: only fills rows whose benefits are null/empty.
     */
    public function up(): void
    {
        $rows = DB::table('membership_types')->select('id', 'slug', 'benefits')->get();

        foreach ($rows as $row) {
            $current = json_decode((string) $row->benefits, true);
            $hasContent = is_array($current) && count($current) > 0;
            if ($hasContent) {
                continue;
            }

            $slug = (string) $row->slug;
            $defaults = match (true) {
                str_starts_with($slug, 'student') => [
                    'Networking with industry professionals',
                    'Access to CPD events and workshops',
                    'Student-focused mentorship programs',
                    'Discounted event tickets',
                ],
                str_starts_with($slug, 'graduate') => [
                    'All Student benefits',
                    'Job board access',
                    'CPD courses at discounted rates',
                    'Career mentorship',
                ],
                str_starts_with($slug, 'associate') || str_starts_with($slug, 'professional') => [
                    'All Student benefits',
                    'Voting rights at AGM',
                    'Eligible for committee positions',
                    'Professional development workshops',
                    'Recognition certificates',
                ],
                str_starts_with($slug, 'full') => [
                    'All Associate benefits',
                    'Committee participation',
                    'Mentorship opportunities',
                    'Professional certification support',
                ],
                str_starts_with($slug, 'fellow') => [
                    'All Full Member benefits',
                    'Leadership and advisory roles',
                    'Lifetime achievement recognition',
                    'Special event invitations',
                ],
                str_starts_with($slug, 'corporate') => [
                    'Multiple employee memberships',
                    'Sponsorship opportunities',
                    'Brand visibility at events',
                    'Dedicated networking sessions',
                ],
                default => [
                    'Networking with engineering professionals',
                    'Access to CPD events',
                    'Member-only communications',
                ],
            };

            DB::table('membership_types')->where('id', $row->id)->update([
                'benefits' => json_encode($defaults),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // No-op: we don't unsetting benefits that admins may have customised.
    }
};
