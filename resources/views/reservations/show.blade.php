@extends('layouts.app')

@section('title', 'Reservation '.$reservation->reference.' | Parkside')

@section('content')
    <section class="pass-page page-wrap">
        <a class="back-link" href="{{ route('dashboard') }}">← WORKSPACE</a>
        <div class="pass-heading"><div><p class="eyebrow">RESERVATION / {{ $reservation->reference }}</p><h1>Your pass is ready.</h1><p>Keep this page handy when you arrive. Staff will scan your code at the gate.</p></div><i class="status status-{{ $reservation->status }}">{{ str_replace('_', ' ', $reservation->status) }}</i></div>
        <div class="pass-layout">
            <article class="pass-ticket">
                <div class="ticket-top"><span>PARKSIDE / DRIVER PASS</span><span>NO. {{ $reservation->reference }}</span></div>
                <div class="ticket-location"><p class="eyebrow">YOUR RESERVED SPACE</p><h2>{{ $reservation->parkingSpace->label }}</h2><strong>{{ $reservation->parkingSpace->parkingLot->name }}</strong><span>{{ $reservation->parkingSpace->parkingLot->address }}</span></div>
                <div class="ticket-time"><div><span>ARRIVAL</span><strong>{{ $reservation->starts_at->format('D, M j') }}</strong><small>{{ $reservation->starts_at->format('g:i A') }}</small></div><i>→</i><div><span>DEPARTURE</span><strong>{{ $reservation->ends_at->format('D, M j') }}</strong><small>{{ $reservation->ends_at->format('g:i A') }}</small></div></div>
                <div class="ticket-bottom"><span>ESTIMATED TOTAL</span><strong>${{ number_format(($reservation->total_cents ?? $reservation->estimated_total_cents) / 100, 2) }}</strong></div>
            </article>
            <aside class="qr-panel">
                @if ($reservation->status === 'reserved' || $reservation->status === 'checked_in')
                    <p class="eyebrow">{{ $reservation->status === 'checked_in' ? 'YOU ARE CHECKED IN' : 'SHOW THIS AT THE GATE' }}</p>
                    <div class="qr-frame"><canvas id="reservation-qr" data-qr-value="{{ $reservation->qr_token }}" aria-label="QR pass for reservation {{ $reservation->reference }}"></canvas></div>
                    <p class="qr-status" data-qr-status="reservation-qr">Preparing your QR pass…</p>
                    <details class="manual-code"><summary>Can't scan? Use the pass code</summary><code>{{ $reservation->qr_token }}</code><button type="button" data-copy-value="{{ $reservation->qr_token }}" data-copy-status="#copy-status">Copy code</button><small id="copy-status" role="status"></small></details>
                @else
                    <div class="pass-complete-mark">{{ $reservation->status === 'cancelled' ? '×' : '✓' }}</div>
                    <p class="eyebrow">{{ $reservation->status === 'cancelled' ? 'RESERVATION CANCELLED' : 'JOURNEY COMPLETE' }}</p>
                    <h2>{{ $reservation->status === 'cancelled' ? 'This pass is no longer active.' : 'Thanks for parking with us.' }}</h2>
                    @if ($reservation->checked_in_at)<p class="check-times">Arrived {{ $reservation->checked_in_at->format('g:i A') }}@if ($reservation->checked_out_at)<br>Departed {{ $reservation->checked_out_at->format('g:i A') }}@endif</p>@endif
                @endif
                @if ($reservation->status === 'reserved' && auth()->user()->role === 'driver')
                    <form method="POST" action="{{ route('reservations.cancel', $reservation) }}" class="cancel-form" onsubmit="return confirm('Cancel this reservation?')">@csrf @method('DELETE')<button type="submit">Cancel reservation</button></form>
                @endif
                <a class="pass-back" href="{{ route('dashboard') }}">Back to my reservations</a>
            </aside>
        </div>
    </section>
@endsection
