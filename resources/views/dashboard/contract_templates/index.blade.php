<x-dashboard-layout>
    <x-slot name="title">Contract templates</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Contract templates']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Templates</h4>
            <a href="{{ route('contract-templates.create') }}" class="btn btn-theme btn--icon-text"><i class="zwicon-plus"></i> New template</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>Name</th>
                        <th>Scope</th>
                        <th>Assigned</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="col-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates as $template)
                        <tr>
                            <td>{{ $template->name }}</td>
                            <td class="text-capitalize">{{ $template->scope }}</td>
                            <td>
                                @if($template->scope === 'site')
                                    {{ $template->site->name ?? 'Site removed' }}
                                @elseif($template->scope === 'service')
                                    {{ $template->service->name ?? 'Service removed' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ ucfirst($template->status) }}</td>
                            <td>{{ optional($template->updated_at)->format('Y-m-d H:i') }}</td>
                            <td class="text-right">
                                <a href="{{ route('contract-templates.edit', $template) }}" class="btn btn-theme btn--icon" data-toggle="tooltip" title="Edit"><i class="zwicon-edit-square-feather"></i></a>
                                <form action="{{ route('contract-templates.destroy', $template) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this template?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn--icon" data-toggle="tooltip" title="Delete"><i class="zwicon-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No templates yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $templates->links() }}
        </div>
    </div>
</x-dashboard-layout>
