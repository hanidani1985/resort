<x-dashboard-layout>
    <x-slot name="title">
        {{$resort->name}} - Financial overview
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Financial overview']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <header class="content__title">
            <h1>
                "{{$resort->name}}" - financial overview
                <small>
                    On this interface, you can review the current financial report of the selected house.<br>
                    Additionally, you can initiate a financial payment request from this platform.
                </small>
            </h1>
        </header>
        @if(Auth::user()->hasPermissionTo('resortdata create'))
            <div class="actions actions-in-card">
                <button data-url="{{route('resortdata.create', ['id' => $resort->id])}}" data-type="GET" class="btn btn-theme btn--icon-text quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Add expense"><i class="zwicon-plus"></i> Add expense</button>
            </div>
        @endif
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-dark">
                        <tr>
                            <th colspan="4">
                                <h3 class="text-primary">Overview of Income and Expenses</h3>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th class="">Date</th>
                                <th class="">Designation</th>
                                <th class="text-center">Amount (IDR)</th>
                                <th class="text-center">Partial Amount (IDR)</th>
                            </tr>
                            @php $total = $reservPrices['income']; @endphp
                            @if($reservPrices['start'] == 0)
                                <tr>
                                    <td colspan="4" class="text-warning text-center">No data available</td>
                                </tr>
                            @else
                                <tr>
                                    <td class="">{{str_replace('-', '.', $reservPrices['start'])}} -</td>
                                    <td class="">Amount of bookings</td>
                                    <td class="text-center text-success">{{number_format($reservPrices['income'], 2, ',', ' ')}}</td>
                                    <td class="text-center text-success">
                                        {{number_format($total, 2, ',', ' ')}}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="">{{str_replace('-', '.', $reservPrices['start'])}} -</td>
                                    <td class="">Total tax</td>
                                    <td class="text-center text-danger">- {{number_format($reservPrices['tax'], 2, ',', ' ')}}</td>
                                    <td class="text-center text-success">
                                        @php $total -= $reservPrices['tax']; @endphp
                                        {{number_format($total, 2, ',', ' ')}}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="">{{str_replace('-', '.', $reservPrices['start'])}} -</td>
                                    <td class="">Booking channel commission</td>
                                    <td class="text-center text-danger">- {{number_format($reservPrices['chn_comm'], 2, ',', ' ')}}</td>
                                    <td class="text-center text-success">
                                        @php $total -= $reservPrices['chn_comm']; @endphp
                                        {{number_format($total, 2, ',', ' ')}}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="">{{str_replace('-', '.', $reservPrices['start'])}} -</td>
                                    <td class="">Managment commission</td>
                                    <td class="text-center text-danger">- {{number_format($reservPrices['mng_comm'], 2, ',', ' ')}}</td>
                                    <td class="text-center text-success">
                                        @php $total -= $reservPrices['mng_comm']; @endphp
                                        {{number_format($total, 2, ',', ' ')}}
                                    </td>
                                </tr>
                            @endif
                                <tr>
                                    <th colspan="4" class=""><h5 class="text-warning">Other expenses</h5></th>
                                </tr>
                                <tr>
                                    <th>
                                        @if(Auth::user()->hasPermissionTo('resortdata edit'))
                                            Actions
                                        @endif
                                    </th>
                                    <th class="">Designation</th>
                                    <th class="text-center">Amount (IDR)</th>
                                    <th class="text-center">Partial Amount (IDR)</th>
                                </tr>
                                @forelse($expenses as $expense)
                                    <tr>
                                        <td>
                                            @if(Auth::user()->hasPermissionTo('resortdata delete'))
                                                    <button data-url="{{route('resortdata.warning', $expense->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Delete expense"><i class="zwicon-trash"></i></button>
                                            @endif
                                            @if(Auth::user()->hasPermissionTo('resortdata edit'))
                                                <button data-url="{{route('resortdata.edit', $expense->id)}}" data-type="GET" class="btn btn-theme btn--icon quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Edit & expense"><i class="zwicon-edit-square-feather"></i></button>
                                            @endif
                                        </td>
                                        <td class="">{{$expense->name}}</td>
                                        <td class="text-center text-danger">- {{number_format($expense->price, 2, ',', ' ')}}</td>
                                        <td class="text-center text-success">
                                            @php $total -= $expense->price; @endphp
                                            {{number_format($total, 2, ',', ' ')}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-warning text-center">No expenses added in this period</td>
                                    </tr>
                                @endforelse
                                @if(Auth::user()->hasPermissionTo('resortdata create'))
                                    <tr>
                                        <td colspan="4" class="text-left">
                                            <button data-url="{{route('resortdata.create', ['id' => $resort->id])}}" data-type="GET" class="btn btn-theme btn--icon-text quick-btn" data-toggle="tooltip" data-placement="top" data-original-title="Add expense"><i class="zwicon-plus"></i> Add expense</button>
                                        </td>
                                    </tr>
                                @endif
                                <tr class="@if($total > 0) bg-success @else bg-warning @endif">
                                    <th colspan="3" class="text-white"><h3>Balance</h3></th>
                                    <th class="text-white text-center"><h3>{{number_format($total, 2, ',', ' ')}}</h3></th>
                                </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-dark">
                        <tr>
                            <th colspan="5">
                                <h3 class="text-success">Claimable Payment</h3>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


</x-dashboard-layout>