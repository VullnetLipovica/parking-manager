@extends('layouts.app')

@section('title', 'Reserve a space | Parkside')

@section('content')
    <section class="booking-page page-wrap">
        <a class="back-link" href="{{ route('dashboard') }}">← WORKSPACE</a>
        <div class="booking-heading"><div><p class="eyebrow">BOOK AHEAD / ARRIVE EASY</p><h1>Find your space.</h1><p>Pick a location and time window. We'll show you the spaces that are free for your whole visit.</p></div><div class="booking-step"><span>01</span><i></i><span>02</span><i></i><span>03</span></div></div>
        <div class="booking-layout">
            <section class="booking-main">
                <form method="GET" action="{{ route('reservations.create') }}" class="availability-form">
                    <div class="form-section-label"><span>01</span><strong>When are you parking?</strong></div>
                    <div class="time-fields">
                        <label>Arrival<input type="datetime-local" name="starts_at" min="{{ now()->addMinutes(15)->format('Y-m-d\TH:i') }}" value="{{ $startsAt->format('Y-m-d\TH:i') }}" required></label>
                        <label>Departure<input type="datetime-local" name="ends_at" min="{{ $startsAt->copy()->addMinutes(30)->format('Y-m-d\TH:i') }}" value="{{ $endsAt->format('Y-m-d\TH:i') }}" required></label>
                    </div>
                    <div class="form-section-label"><span>02</span><strong>Pick a location</strong></div>
                    <label class="wide-label">Parking location<select name="parking_lot_id" required><option value="">All locations</option>@foreach ($lots as $lot)<option value="{{ $lot->id }}" @selected((string) $selectedLotId === (string) $lot->id)>{{ $lot->name }} · ${{ number_format($lot->hourly_rate_cents / 100, 2) }}/hr</option>@endforeach</select></label>
                    <button class="button button-dark" type="submit">Check availability <span>↗</span></button>
                </form>

                <div class="available-heading"><div><p class="eyebrow">03 / YOUR OPTIONS</p><h2>{{ $spaces->count() }} {{ $spaces->count() === 1 ? 'space' : 'spaces' }} available</h2><p>{{ $startsAt->format('D, M j · g:i A') }} – {{ $endsAt->format('g:i A') }}</p></div><span class="live-tag"><i></i> LIVE AVAILABILITY</span></div>
                @if ($spaces->isEmpty())
                    <div class="empty-state compact-empty"><h3>No spaces for this window.</h3><p>Try a different time or another location.</p></div>
                @else
                    <form method="POST" action="{{ route('reservations.store') }}" class="space-picker">
                        @csrf
                        <input type="hidden" name="starts_at" value="{{ $startsAt->format('Y-m-d\TH:i') }}">
                        <input type="hidden" name="ends_at" value="{{ $endsAt->format('Y-m-d\TH:i') }}">
                        @error('parking_space_id')<div class="form-error">{{ $message }}</div>@enderror
                        @foreach ($spaces as $space)
                            @php($duration = max(1, (int) ceil($startsAt->diffInMinutes($endsAt) / 60)))
                            <label class="space-option">
                                <input type="radio" name="parking_space_id" value="{{ $space->id }}" required>
                                <span class="space-option-mark">P</span>
                                <span class="space-option-info"><strong>{{ $space->parkingLot->name }}</strong><small>{{ $space->parkingLot->address }}</small></span>
                                <span class="space-option-detail"><b>{{ $space->label }}</b><small>{{ ucfirst($space->vehicle_type) }}</small></span>
                                <span class="space-option-rate"><strong>${{ number_format($space->parkingLot->hourly_rate_cents * $duration / 100, 2) }}</strong><small>estimated</small></span>
                            </label>
                        @endforeach
                        <button class="button button-dark button-wide" type="submit">Reserve selected space <span>↗</span></button>
                    </form>
                @endif
            </section>
            <aside class="booking-aside"><div class="aside-map"><span class="map-mini-label">PARKSIDE NETWORK</span><div class="mini-road"></div><div class="mini-park"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><div class="mini-pin">P</div><span class="mini-address">CITY / 01</span></div><div class="aside-note"><span>GOOD TO KNOW</span><p>Your QR pass is unique to this reservation. Staff scan it at entry and when you leave.</p><p>Prices are estimates only. No payment is collected in this demo.</p></div></aside>
        </div>
    </section>
@endsection
