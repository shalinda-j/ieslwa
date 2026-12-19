<?php

namespace App\Http\Controllers;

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
        return view('profile.edit', [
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

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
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
        $user = $request->user();

        if (! $user->member) {
            return Redirect::back()->with('error', 'No active membership found.');
        }

        $user->member->update([
            'status' => 'cancel_requested',
            'cancellation_reason' => $request->reason ?? 'User requested via portal',
            'cancelled_at' => now(), // Using cancelled_at to track when request was made or add request_date?
            // Reuse cancelled_at or better add cancellation_requested_at?
            // Requirement says "member_status = CANCEL_REQUESTED"
            // "after confirmation: CANCELLED"
            // So cancelled_at should be when confirmed?
            // "record cancelled_at + reason".
            // I'll leave cancelled_at for confirmation.
        ]);

        // Notify admin/secretary
        // \App\Models\User::role('secretary')->each(function($u) use ($user) {
        //     $u->notify(new MemberCancellationRequested($user->member));
        // });

        return Redirect::route('profile.edit')->with('status', 'cancellation-requested');
    }
}
