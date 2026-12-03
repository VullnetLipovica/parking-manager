@extends('layouts.app')

@section('title', 'Gate scanner | Parkside')

@section('content')
    <section class="scanner-page page-wrap">
        <a class="back-link" href="{{ route('dashboard') }}">← WORKSPACE</a>
        <div class="page-heading"><div><p class="eyebrow">GATE A / STAFF TOOL</p><h1>Scan a pass. Keep moving.</h1><p>Read the driver's unique reservation QR, confirm the action, and continue the line.</p></div><span class="gate-live"><i></i> SCANNER READY</span></div>
        <div class="scanner-layout">
            <section class="scanner-panel" data-qr-scanner>
                <div class="scanner-mode"><span class="scanner-number">01</span><div><h2>Read a reservation QR</h2><p>Allow camera access, or enter the pass code manually.</p></div></div>
                <div class="camera-frame"><video data-scanner-video muted playsinline aria-label="Camera view for scanning QR passes"></video><div class="camera-reticle"><i></i></div><span class="camera-hint">CAMERA PREVIEW</span></div>
                <div class="scanner-controls"><button class="button button-dark" type="button" data-scanner-start>Start camera <span>▦</span></button><button class="button button-outline" type="button" data-scanner-stop hidden>Stop camera</button><p data-scanner-status role="status">Camera stays on this device. Scanning does not submit until you confirm below.</p></div>
                <div class="scanner-divider"><span>OR ENTER PASS CODE</span></div>
                <form method="POST" action="{{ route('staff.scan') }}" class="scan-form">
                    @csrf
                    <label>Reservation code<input name="code" type="text" value="{{ old('code') }}" placeholder="Scan a QR or paste its pass code" autocomplete="off" required>@error('code')<small class="error">{{ $message }}</small>@enderror</label>
                    <fieldset><legend>What is happening?</legend><label><input type="radio" name="action" value="check_in" @checked(old('action', 'check_in') === 'check_in')> Check in</label><label><input type="radio" name="action" value="check_out" @checked(old('action') === 'check_out')> Check out</label></fieldset>
                    <button class="button button-dark button-wide" type="submit">Confirm scan <span>↗</span></button>
                </form>
            </section>
            <aside class="scanner-aside">
                <div class="scan-instructions"><p class="eyebrow">HOW IT WORKS</p><ol><li><b>01</b><span>Start the camera and point it at the reservation QR.</span></li><li><b>02</b><span>Choose check-in or check-out after the code is read.</span></li><li><b>03</b><span>Confirm to update the reservation status.</span></li></ol></div>
                <div class="recent-scans"><div class="recent-title"><span>RECENT ARRIVALS</span><span>{{ $recentScans->count() }} / 10</span></div>@forelse ($recentScans as $reservation)<div class="scan-row"><i>{{ substr($reservation->driver->name, 0, 1) }}</i><span><strong>{{ $reservation->driver->name }}</strong><small>{{ $reservation->parkingSpace->parkingLot->name }} · {{ $reservation->parkingSpace->label }}</small></span><b>{{ $reservation->checked_in_at->format('g:i A') }}</b></div>@empty<p class="no-scans">New arrivals will show up here.</p>@endforelse</div>
            </aside>
        </div>
    </section>
@endsection
