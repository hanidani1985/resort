<aside class="sidebar">
    <div class="scrollbar">
        <div class="user">
            <div class="user__info" data-toggle="dropdown">
                <img class="user__img" src="{{asset('admin/resources/img/profile-pic.jpg')}}" alt="">
                <div>
                    <div class="user__name">{{auth()->user()->name}}</div>
                    <div class="user__email">{{auth()->user()->email}}</div>
                </div>
            </div>

            <div class="dropdown-menu dropdown-menu--invert">
                <!--<a class="dropdown-item text-danger" href="#">Profil settings</a>-->
                <a data-url="{{route('get-password-change')}}" class="dropdown-item quick-btn" href="#">Password change</a>
                <a class="dropdown-item" href="{{route('logout')}}">Logout</a>
            </div>
        </div>

        <ul class="navigation">
            <li class="{{ Request::segment(2) === null ? 'navigation__active' : 'navigation' }}">
                <a href="{{route('dashboard')}}">
                    <i class="zwicon-home"></i> Home
                </a>
            </li>
            @if(Auth::user()->hasAnyPermission(['role create', 'role view', 'role edit', 'role delete']))
                <li class="{{ Request::segment(2) === 'roles' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{route('roles.index')}}">
                        <i class="zwicon-user-flow"></i> Roles
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasAnyPermission(['permission create', 'permission view', 'permission edit', 'permission delete']))
                <li class="{{ Request::segment(2) === 'permissions' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{route('permissions.index')}}">
                        <i class="zwicon-user-flow"></i> Permissions
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasAnyPermission(['user create', 'user view', 'user edit', 'user delete']))
                <li class="{{ Request::segment(2) === 'users' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{route('users.index')}}">
                        <i class="zwicon-users"></i> Users
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasAnyPermission(['resort create', 'resort view', 'resort edit', 'resort delete']))
                <li class="{{ in_array(Request::segment(2), ['houses', 'housedata']) ? 'navigation__active' : 'navigation' }}">
                    <a href="{{route('houses.index')}}">
                        <i class="zwicon-store"></i> Houses
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasAnyPermission(['bcn create', 'bcn view', 'bcn edit', 'bcn delete']))
                <li class="{{ Request::segment(2) === 'booking-chanels' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{route('booking-chanels.index')}}">
                        <i class="zwicon-book"></i> Booking chanels
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasAnyPermission(['manage_services', 'edit_service_prices']))
                <li class="{{ Request::segment(2) === 'services' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{route('services.index')}}">
                        <i class="zwicon-airplay"></i> Services
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasPermissionTo('manage_services'))
                <li class="{{ Request::segment(2) === 'locations' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{ route('locations.index') }}">
                        <i class="zwicon-map"></i> Locations
                    </a>
                </li>
            @endif
            @if(Auth::user()->can('manage_contracts'))
                <li class="{{ Request::segment(2) === 'contract-templates' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{ route('contract-templates.index') }}">
                        <i class="zwicon-file-text"></i> Contract templates
                    </a>
                </li>
            @endif
            @if(Auth::user()->can('view_billing'))
                <li class="{{ Request::segment(2) === 'vouchers' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{ route('vouchers.index') }}">
                        <i class="zwicon-ticket"></i> Vouchers
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasPermissionTo('view_unified_bookings'))
                <li class="{{ Request::segment(2) === 'bookings' ? 'navigation__active' : 'navigation' }}">
                    <a href="{{ route('bookings.index') }}">
                        <i class="zwicon-calendar"></i> Unified bookings
                    </a>
                </li>
            @endif
            <li><hr /></li>
            <li class="text-warning">Houses <i class="zwicon-arrow-down"></i></li>
            <li><hr /></li>
            @if(Auth::user()->hasAnyPermission(['resortdata create']))
                @php
                    $resorts = \App\Models\Resorts::orderBy('name', 'ASC')->get();
                @endphp
            @else
                @php
                    $user = \App\Models\User::whereId(Auth::user()->id)->with('resorts')->first();
                    $resorts = $user->resorts;
                @endphp
            @endif
            @forelse($resorts as $resort)
                <li class="navigation__sub">
                    <a href="" class="text-primary"><i class="zwicon-store"></i> {{$resort->name}} <i class="zwicon-arrow-down"></i></a>
                    <ul style="display: @if(Request::segment(2) == 'reservations' && Request::segment(3) == $resort->id || Request::segment(2) == 'resortdata' && Request::segment(3) == $resort->id || Request::segment(2) == 'reservations' && Request::segment(4) == $resort->id) block @else none @endif;">
                        <li class="@if(Request::segment(2) == 'reservations' && Request::segment(3) == $resort->id || Request::segment(2) == 'reservations' && Request::segment(4) == $resort->id) navigation__active @else navigation @endif">
                            <a href="{{route('reservations.index', ['id' => $resort->id])}}">
                                <i class="zwicon-home"></i> Reservations overview
                            </a>
                        </li>
                        <li class="@if(Request::segment(2) == 'resortdata' && Request::segment(3) == $resort->id) navigation__active @else navigation @endif">
                            <a href="{{route('resortdata.show', ['id' => $resort->id])}}">
                                <i class="zwicon-money-stack"></i> Financial overview
                            </a>
                        </li>
                    </ul>
                </li>
            @empty
            @endforelse
        </ul>
    </div>
</aside>
