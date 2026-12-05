<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProviderProfile;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private AccountService $accounts)
    {
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'Customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
                'Providers' => User::where('role', User::ROLE_PROVIDER)->count(),
                'Administrators' => User::where('role', User::ROLE_ADMIN)->count(),
                'Disabled accounts' => User::where('is_active', false)->count(),
            ],
            'pending' => ProviderProfile::with('user')
                ->where('verification_status', ProviderProfile::PENDING)
                ->latest()->take(10)->get(),
        ]);
    }

    /** Users and roles list with search and role filter. */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = $request->query('role');

        $users = User::with('providerProfile')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $query->where(fn ($w) => $w->where('full_name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when(in_array($role, User::ROLES, true), fn ($query) => $query->where('role', $role))
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users', ['users' => $users, 'q' => $q, 'role' => $role]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', Rule::in(User::ROLES)]]);

        if ($user->is($request->user())) {
            return back()->withErrors(['users' => 'You cannot change your own role.']);
        }

        $this->accounts->changeRole($user, $data['role']);

        return back()->with('status', "Role of {$user->full_name} changed to {$user->roleLabel()}.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['users' => 'You cannot disable your own account.']);
        }

        $this->accounts->setActive($user, ! $user->is_active);

        return back()->with('status', $user->is_active ? "{$user->full_name} was enabled." : "{$user->full_name} was disabled.");
    }

    public function verifyProvider(Request $request, ProviderProfile $profile): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(ProviderProfile::STATUSES)]]);

        $this->accounts->setVerification($profile, $data['status']);

        return back()->with('status', "{$profile->business_name} marked as {$data['status']}.");
    }
}
