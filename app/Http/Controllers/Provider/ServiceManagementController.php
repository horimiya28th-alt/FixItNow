<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** A provider manages only their own service listings. */
class ServiceManagementController extends Controller
{
    private function profile(): ProviderProfile
    {
        $profile = auth()->user()->providerProfile;
        abort_unless($profile, 403);

        return $profile;
    }

    private function own(Service $service): Service
    {
        abort_unless($service->provider_id === $this->profile()->id, 403);

        return $service;
    }

    public function index(): View
    {
        $profile = $this->profile();

        return view('provider.services.index', [
            'profile' => $profile,
            'services' => $profile->services()->with('category')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('provider.services.form', [
            'service' => new Service(['is_active' => true]),
            'categories' => ServiceCategory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $this->profile()->services()->create($request->validated());

        return redirect()->route('provider.services.index')->with('status', 'Service added.');
    }

    public function edit(Service $service): View
    {
        return view('provider.services.form', [
            'service' => $this->own($service),
            'categories' => ServiceCategory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $this->own($service)->update($request->validated());

        return redirect()->route('provider.services.index')->with('status', 'Service updated.');
    }

    public function toggle(Service $service): RedirectResponse
    {
        $this->own($service)->update(['is_active' => ! $service->is_active]);

        return back()->with('status', $service->is_active ? 'Service is now active.' : 'Service was deactivated.');
    }
}
