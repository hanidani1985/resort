@php use Illuminate\Support\Facades\Storage; @endphp
<x-dashboard-layout>
    <x-slot name="title">Service booking</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Services' => 'services.index', 'active' => 'Booking detail']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">{{ $booking->service->name }}</h4>
                @can('view_billing')
                    <form action="{{ route('service-bookings.mark-paid', $booking) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-theme">Mark as paid</button>
                    </form>
                @endcan
            </div>

            <p class="mb-1"><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
            <p class="mb-1"><strong>Total:</strong> {{ number_format($booking->total_minor / 100, 2) }} {{ $booking->currency }}</p>
            <p class="mb-1"><strong>Notes:</strong> {{ $booking->notes ?? '—' }}</p>
            @if($booking->session)
                <p class="mb-1"><strong>Session:</strong> {{ optional($booking->session->starts_at)->format('Y-m-d H:i') }}</p>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Invoices</h5>
                    <ul class="list-group list-group-flush">
                        @foreach($booking->invoices as $invoice)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $invoice->number }} ({{ ucfirst($invoice->type) }})</span>
                                <span>{{ ucfirst($invoice->status) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Voucher</h5>
                    @if($booking->voucher)
                        <p><strong>Code:</strong> {{ $booking->voucher->code }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($booking->voucher->status) }}</p>
                        <p><strong>Valid until:</strong> {{ optional($booking->voucher->valid_to)->format('Y-m-d') }}</p>
                    @else
                        <p>No voucher issued.</p>
                        @can('issue_voucher')
                            <form action="{{ route('vouchers.issue', $booking) }}" method="POST">
                                @csrf
                                <button class="btn btn-theme">Issue voucher</button>
                            </form>
                        @endcan
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <h5 class="card-title">Contract</h5>
            @if($booking->contract)
                <p><strong>Status:</strong> {{ ucfirst($booking->contract->status) }}</p>
                @if($booking->contract->pdf_path)
                    <p><a href="{{ Storage::disk(config('services.contracts.storage_disk', 'local'))->url($booking->contract->pdf_path) }}" target="_blank">Download PDF</a></p>
                @endif
            @else
                <p>No contract generated.</p>
                @can('manage_contracts')
                    <form action="{{ route('contracts.generate', $booking) }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <input type="text" name="signer_name" class="form-control" placeholder="Signer name" required>
                        </div>
                        <div class="col-md-4">
                            <input type="email" name="signer_email" class="form-control" placeholder="Signer email" required>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-theme">Generate contract</button>
                        </div>
                    </form>
                @endcan
            @endif
        </div>
    </div>
</x-dashboard-layout>
