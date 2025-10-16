<x-dashboard-layout>
    <x-slot name="title">
        Booking Chanels
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Booking chanels list']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                Booking chanels
                <small>
                    Here you can add new booking channels and edit previously added channels.
                </small>
            </h1>
        </header>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Added chanels</h4>
            @if(Auth::user()->hasPermissionTo('bcn create'))
                <div class="actions actions-in-card">
                    <button data-url="{{route('booking-chanels.create')}}" data-type="GET" class="btn btn-theme btn--icon-text quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Add new chanel"><i class="zwicon-plus"></i> Add new chanel</button>
                </div>
            @endif
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th>Name</th>
                    <th>Comission (%)</th>
                    <th width="120">Auto Collect</th>
                    <th class="col-2">Color in calendar</th>
                    <th class="col-2">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($chanels as $item)
                    <tr>
                        <td>{{$item->name}}</td>
                        <td>{{$item->comission}}</td>
                        <td class="text-center" style="font-size: 22px">
                            @if($item->auto_collect == 1)
                                <i class="zwicon zwicon-checkmark alert-success"></i>
                            @else
                                <i class="zwicon zwicon-close alert-danger"></i>
                            @endif
                        </td>
                        <td>
                            <span class="color_prev" style="background-color: {{$item->color}}"></span>
                        </td>
                        <td class="text-right">
                            <button data-url="{{route('booking-chanels.edit', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit chanel"><i class="zwicon-edit-square-feather"></i></button>
                            @if(Auth::user()->hasPermissionTo('bcn delete'))
                                <button data-url="{{route('booking-chanels.warning', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Delete chanel"><i class="zwicon-trash"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No chanels have been added yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>