@if ($reservations->isEmpty())
    <div class="empty-state compact-empty"><p>No reservations to show yet.</p></div>
@else
    <div class="reservation-table">
        <div class="reservation-table-head"><span>DRIVER / REF</span><span>LOCATION / SPACE</span><span>TIME WINDOW</span><span>STATUS</span>@if ($adminView)<span>EST. TOTAL</span>@endif</div>
        @foreach ($reservations as $reservation)
            <a class="reservation-row" href="{{ auth()->user()->role === 'admin' || $reservation->user_id === auth()->id() ? route('reservations.show', $reservation) : route('dashboard') }}">
                <span class="table-driver"><i>{{ substr($reservation->driver->name, 0, 1) }}</i><span><strong>{{ $reservation->driver->name }}</strong><small>{{ $reservation->reference }}</small></span></span>
                <span class="table-location"><strong>{{ $reservation->parkingSpace->parkingLot->name }}</strong><small>Space {{ $reservation->parkingSpace->label }}</small></span>
                <span class="table-time">{{ $reservation->starts_at->format('M j, g:i A') }}<small>to {{ $reservation->ends_at->format('g:i A') }}</small></span>
                <span><i class="status status-{{ $reservation->status }}">{{ str_replace('_', ' ', $reservation->status) }}</i></span>
                @if ($adminView)<span class="table-amount">${{ number_format(($reservation->total_cents ?? $reservation->estimated_total_cents) / 100, 2) }}</span>@endif
            </a>
        @endforeach
    </div>
@endif
