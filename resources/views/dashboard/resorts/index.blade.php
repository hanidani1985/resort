<x-dashboard-layout>
    <x-slot name="title">
        Houses
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Houses list']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                Houses
                <small>
                    On this interface, you can manage the houses. You can create, modify, and delete them. This is also where you can set which owner has access to each house.
                </small>
            </h1>
        </header>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Added houses</h4>
            @if(Auth::user()->hasPermissionTo('resort create'))
                <div class="actions actions-in-card">
                    <button data-url="{{route('houses.create')}}" data-type="GET" class="btn btn-theme btn--icon-text quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Add new house"><i class="zwicon-plus"></i> Add new house</button>
                </div>
            @endif
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th width="80">House num</th>
                    <th>House name</th>
                    <th>Url</th>
                    <th>Owner</th>
                    <th>Tax (%)</th>
                    <th>Comission (%)</th>
                    <th>Trashold (IDR)</th>
                    <th class="col-2">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($resorts as $item)
                    <tr>
                        <td>{{$item->number}}</td>
                        <td>{{$item->name}}</td>
                        <td>{{$item->dataSheet->url}}</td>
                        <td>
                            @if($item->owner_id != 0)
                                {{$item->owner->name}}
                            @else
                                Not selected...
                            @endif
                        </td>
                        <td>{{$item->tax}}</td>
                        <td>{{$item->comission}}</td>
                        <td>{{number_format($item->trashold, 2, ',', ' ')}}</td>
                        <td class="text-right">
                            <a href="{{route('front.houses.get', $item->dataSheet->url)}}" target="_blank" class="btn btn-theme btn--icon" data-toggle="tooltip" data-placement="top" data-original-title="Wiev house front page"><i class="zwicon-eye"></i></a>
                            @if(Auth::user()->hasPermissionTo('resort edit'))
                                <a href="{{route('housedata.edit', $item->dataSheet->id)}}" class="btn btn-theme btn--icon" data-toggle="tooltip" data-placement="top" data-original-title="Edit house data"><i class="zwicon-edit-pencil"></i></a>
                                <button data-url="{{route('houses.edit', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit house"><i class="zwicon-edit-square-feather"></i></button>
                            @endif
                            @if(Auth::user()->hasPermissionTo('resort delete'))
                                <button data-url="{{route('houses.warning', $item->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Delete house"><i class="zwicon-trash"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No house have been added yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>