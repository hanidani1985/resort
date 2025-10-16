<x-dashboard-layout>
    <x-slot name="title">
        Home
    </x-slot>
    @php
        $rows = $resorts->chunk(4);
    @endphp
    @forelse($rows as $items)
        <div class="row">
            @foreach($items as $item)
                <div class="col-md-3">
                    <div class="card mt-2 text-center">
                        <div class="card-header">
                            <h1>{{$item->number}}</h1>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title">{{$item->name}}</h4>
                        </div>
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <a href="{{route('reservations.index', ['id' => $item->id])}}" class="btn btn-primary">Go To Calendar <i class="zwicon-arrow-right"></i></a>
                                </div>
                                <div class="col-md-6 text-right">
                                    <a href="{{route('reservations.index-list', ['id' => $item->id])}}" class="btn btn-primary">Go To List <i class="zwicon-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
    @endforelse
</x-dashboard-layout>
