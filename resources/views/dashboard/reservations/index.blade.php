<x-dashboard-layout>
    <x-slot name="title">
        {{$resort->name}} reservations overwiev
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'House reservations overwiev']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

        <div class="card">
            <header class="content__title content__title--calendar">
                <h1>
                    <span class="text-primary">{{$resort->name}} - Reservations overwiev</span><br>
                    <br>
                    <span id="calendar-title">Calendar</span>
                    <small>The calendar shows all reservations for the selected month in the house.</small>
                </h1>


                <div class="actions actions--calendar">
                    @if(Auth::user()->hasPermissionTo('resortdata create'))
                        <button data-url="{{route('reservations.create', ['id' => $resort->id])}}" data-type="GET" class="btn btn-theme btn-outline-success btn--icon-text quick-btn mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Add new reservation"><i class="zwicon-plus"></i> Add reservation</button>
                        <a href="{{route('reservations.index-list', ['id' => $resort->id])}}" class="btn btn-theme btn-outline-primary btn--icon-text mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Switch to list view"><i class="zwicon-refresh-double"></i> List view</a>
                    @endif
                </div>
            </header>
        </div>

    <div class="card pt-3 pl-2 mt-0 mb-1">
        <input type="hidden" id="resortId" value="{{$resort->id}}">
        <ul class="list-unstyled d-flex">
            @foreach($chanels as $chanel)
                <li class="mr-4">
                    <span class="color_prev2" style="background-color: {{$chanel->color}}"></span> {{$chanel->name}}
                </li>
            @endforeach
        </ul>
        <div class="actions actions--calendar">
            <a href="" data-toggle="tooltip" title="Previous Month" class="actions__item" data-calendar-view="prev"><i class="zwicon-arrow-square-left"></i></a>
            <a href="" data-toggle="tooltip" title="Today" class="actions__item" data-calendar-view="today"><i class="zwicon-arrow-square-down"></i></a>
            <a href="" data-toggle="tooltip" title="Next Month" class="actions__item" data-calendar-view="next"><i class="zwicon-arrow-square-right"></i></a>
        </div>
    </div>

    <div id="apartment-calendar" class="calendar card"></div>

    <x-slot name="footer_extend">
        <script src="{{asset('admin/resources/js/calendar.js')}}"></script>
    </x-slot>
</x-dashboard-layout>
