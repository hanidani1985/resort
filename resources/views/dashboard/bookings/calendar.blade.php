<x-dashboard-layout>
    <x-slot name="title">Unified bookings calendar</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Unified bookings' => 'bookings.index', 'active' => 'Calendar']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card mb-3">
        <div class="card-body">
            <form class="form-row" id="calendar-filters">
                <div class="form-group col-md-3">
                    <label for="calendarHouseSelect">House</label>
                    <select class="form-control" id="calendarHouseSelect" name="house_id">
                        <option value="">All houses</option>
                        @foreach($houses as $house)
                            <option value="{{ $house->id }}">{{ $house->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="calendarSiteSelect">Site</label>
                    <select class="form-control" id="calendarSiteSelect" name="site_id">
                        <option value="">All sites</option>
                        @foreach($sites as $site)
                            <option value="{{ $site->id }}">{{ $site->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="calendarServiceSelect">Service</label>
                    <select class="form-control" id="calendarServiceSelect" name="service_id">
                        <option value="">Any service</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" data-site="{{ $service->site_id }}" data-duration="{{ $service->default_duration_min ?? 60 }}" data-currency="USD">{{ $service->name }} @if($service->site) ({{ $service->site->name }}) @endif</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3 d-flex align-items-end justify-content-end">
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary mr-2">List view</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="btn-group" role="group">
                    <button class="btn btn-theme btn-sm" data-calendar-action="prev"><i class="zwicon-arrow-left"></i></button>
                    <button class="btn btn-theme btn-sm" data-calendar-action="today">Today</button>
                    <button class="btn btn-theme btn-sm" data-calendar-action="next"><i class="zwicon-arrow-right"></i></button>
                </div>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-secondary btn-sm" data-calendar-action="view-month">Month</button>
                    <button class="btn btn-outline-secondary btn-sm" data-calendar-action="view-week">Week</button>
                    <button class="btn btn-outline-secondary btn-sm" data-calendar-action="view-day">Day</button>
                </div>
                <h4 id="unified-calendar-title" class="mb-0">Calendar</h4>
                <div></div>
            </div>
            <div id="unified-calendar"></div>
        </div>
    </div>

    <div class="modal fade" id="bookingTypeModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create booking</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Select what type of booking you want to create for <span id="bookingTypeDate" class="font-weight-bold"></span>.</p>
                    <div class="d-flex justify-content-around">
                        <button type="button" class="btn btn-theme" id="bookingTypeRoom">Room booking</button>
                        <button type="button" class="btn btn-theme" id="bookingTypeService">Service booking</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="serviceBookingModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New service booking</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="serviceBookingForm" method="POST" action="{{ route('service-bookings.store') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="calendar_date" id="serviceBookingDate">
                        <div class="form-group">
                            <label for="serviceBookingService">Service</label>
                            <select class="form-control" name="service_id" id="serviceBookingService" required>
                                <option value="">Select service</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" data-site="{{ $service->site_id }}" data-duration="{{ $service->default_duration_min ?? 60 }}" data-currency="USD">{{ $service->name }} @if($service->site) ({{ $service->site->name }}) @endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="serviceBookingSession">Session start</label>
                            <input type="datetime-local" class="form-control" name="session_starts_at" id="serviceBookingSession" required>
                            <small class="form-text text-muted">Adjusted end time: <span id="serviceBookingEndDisplay">-</span></small>
                        </div>
                        <div class="form-group">
                            <label for="serviceBookingCurrency">Currency</label>
                            <input type="text" class="form-control" name="currency" id="serviceBookingCurrency" value="USD" required>
                        </div>
                        <div class="form-group">
                            <label for="serviceBookingTotal">Total (minor units)</label>
                            <input type="number" class="form-control" name="total_minor" id="serviceBookingTotal" placeholder="e.g. 15000" required>
                        </div>
                        <div class="form-group">
                            <label for="serviceBookingNotes">Notes</label>
                            <textarea class="form-control" name="notes" id="serviceBookingNotes" rows="3"></textarea>
                        </div>
                        <input type="hidden" name="date" id="serviceBookingDateHidden">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-theme">Create booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="serviceBookingDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" id="serviceBookingDetailContent">
            </div>
        </div>
    </div>

    <x-slot name="footer_extend">
        <link rel="stylesheet" href="{{ asset('admin/resources/vendors/fullcalendar/core/main.css') }}">
        <link rel="stylesheet" href="{{ asset('admin/resources/vendors/fullcalendar/daygrid/main.css') }}">
        <link rel="stylesheet" href="{{ asset('admin/resources/vendors/fullcalendar/timegrid/main.css') }}">
        <script src="{{ asset('admin/resources/vendors/fullcalendar/core/main.js') }}"></script>
        <script src="{{ asset('admin/resources/vendors/fullcalendar/interaction/main.js') }}"></script>
        <script src="{{ asset('admin/resources/vendors/fullcalendar/daygrid/main.js') }}"></script>
        <script src="{{ asset('admin/resources/vendors/fullcalendar/timegrid/main.js') }}"></script>
        <script src="{{ asset('admin/resources/js/unified-bookings-calendar.js') }}"></script>
    </x-slot>
</x-dashboard-layout>
