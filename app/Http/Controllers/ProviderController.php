<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProviderController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        return view('provider.dashboard', [
            'user' => $user,
            'profile' => $user->providerProfile,
        ]);
    }
}
