<div class="modal-header">
    <h5 class="modal-title">Service booking #{{ $booking->id }}</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <dl class="row">
        <dt class="col-sm-4">Service</dt>
        <dd class="col-sm-8">{{ $booking->service->name ?? '—' }}</dd>

        <dt class="col-sm-4">Site</dt>
        <dd class="col-sm-8">{{ optional($booking->service->site)->name ?? '—' }}</dd>

        <dt class="col-sm-4">Session</dt>
        <dd class="col-sm-8">
            @if($booking->session)
                {{ optional($booking->session->starts_at)->format('Y-m-d H:i') }} —
                {{ optional($booking->session->ends_at)->format('Y-m-d H:i') }}
            @else
                Not scheduled
            @endif
        </dd>

        <dt class="col-sm-4">Status</dt>
        <dd class="col-sm-8 text-capitalize">{{ $booking->status }}</dd>

        <dt class="col-sm-4">Total</dt>
        <dd class="col-sm-8">{{ number_format($booking->total_minor / 100, 2) }} {{ $booking->currency }}</dd>

        <dt class="col-sm-4">Notes</dt>
        <dd class="col-sm-8">{{ $booking->notes ?: '—' }}</dd>

        <dt class="col-sm-4">Voucher</dt>
        <dd class="col-sm-8">
            @if($booking->voucher)
                Code: {{ $booking->voucher->code }} ({{ ucfirst($booking->voucher->status) }})
            @else
                —
            @endif
        </dd>

        <dt class="col-sm-4">Contract</dt>
        <dd class="col-sm-8">
            @if($booking->contract)
                {{ ucfirst($booking->contract->status) }}
            @else
                —
            @endif
        </dd>
    </dl>
</div>
<div class="modal-footer">
    <a href="{{ route('service-bookings.show', $booking) }}" class="btn btn-theme" target="_blank">Open details</a>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>
