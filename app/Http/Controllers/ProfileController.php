<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\ProfileRequest;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private AccountService $accounts)
    {
    }

    public function edit(): View
    {
        $user = auth()->user();

        return view('profile.edit', ['user' => $user, 'profile' => $user->providerProfile]);
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $this->accounts->updateProfile($request->user(), $request->validated());

        return redirect()->route('profile.edit')->with('status', 'Profile updated.');
    }

    public function password(ChangePasswordRequest $request): RedirectResponse
    {
        $this->accounts->changePassword($request->user(), $request->validated('password'));

        return redirect()->route('profile.edit')->with('status', 'Password changed.');
    }
}
