<x-dashboard-layout>
    <x-slot name="title">
        Roles
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Roles list']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                Roles
                <small>Manage site roles</small>
            </h1>
        </header>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Added roles</h4>
            @if(Auth::user()->hasPermissionTo('role create'))
                <div class="actions actions-in-card">
                    <button data-url="{{route('roles.create')}}" data-type="GET" class="btn btn-theme btn--icon-text quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Add new role"><i class="zwicon-plus"></i> Add new role</button>
                </div>
            @endif
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th class="col-2">Role name</th>
                    <th>Permissions</th>
                    <th class="col-2">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($roles as $item)
                    <tr>
                        <td>{{$item->name}}</td>
                        <td>
                            @forelse($item->permissions as $permission)
                                {{$permission->name}},
                            @empty
                            @endforelse
                        </td>
                        <td class="text-right">
                            <button data-url="{{route('roles.show', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit role"><i class="zwicon-edit-circle"></i></button>
                            <button data-url="{{route('roles.edit', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit permissions"><i class="zwicon-edit-square-feather"></i></button>
                            @if(Auth::user()->hasPermissionTo('role delete'))
                                <button data-url="{{route('roles.warning', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Delete role"><i class="zwicon-trash"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No roles have been created yet</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>