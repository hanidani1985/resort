<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Service;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServicesController extends Controller
{
    public function index(): View
    {
        $this->authorize('manage_services');

        $site = app(Site::class);

        $services = Service::query()
            ->where('site_id', $site->id)
            ->orderBy('name')
            ->paginate(15);

        return view('dashboard.services.index', compact('services'));
    }

    public function create(): View
    {
        $this->authorize('manage_services');

        $locations = Location::orderBy('name')->get();

        return view('dashboard.services.create', compact('locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage_services');

        $validated = $request->validate([
            'category' => ['required', 'in:rentsumba,dive,fishing,atv,spa,kitchen'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,inactive'],
            'default_duration_min' => ['nullable', 'integer', 'min:0'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'beds24_widget_url' => ['nullable', 'url'],
            'start_location_id' => ['nullable', 'exists:locations,id'],
            'end_location_id' => ['nullable', 'exists:locations,id'],
        ]);

        $site = app(Site::class);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);

        Service::create(array_merge($validated, [
            'site_id' => $site->id,
            'slug' => $slug,
        ]));

        return Redirect::route('services.index')->with('status', 'Service created');
    }

    public function edit(Service $service): View
    {
        $this->authorize('manage_services');

        $this->ensureSiteContext($service);

        $locations = Location::orderBy('name')->get();

        return view('dashboard.services.edit', compact('service', 'locations'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $this->authorize('manage_services');

        $this->ensureSiteContext($service);

        $validated = $request->validate([
            'category' => ['required', 'in:rentsumba,dive,fishing,atv,spa,kitchen'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug,'.$service->id],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,inactive'],
            'default_duration_min' => ['nullable', 'integer', 'min:0'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'beds24_widget_url' => ['nullable', 'url'],
            'start_location_id' => ['nullable', 'exists:locations,id'],
            'end_location_id' => ['nullable', 'exists:locations,id'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);

        $service->update(array_merge($validated, [
            'slug' => $slug,
        ]));

        return Redirect::route('services.index')->with('status', 'Service updated');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->authorize('manage_services');

        $this->ensureSiteContext($service);

        $service->delete();

        return Redirect::route('services.index')->with('status', 'Service removed');
    }

    private function authorize(string $permission): void
    {
        if (! Auth::user()->can($permission)) {
            abort(403);
        }
    }

    private function ensureSiteContext(Service $service): void
    {
        $site = app(Site::class);

        if ($service->site_id !== $site->id) {
            abort(404);
        }
    }
}
