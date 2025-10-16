<x-dashboard-layout>
    <x-slot name="title">
        Users
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Users list']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                Users
                <small>
                    Manage site users
                    Add users and manage users role, user data.
                </small>
            </h1>
        </header>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Added users</h4>
            @if(Auth::user()->hasPermissionTo('user create'))
                <div class="actions actions-in-card">
                    <button data-url="{{route('users.create')}}" data-type="GET" class="btn btn-theme btn--icon-text quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Add new user"><i class="zwicon-plus"></i> Add new user</button>
                </div>
            @endif
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th class="col-1">User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Houses owned</th>
                    <th class="col-2">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    @php
                        $userRoles = $user->getRoleNames();
                        $userRole = '-';
                        if(count($userRoles) > 0): $userRole = $userRoles[0]; endif;
                    @endphp
                    <tr>
                        <td>{{$user->id}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$userRole}}</td>
                        <td>
                            @forelse($user->resorts as $resort)
                                {{$resort->name}},
                            @empty
                                -
                            @endforelse
                        </td>
                        <td class="text-right">
                            @if($userRole != 'Developer')
                                <button data-url="{{route('users.edit', $user->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit user"><i class="zwicon-edit-square-feather"></i></button>
                            @endif
                            @if(Auth::user()->hasPermissionTo('user delete'))
                                @if($userRole != 'Developer')
                                    <button data-url="{{route('users.warning', $user->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Delete user"><i class="zwicon-trash"></i></button>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No users have been created yet</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>