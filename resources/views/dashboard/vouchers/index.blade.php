<x-dashboard-layout>
    <x-slot name="title">Vouchers</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Vouchers']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="form-row">
                <div class="form-group col-md-3">
                    <label for="voucherStatus">Status</label>
                    <select name="status" id="voucherStatus" class="form-control">
                        <option value="">All</option>
                        @foreach(['issued', 'redeemed', 'expired', 'void'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected(request('status') === $statusOption)>{{ ucfirst($statusOption) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="voucherCode">Code</label>
                    <input type="text" id="voucherCode" name="code" value="{{ request('code') }}" class="form-control" placeholder="Search code">
                </div>
                <div class="form-group col-md-3">
                    <label>&nbsp;</label>
                    <div>
                        <button class="btn btn-theme">Filter</button>
                        <a href="{{ route('vouchers.index') }}" class="btn btn-outline-secondary ml-2">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Booking</th>
                        <th>Service</th>
                        <th>Site</th>
                        <th>Valid from</th>
                        <th>Valid to</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $voucher)
                        <tr>
                            <td>{{ $voucher->code }}</td>
                            <td>{{ ucfirst($voucher->status) }}</td>
                            <td>
                                @if($voucher->booking)
                                    <a href="{{ route('service-bookings.show', $voucher->booking) }}" class="text-theme">Booking #{{ $voucher->booking->id }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ optional($voucher->booking->service)->name ?? '—' }}</td>
                            <td>{{ optional(optional($voucher->booking->service)->site)->name ?? '—' }}</td>
                            <td>{{ optional($voucher->valid_from)->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ optional($voucher->valid_to)->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ optional($voucher->updated_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No vouchers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $vouchers->appends(request()->query())->links() }}
        </div>
    </div>
</x-dashboard-layout>
