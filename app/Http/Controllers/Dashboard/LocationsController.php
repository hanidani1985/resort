<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\ImageManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationsController extends Controller
{
    public function index(): View
    {
        $this->authorizePermission('manage_services');

        $locations = Location::orderBy('name')->paginate(15);

        return view('dashboard.locations.index', compact('locations'));
    }

    public function create(): View
    {
        $this->authorizePermission('manage_services');

        return view('dashboard.locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizePermission('manage_services');

        $validated = $this->validateRequest($request);

        $location = Location::create($validated);
        $location->photos_json = $this->syncGallery($location, $request);
        $location->save();

        return Redirect::route('locations.index')->with('status', 'Location created');
    }

    public function edit(Location $location): View
    {
        $this->authorizePermission('manage_services');

        return view('dashboard.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $this->authorizePermission('manage_services');

        $validated = $this->validateRequest($request, $location->id);
        $location->update($validated);
        $location->photos_json = $this->syncGallery($location, $request);
        $location->save();

        return Redirect::route('locations.edit', $location)->with('status', 'Location updated');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $this->authorize('manage_services');

        foreach ($location->photos_json ?? [] as $image) {
            ImageManager::deleteFront($image, 'locations');
        }

        $location->delete();

        return Redirect::route('locations.index')->with('status', 'Location deleted');
    }

    protected function authorizePermission(string $ability): void
    {
        if (! Auth::user()->can($ability)) {
            abort(403);
        }
    }

    private function validateRequest(Request $request, ?int $locationId = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('locations', 'slug')->ignore($locationId)],
            'type' => ['required', 'string', 'max:100'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'area' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        return $validated;
    }

    private function syncGallery(Location $location, Request $request): array
    {
        $existing = $location->photos_json ?? [];

        $deleted = json_decode($request->input('deleted_images', '[]'), true) ?: [];
        foreach ($deleted as $image) {
            ImageManager::deleteFront($image, 'locations');
        }
        $existing = array_values(array_diff($existing, $deleted));

        $uploaded = json_decode($request->input('gallery_images', '[]'), true) ?: [];
        foreach ($uploaded as $tempPath) {
            $fileName = ImageManager::moveFromTemp($tempPath, 'locations');
            $existing[] = $fileName;
            ImageManager::deleteTemp($fileName);
        }

        return array_values(array_unique($existing));
    }
}
