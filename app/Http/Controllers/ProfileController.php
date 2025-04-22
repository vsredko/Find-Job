<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $employer = $user->employer;
        $userAttributes = $request->userAttributes();
        $employerAttributes = $request->employerAttributes();

        $user->fill($userAttributes);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($employerAttributes['logo'] ?? false) {
            $employer->deleteLogo();

            $employerAttributes['logo'] = $employer->storeLogo($employerAttributes['logo']);
        }

        $user->save();
        $employer->update($employerAttributes);

        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'verification_password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
