<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Request membership cancellation.
     */
    public function requestCancellation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();
        $member = $user->member;

        if (! $member) {
            return Redirect::back()->with('error', 'No active membership found.');
        }

        if ($member->status === \App\Enums\MemberStatus::CANCEL_REQUESTED->value) {
            return Redirect::route('admin.profile.edit')->with('status', 'cancellation-requested');
        }

        if ($member->status !== \App\Enums\MemberStatus::APPROVED->value) {
            return Redirect::back()->with('error', 'Only active approved memberships can request cancellation.');
        }

        $member->update([
            'status' => \App\Enums\MemberStatus::CANCEL_REQUESTED->value,
            'cancellation_reason' => $validated['reason'] ?? 'User requested via portal',
            'cancelled_at' => now(),
        ]);

        return Redirect::route('admin.profile.edit')->with('status', 'cancellation-requested');
    }
}
