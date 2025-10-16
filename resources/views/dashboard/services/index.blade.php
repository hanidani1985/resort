<x-dashboard-layout>
    <x-slot name="title">
        Services
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Services']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                Services
                <small>Manage multisite services such as rentals and excursions.</small>
            </h1>
        </header>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Configured services</h4>
            <div class="actions actions-in-card">
                <a href="{{ route('services.create') }}" class="btn btn-theme btn--icon-text"><i class="zwicon-plus"></i> New service</a>
            </div>

            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Capacity</th>
                    <th class="col-2">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td class="text-capitalize">{{ $service->category }}</td>
                        <td>{{ ucfirst($service->status) }}</td>
                        <td>{{ $service->capacity ?? 'N/A' }}</td>
                        <td class="text-right">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-theme btn--icon" data-toggle="tooltip" title="Edit service"><i class="zwicon-edit-square-feather"></i></a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn--icon" data-toggle="tooltip" title="Delete service"><i class="zwicon-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No services configured yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</x-dashboard-layout>
