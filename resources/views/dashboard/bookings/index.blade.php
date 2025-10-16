<x-dashboard-layout>
    <x-slot name="title">Unified bookings</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Unified bookings']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <div class="card-body pb-1">
            <form method="GET" class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Type</label>
                        <select name="type" class="form-control">
                            <option value="">All</option>
                            <option value="room" @selected(request('type') === 'room')>Room</option>
                            <option value="service" @selected(request('type') === 'service')>Service</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">All</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmed</option>
                            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                            <option value="0" @selected(request('status') === '0')>Draft / Unpaid</option>
                            <option value="1" @selected(request('status') === '1')>Confirmed (rooms)</option>
                            <option value="2" @selected(request('status') === '2')>Auto-collected (rooms)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>House</label>
                        <select name="house_id" class="form-control">
                            <option value="">All</option>
                            @foreach($houses as $house)
                                <option value="{{ $house->id }}" @selected(request('house_id') == $house->id)>{{ $house->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Site</label>
                        <select name="site_id" class="form-control">
                            <option value="">All</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->id }}" @selected(request('site_id') == $site->id)>{{ $site->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>From</label>
                        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>To</label>
                        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                    </div>
                </div>
                <div class="col-12 text-right">
                    <button class="btn btn-theme">Filter</button>
                    <a href="{{ route('bookings.index', ['view' => 'calendar']) }}" class="btn btn-outline-primary ml-2">Calendar view</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Bookings</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Site / House</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            @if(!request('type') || request('type') === $booking['type'])
                                <tr>
                                    <td class="text-capitalize">{{ $booking['type'] }}</td>
                                    <td>{{ $booking['name'] }}</td>
                                    <td>{{ $booking['site'] ?? $booking['meta']['channel'] ?? '—' }}</td>
                                    <td>{{ optional($booking['start_at'])->__toString() }}</td>
                                    <td>{{ optional($booking['end_at'])->__toString() }}</td>
                                    <td>{{ ucfirst($booking['status']) }}</td>
                                    <td>
                                        @if($booking['total_minor'])
                                            {{ number_format($booking['total_minor'] / 100, 2) }} {{ $booking['currency'] }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $booking['notes'] ?? '—' }}</td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-dashboard-layout>
