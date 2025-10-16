<x-dashboard-layout>
    <x-slot name="title">
        {{$resort->name}} reservations overwiev
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'House reservations overwiev']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                {{$resort->name}} - Reservations overwiev
                <small>
                    The list shows all reservations in the house.
                </small>
            </h1>
        </header>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Reservations</h4>
            @if(Auth::user()->hasPermissionTo('resortdata create'))
                <div class="actions actions-in-card">
                    <button data-url="{{route('reservations.create', ['id' => $resort->id])}}" data-type="GET" class="btn btn-outline-success btn-theme btn--icon-text quick-btn mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Add new reservation"><i class="zwicon-plus"></i> Add reservation</button>
                    <a href="{{route('reservations.index', ['id' => $resort->id])}}" class="btn btn-theme btn-outline-primary btn--icon-text mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Switch to calendar view"><i class="zwicon-refresh-double"></i> Calendar view</a>
                </div>
            @endif
            {{ $events->render('pagination::bootstrap-4') }}
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Channel</th>
                    <th>Price (IDR)</th>
                    <th>Tax (IDR)</th>
                    <th>Channel comm (IDR)</th>
                    <th>Managment comm (IDR)</th>
                    <th>Owner revenue (IDR)</th>
                    <th>Paid to owner</th>
                    <th>Channel paid</th>
                    <th>Check out</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($events as $event)
                    @php
                        $prices = $event->prices;
                        $priceValue = optional($prices)->price ?? $event->price ?? 0;
                        $taxValue = optional($prices)->tax ?? 0;
                        $channelValue = optional($prices)->chanel_comission ?? 0;
                        $managementValue = optional($prices)->managment_comission ?? 0;
                        $ownerProfit = optional($prices)->owner_profit ?? 0;
                        $isPaid = optional($prices)->payed;
                        $checkoutIncome = optional($event->incomes);
                    @endphp
                    <tr>
                        <td class="text-primary">#{{$event->id}}</td>
                        <td>{{substr($event->start_date, 2)}} <br> {{substr($event->end_date, 2)}}</td>
                        <td style="color: {{$event->chanel->color}}">{{$event->chanel->name}}</td>
                        <td class="text-warning">{{number_format($priceValue, 2, ',', ' ')}}</td>
                        <td>{{$resort->tax}}% = <span class="text-danger">{{number_format($taxValue, 2, ',', ' ')}}</span></td>
                        <td>{{$event->chanel->comission}}% = <span class="text-danger">{{number_format($channelValue, 2, ',', ' ')}}</span></td>
                        <td>{{$resort->comission}}% = <span class="text-danger">{{number_format($managementValue, 2, ',', ' ')}}</span></td>
                        <td class="text-success">{{number_format($ownerProfit, 2, ',', ' ')}}</td>
                        <td>
                            @if($isPaid === 0)
                                <span class="text-danger">NO</span>
                            @elseif($isPaid === 1)
                                <span class="text-success">YES</span>
                            @else
                                <span class="text-muted">n/a</span>
                            @endif
                        </td>
                        <td id="eventrow-{{$event->id}}">
                            @if($event->status == 0)
                                <span class="text-danger mr-2">NONE</span>
                            @elseif($event->status == 1)
                                <span class="text-warning">PARTIAL</span>
                            @else
                                <span class="text-success">FULL</span>
                            @endif
                        </td>
                        <td>
                            @if($event->is_checkout == 0)
                                <span class="text-danger mr-2">NO</span>
                            @else
                                <span class="text-success">YES</span>
                                @if($isPaid === 0)
                                    @if(Auth::user()->hasPermissionTo('resortdata delete'))
                                        <button data-url="{{route('reservations.checkout.warning', $event->id)}}" data-type="GET" class="btn btn-theme btn--icon btn-outline-danger quick-btn ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Delete checkout"><i class="zwicon-trash"></i></button>
                                    @endif
                                @endif
                            @endif
                        </td>
                        <td class="text-right">
                            @if($event->is_checkout == 0)
                                <button data-url="{{route('reservations.checkout.create', ['id' => $event->id])}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Guest checkout"><i class="zwicon-checkmark"></i></button>
                            @else
                                @if($checkoutIncome)
                                    <button data-url="{{route('reservations.checkout.edit', ['id' => $checkoutIncome->id])}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit guest checkout"><i class="zwicon-edit-circle"></i></button>
                                @endif
                            @endif
                            <button data-url="{{route('reservations.edit', $event->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit & view reservation"><i class="zwicon-edit-square-feather"></i></button>
                            @if($isPaid === 0)
                                <button data-url="{{route('reservations.warning', $event->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Delete reservation"><i class="zwicon-trash"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center">No reservation in the apartment</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            <div class="actions-in-card mt-3">
                {{ $events->render('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    <x-slot name="footer_extend">
        <script src="{{asset('admin/resources/js/calendar.js')}}"></script>
    </x-slot>
</x-dashboard-layout>
