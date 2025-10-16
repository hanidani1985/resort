<x-dashboard-layout>
    <x-slot name="title">Locations</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Locations']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                Locations
                <small>Manage pickup and drop-off locations for services.</small>
            </h1>
        </header>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Existing locations</h4>
                <a href="{{ route('locations.create') }}" class="btn btn-theme btn--icon-text"><i class="zwicon-plus"></i> New location</a>
            </div>

            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Area</th>
                    <th>Coordinates</th>
                    <th class="col-2">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($locations as $location)
                    <tr>
                        <td>{{ $location->name }}</td>
                        <td class="text-capitalize">{{ $location->type }}</td>
                        <td>{{ $location->area ?? '—' }}</td>
                        <td>
                            @if($location->lat && $location->lng)
                                {{ $location->lat }}, {{ $location->lng }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('locations.edit', $location) }}" class="btn btn-theme btn--icon" data-toggle="tooltip" title="Edit"><i class="zwicon-edit-square-feather"></i></a>
                            <form action="{{ route('locations.destroy', $location) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this location?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn--icon" data-toggle="tooltip" title="Delete"><i class="zwicon-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No locations yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $locations->links() }}
            </div>
        </div>
    </div>
</x-dashboard-layout>
