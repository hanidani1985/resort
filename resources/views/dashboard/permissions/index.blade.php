<x-dashboard-layout>
    <x-slot name="title">
        Permissions
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Permissions list']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                Permissions
                <small>Manage site permissions</small>
            </h1>
        </header>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Added permissions</h4>
            @if(Auth::user()->hasPermissionTo('permission create'))
                <div class="actions actions-in-card">
                    <button data-url="{{route('permissions.create')}}" data-type="GET" class="btn btn-theme btn--icon-text quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Add new permission"><i class="zwicon-plus"></i> Add new permission</button>
                </div>
            @endif
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th>Permission name</th>
                    <th class="col-2">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($permissions as $item)
                    <tr>
                        <td>{{$item->name}}</td>
                        <td class="text-right">
                            <button data-url="{{route('permissions.edit', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit permission"><i class="zwicon-edit-circle"></i></button>
                            @if(Auth::user()->hasPermissionTo('permission delete'))
                                <button data-url="{{route('permissions.warning', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon delete-btn" data-toggle="tooltip" data-placement="top" data-original-title="Delete permission"><i class="zwicon-trash"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center">No permissions have been created yet</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>