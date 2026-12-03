@extends('layouts.app')

@section('title', 'Parkside | Find your space')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow"><span class="signal-dot"></span> A BETTER WAY TO ARRIVE</p>
            <h1>Park. Scan.<br><span>Get on with it.</span></h1>
            <p>Find a space before you leave, keep your QR pass on your phone, and roll straight through the gate.</p>
            @php($homeAction = auth()->guest() ? route('register') : (auth()->user()->role === 'driver' ? route('reservations.create') : route('dashboard')))
            @php($homeActionLabel = auth()->guest() ? 'Get your first pass' : (auth()->user()->role === 'driver' ? 'Find a space' : 'Open your workspace'))
            <div class="hero-actions"><a class="button button-dark" href="{{ $homeAction }}">{{ $homeActionLabel }} <span>↗</span></a><a href="#locations" class="quiet-link">Explore locations <span>↓</span></a></div>
            <div class="hero-facts"><span><strong>01</strong> &nbsp; Reserve ahead</span><span><strong>02</strong> &nbsp; Scan at the gate</span><span><strong>03</strong> &nbsp; Park with ease</span></div>
        </div>
        <div class="hero-map" aria-label="Illustrated parking map with a highlighted parking space">
            <div class="map-grid"></div><div class="map-road road-main"></div><div class="map-road road-cross"></div>
            <div class="map-block block-one"><span>RIVER WALK</span></div><div class="map-block block-two"><span>MARKET ST.</span></div><div class="map-block block-three"><span>THE COMMON</span></div>
            <div class="map-park"><span class="park-label">PARKSIDE<br>RIVERSIDE</span><div class="park-spaces"><i></i><i></i><i class="space-picked">P</i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></div>
            <div class="map-pin"><span>YOU'RE<br>HERE</span><i></i></div>
            <div class="map-card"><span class="map-card-top">YOUR SPACE IS READY <i></i></span><strong>B-14</strong><span>Reserved · 10:30 AM</span><div class="map-card-qr">▦</div></div>
            <span class="map-coordinate">52°31'12.4"N &nbsp; 13°24'18.1"E</span>
        </div>
    </section>

    <section class="location-section" id="locations">
        <div class="section-topline"><span>01 / NEAR YOU</span><span>{{ $lots->count() }} ACTIVE {{ $lots->count() === 1 ? 'LOCATION' : 'LOCATIONS' }}</span></div>
        <div class="location-heading"><div><p class="eyebrow">Good places to start</p><h2>Find your side of town.</h2></div><p>Book ahead, see what's available, and know exactly where you're going.</p></div>
        @if ($lots->isEmpty())
            <div class="empty-state"><h3>New locations are on the way.</h3><p>Check back soon to find parking near you.</p></div>
        @else
            <div class="location-grid">
                @foreach ($lots as $index => $lot)
                    <article class="location-card location-card-{{ $index % 3 }}">
                        <div class="location-number">0{{ $index + 1 }}</div>
                        <div class="location-visual"><span class="location-map-mark">P</span><span class="location-open"><i></i>{{ $lot->active_spaces_count }} SPACES</span><div class="location-lines"></div></div>
                        <div class="location-info"><div><h3>{{ $lot->name }}</h3><p>{{ $lot->address }}</p></div><div class="location-rate"><strong>${{ number_format($lot->hourly_rate_cents / 100, 2) }}</strong><span>/ HOUR</span></div></div>
                        <a class="location-link" href="{{ auth()->guest() ? route('register') : (auth()->user()->role === 'driver' ? route('reservations.create', ['parking_lot_id' => $lot->id]) : route('dashboard')) }}">{{ auth()->check() && auth()->user()->role !== 'driver' ? 'Open workspace' : 'Check availability' }} <span>↗</span></a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="how-section">
        <div class="how-heading"><p class="eyebrow">THE WHOLE TRIP, MADE SIMPLE</p><h2>Three steps.<br>One less thing to think about.</h2></div>
        <div class="how-steps"><article><span>01</span><h3>Pick your place</h3><p>Choose a lot, a space, and the hours you need.</p></article><article><span>02</span><h3>Keep your QR pass</h3><p>Your reservation gets a unique pass. Save it on your phone.</p></article><article><span>03</span><h3>Scan and roll in</h3><p>Staff scan your code at entry and exit. You're on your way.</p></article></div>
    </section>
@endsection
