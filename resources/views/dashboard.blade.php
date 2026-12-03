@extends('layouts.app')

@section('title', 'Workspace | Parkside')

@section('content')
    <section class="dashboard page-wrap">
        <div class="page-heading"><div><p class="eyebrow">{{ strtoupper(auth()->user()->role) }} / PARKSIDE</p><h1>{{ auth()->user()->role === 'admin' ? 'The lot is yours.' : (auth()->user()->role === 'attendant' ? 'Gate operations.' : 'Your parking, in one place.') }}</h1><p>{{ auth()->user()->role === 'admin' ? 'Keep every lot, space, and arrival moving.' : (auth()->user()->role === 'attendant' ? 'Scan passes and keep traffic flowing.' : 'Your upcoming reservations and QR passes live here.') }}</p></div>
            @if (auth()->user()->role === 'driver')
                <a class="button button-dark" href="{{ route('reservations.create') }}">Reserve a space <span>↗</span></a>
            @elseif (in_array(auth()->user()->role, ['admin', 'attendant']))
                <a class="button button-dark" href="{{ route('staff.scanner') }}">Open gate scanner <span>▦</span></a>
            @endif
        </div>

        @if (auth()->user()->role === 'admin')
            <div class="metric-row">
                <article><span>ACTIVE LOCATIONS</span><strong>{{ $stats['lots'] }}</strong><i>⌖</i></article>
                <article><span>OPEN SPACES</span><strong>{{ $stats['spaces'] }}</strong><i>▦</i></article>
                <article><span>RESERVATIONS TODAY</span><strong>{{ $stats['today'] }}</strong><i>↗</i></article>
                <article class="metric-accent"><span>CARS INSIDE</span><strong>{{ $stats['inside'] }}</strong><i>→</i></article>
            </div>
            <div class="admin-layout">
                <section class="admin-main">
                    <div class="section-bar"><div><p class="eyebrow">YOUR FOOTPRINT</p><h2>Parking locations</h2></div><span>{{ $lots->count() }} ACTIVE</span></div>
                    <div class="admin-lot-list">
                        @foreach ($lots as $lot)
                            <article class="admin-lot">
                                <div class="admin-lot-head"><span class="lot-symbol">P</span><div><h3>{{ $lot->name }}</h3><p>{{ $lot->address }}</p></div><strong>${{ number_format($lot->hourly_rate_cents / 100, 2) }}<small>/hr</small></strong></div>
                                <div class="space-list">
                                    @forelse ($lot->spaces as $space)
                                        <span class="space-chip {{ $space->status !== 'active' ? 'space-muted' : '' }}">{{ $space->label }} <i>{{ strtoupper($space->vehicle_type) }}</i></span>
                                    @empty
                                        <span class="no-spaces">No spaces added yet</span>
                                    @endforelse
                                </div>
                                <form method="POST" action="{{ route('admin.spaces.store', $lot) }}" class="space-add-form">@csrf
                                    <label>Add space<input name="label" type="text" placeholder="e.g. C-12" required></label>
                                    <label>Type<select name="vehicle_type"><option value="standard">Standard</option><option value="accessible">Accessible</option><option value="ev">EV charging</option></select></label>
                                    <button type="submit" class="button button-small">Add space <span>+</span></button>
                                </form>
                                @error('label')<small class="error">{{ $message }}</small>@enderror
                            </article>
                        @endforeach
                    </div>
                </section>
                <aside class="admin-side">
                    <section class="side-panel"><p class="eyebrow">ADD A LOCATION</p><h2>Open a new lot.</h2>
                        <form method="POST" action="{{ route('admin.lots.store') }}" class="form-stack">
                            @csrf
                            <label>Location name<input name="name" type="text" value="{{ old('name') }}" placeholder="Riverside Parking" required>@error('name')<small class="error">{{ $message }}</small>@enderror</label>
                            <label>Street address<input name="address" type="text" value="{{ old('address') }}" placeholder="24 River Street" required>@error('address')<small class="error">{{ $message }}</small>@enderror</label>
                            <label>Hourly rate ($)<input name="hourly_rate" type="number" step="0.01" min="0.01" value="{{ old('hourly_rate') }}" placeholder="4.50" required>@error('hourly_rate')<small class="error">{{ $message }}</small>@enderror</label>
                            <button class="button button-dark button-wide" type="submit">Create parking lot <span>↗</span></button>
                        </form>
                    </section>
                    <div class="side-tip"><span>TIP / 01</span><p>Keep space labels unique inside each lot. Drivers will see the label on their QR pass.</p></div>
                </aside>
            </div>
            <section class="reservation-section"><div class="section-bar"><div><p class="eyebrow">THE FULL PICTURE</p><h2>Latest reservations</h2></div><span>LAST 12</span></div>@include('reservations._table', ['reservations' => $reservations, 'adminView' => true])</section>
        @elseif (auth()->user()->role === 'attendant')
            <div class="attendant-hero"><div class="attendant-copy"><p class="eyebrow">GATE A / LIVE</p><h2>Keep the line<br>moving.</h2><p>Scan a driver's pass to check them in or out. Every scan updates the reservation instantly.</p><a class="button button-accent" href="{{ route('staff.scanner') }}">Launch QR scanner <span>↗</span></a></div><div class="gate-graphic"><span class="gate-top">ENTRY / EXIT</span><div class="gate-pillars"><i></i><i></i><b></b></div><span class="gate-label">SCAN TO PROCEED</span><div class="gate-code">▦</div></div></div>
            <div class="metric-row staff-metrics"><article><span>WAITING TO ARRIVE</span><strong>{{ $stats['upcoming'] }}</strong><i>◷</i></article><article><span>CURRENTLY PARKED</span><strong>{{ $stats['inside'] }}</strong><i>⌖</i></article><article><span>COMPLETED TODAY</span><strong>{{ $stats['completed'] }}</strong><i>✓</i></article></div>
            <section class="reservation-section"><div class="section-bar"><div><p class="eyebrow">ON THE MOVE</p><h2>Latest activity</h2></div><a href="{{ route('staff.scanner') }}">Scan a pass ↗</a></div>@include('reservations._table', ['reservations' => $reservations, 'adminView' => true])</section>
        @else
            <div class="driver-banner"><div class="driver-banner-copy"><p class="eyebrow">YOUR NEXT ARRIVAL</p><h2>Skip the circling.</h2><p>Reserve a space, show your pass, and get on with your day.</p><a href="{{ route('reservations.create') }}">Find a space <span>↗</span></a></div><div class="driver-banner-mark">P<span>→</span></div><div class="driver-banner-foot">PARKSIDE / DRIVER PASS</div></div>
            <div class="driver-section-head"><div><p class="eyebrow">YOUR PARKING HISTORY</p><h2>Reservations</h2></div><span>{{ $reservations->count() }} TOTAL</span></div>
            @if ($reservations->isEmpty())
                <div class="empty-state"><div class="empty-parking">P</div><h3>No reservations yet.</h3><p>Your parking passes will show up here once you book a space.</p><a class="button button-dark" href="{{ route('reservations.create') }}">Find a parking space <span>↗</span></a></div>
            @else
                <div class="driver-reservation-grid">
                    @foreach ($reservations as $reservation)
                        <a class="driver-reservation" href="{{ route('reservations.show', $reservation) }}">
                            <span class="reservation-signal signal-{{ $reservation->status }}"></span>
                            <span class="driver-reservation-top"><span>{{ $reservation->reference }}</span><i class="status status-{{ $reservation->status }}">{{ str_replace('_', ' ', $reservation->status) }}</i></span>
                            <strong>{{ $reservation->parkingSpace->parkingLot->name }}</strong>
                            <span class="driver-reservation-space">SPACE <b>{{ $reservation->parkingSpace->label }}</b></span>
                            <span class="driver-reservation-time">{{ $reservation->starts_at->format('D, M j · g:i A') }}<small>to {{ $reservation->ends_at->format('g:i A') }}</small></span>
                            <span class="driver-reservation-foot">Open QR pass <b>↗</b></span>
                        </a>
                    @endforeach
                </div>
            @endif
        @endif
    </section>
@endsection
