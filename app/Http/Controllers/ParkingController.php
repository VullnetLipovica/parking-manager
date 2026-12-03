<?php

namespace App\Http\Controllers;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ParkingController extends Controller
{
    public function home(): View
    {
        $lots = ParkingLot::query()
            ->withCount('activeSpaces')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('home', compact('lots'));
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $reservations = $user->role === 'driver'
            ? $user->reservations()->with('parkingSpace.parkingLot')->latest('starts_at')->get()
            : Reservation::query()->with(['parkingSpace.parkingLot', 'driver'])->latest('starts_at')->limit(12)->get();

        $lots = $user->role === 'admin'
            ? ParkingLot::query()->withCount(['spaces', 'activeSpaces'])->with('spaces')->orderBy('name')->get()
            : collect();

        $attendants = $user->role === 'admin'
            ? User::query()->where('role', 'attendant')->orderBy('name')->get()
            : collect();

        $stats = $user->role === 'admin'
            ? [
                'lots' => ParkingLot::where('is_active', true)->count(),
                'spaces' => ParkingSpace::where('status', 'active')->count(),
                'today' => Reservation::whereDate('starts_at', today())->count(),
                'inside' => Reservation::where('status', 'checked_in')->count(),
            ]
            : [
                'upcoming' => $user->role === 'driver'
                    ? $user->reservations()->where('status', 'reserved')->where('starts_at', '>=', now())->count()
                    : Reservation::where('status', 'reserved')->count(),
                'inside' => Reservation::where('status', 'checked_in')->count(),
                'completed' => $user->role === 'driver'
                    ? $user->reservations()->where('status', 'completed')->count()
                    : Reservation::where('status', 'completed')->count(),
            ];

        return view('dashboard', compact('reservations', 'lots', 'attendants', 'stats'));
    }

    public function createReservation(Request $request): View
    {
        abort_unless($request->user()->role === 'driver', 403);

        $validated = $request->validate([
            'parking_lot_id' => ['nullable', 'integer', 'exists:parking_lots,id'],
            'starts_at' => ['nullable', 'date', 'after:now'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ]);

        $startsAt = isset($validated['starts_at'])
            ? Carbon::parse($validated['starts_at'], config('app.timezone'))
            : now()->addHours(2)->startOfHour();
        $endsAt = isset($validated['ends_at'])
            ? Carbon::parse($validated['ends_at'], config('app.timezone'))
            : $startsAt->copy()->addHours(2);
        $selectedLotId = $validated['parking_lot_id'] ?? null;

        $lots = ParkingLot::query()->where('is_active', true)->orderBy('name')->get();
        $spaces = ParkingSpace::query()
            ->with('parkingLot')
            ->where('status', 'active')
            ->whereHas('parkingLot', fn ($query) => $query->where('is_active', true))
            ->when($selectedLotId, fn ($query) => $query->where('parking_lot_id', $selectedLotId))
            ->whereDoesntHave('reservations', function ($query) use ($startsAt, $endsAt) {
                $query->whereIn('status', ['reserved', 'checked_in'])
                    ->where('starts_at', '<', $endsAt)
                    ->where('ends_at', '>', $startsAt);
            })
            ->orderBy('parking_lot_id')
            ->orderBy('label')
            ->get();

        return view('reservations.create', compact('lots', 'spaces', 'startsAt', 'endsAt', 'selectedLotId'));
    }

    public function storeReservation(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'driver', 403);

        $validated = $request->validate([
            'parking_space_id' => ['required', 'integer', 'exists:parking_spaces,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);

        $startsAt = Carbon::parse($validated['starts_at'], config('app.timezone'));
        $endsAt = Carbon::parse($validated['ends_at'], config('app.timezone'));
        if ($startsAt->diffInMinutes($endsAt) > 4320) {
            throw ValidationException::withMessages(['ends_at' => 'Reservations can be up to 72 hours long.']);
        }

        $reservation = DB::transaction(function () use ($validated, $request, $startsAt, $endsAt) {
            $space = ParkingSpace::query()
                ->with('parkingLot')
                ->whereKey($validated['parking_space_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($space->status !== 'active' || ! $space->parkingLot->is_active) {
                throw ValidationException::withMessages(['parking_space_id' => 'That space is not available for reservations.']);
            }

            $overlap = $space->reservations()
                ->whereIn('status', ['reserved', 'checked_in'])
                ->where('starts_at', '<', $endsAt)
                ->where('ends_at', '>', $startsAt)
                ->exists();

            if ($overlap) {
                throw ValidationException::withMessages(['parking_space_id' => 'That space was just reserved for those times. Please choose another.']);
            }

            $durationHours = max(1, (int) ceil($startsAt->diffInMinutes($endsAt) / 60));
            $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
            $rate = $space->parkingLot->hourly_rate_cents;

            return Reservation::create([
                'parking_space_id' => $space->id,
                'user_id' => $request->user()->id,
                'reference' => 'PK-'.Str::upper(Str::random(8)),
                'qr_token' => $token,
                'qr_token_hash' => hash('sha256', $token),
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'hourly_rate_cents' => $rate,
                'estimated_total_cents' => $rate * $durationHours,
                'status' => 'reserved',
            ]);
        });

        return redirect()->route('reservations.show', $reservation)->with('success', 'Spot reserved. Your QR pass is ready.');
    }

    public function showReservation(Request $request, Reservation $reservation): View
    {
        abort_unless($request->user()->role === 'admin' || $reservation->user_id === $request->user()->id, 404);
        $reservation->load(['parkingSpace.parkingLot', 'driver']);

        return view('reservations.show', compact('reservation'));
    }

    public function cancelReservation(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_unless($request->user()->role === 'driver' && $reservation->user_id === $request->user()->id, 404);

        if ($reservation->status !== 'reserved' || $reservation->starts_at->isPast()) {
            throw ValidationException::withMessages(['reservation' => 'Only upcoming reservations can be cancelled.']);
        }

        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('dashboard')->with('success', 'Reservation cancelled. The space is available again.');
    }

    public function scanner(Request $request): View
    {
        $this->authorizeStaff($request);

        $recentScans = Reservation::query()
            ->with(['driver', 'parkingSpace.parkingLot'])
            ->whereNotNull('checked_in_at')
            ->latest('checked_in_at')
            ->limit(10)
            ->get();

        return view('staff.scanner', compact('recentScans'));
    }

    public function scan(Request $request): RedirectResponse
    {
        $this->authorizeStaff($request);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:180'],
            'action' => ['required', 'in:check_in,check_out'],
        ]);

        $message = DB::transaction(function () use ($validated) {
            $reservation = Reservation::query()
                ->with(['driver', 'parkingSpace.parkingLot'])
                ->where('qr_token_hash', hash('sha256', $validated['code']))
                ->lockForUpdate()
                ->first();

            if (! $reservation) {
                throw ValidationException::withMessages(['code' => 'This QR pass is not recognized. Check the code and try again.']);
            }

            if ($validated['action'] === 'check_in') {
                if ($reservation->status !== 'reserved') {
                    throw ValidationException::withMessages(['code' => 'This reservation is not available for check-in.']);
                }
                if (now()->lt($reservation->starts_at->copy()->subMinutes(30)) || now()->gt($reservation->ends_at)) {
                    throw ValidationException::withMessages(['code' => 'This reservation is outside its check-in window.']);
                }

                $reservation->update(['status' => 'checked_in', 'checked_in_at' => now()]);

                return 'Check-in confirmed for '.$reservation->driver->name.' · '.$reservation->parkingSpace->label.'.';
            }

            if ($reservation->status !== 'checked_in') {
                throw ValidationException::withMessages(['code' => 'This reservation has not been checked in.']);
            }

            $checkedOutAt = now();
            $hours = max(1, (int) ceil($reservation->checked_in_at->diffInMinutes($checkedOutAt) / 60));
            $totalCents = $hours * $reservation->hourly_rate_cents;
            $reservation->update([
                'status' => 'completed',
                'checked_out_at' => $checkedOutAt,
                'total_cents' => $totalCents,
            ]);

            return 'Check-out recorded. Final estimate: $'.number_format($totalCents / 100, 2).'.';
        });

        return redirect()->route('staff.scanner')->with('success', $message);
    }

    public function storeLot(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'hourly_rate' => ['required', 'numeric', 'min:0.01', 'max:1000'],
        ]);

        ParkingLot::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'hourly_rate_cents' => (int) round((float) $validated['hourly_rate'] * 100),
            'is_active' => true,
        ]);

        return back()->with('success', 'Parking lot created.');
    }

    public function storeSpace(Request $request, ParkingLot $parkingLot): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $validated = $request->validate([
            'label' => [
                'required',
                'string',
                'max:24',
                'alpha_dash',
                Rule::unique('parking_spaces', 'label')->where('parking_lot_id', $parkingLot->id),
            ],
            'vehicle_type' => ['required', 'in:standard,accessible,ev'],
        ]);

        $parkingLot->spaces()->create([
            ...$validated,
            'status' => 'active',
        ]);

        return back()->with('success', 'Parking space added to '.$parkingLot->name.'.');
    }

    private function authorizeStaff(Request $request): void
    {
        abort_unless(in_array($request->user()->role, ['admin', 'attendant'], true), 403);
    }
}
