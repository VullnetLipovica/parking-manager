<?php

namespace Tests\Feature;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParkingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_driver_can_reserve_an_available_space_and_view_their_qr_pass(): void
    {
        $driver = User::factory()->create(['role' => 'driver']);
        $space = $this->createSpace();
        $startsAt = now()->addHour()->startOfMinute();
        $endsAt = $startsAt->copy()->addHours(2);

        $response = $this->actingAs($driver)->post(route('reservations.store'), [
            'parking_space_id' => $space->id,
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $endsAt->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect();
        $reservation = Reservation::sole();
        $this->assertSame('reserved', $reservation->status);
        $this->assertSame(hash('sha256', $reservation->qr_token), $reservation->qr_token_hash);

        $this->actingAs($driver)
            ->get(route('reservations.show', $reservation))
            ->assertOk()
            ->assertSee($reservation->reference)
            ->assertSee($reservation->qr_token);
    }

    public function test_overlapping_reservations_for_a_space_are_rejected(): void
    {
        $driver = User::factory()->create(['role' => 'driver']);
        $space = $this->createSpace();
        $startsAt = now()->addHour()->startOfMinute();
        $endsAt = $startsAt->copy()->addHours(2);
        $payload = [
            'parking_space_id' => $space->id,
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $endsAt->format('Y-m-d\TH:i'),
        ];

        $this->actingAs($driver)->post(route('reservations.store'), $payload)->assertRedirect();
        $this->post(route('reservations.store'), $payload)->assertSessionHasErrors('parking_space_id');

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_attendant_scan_checks_a_driver_in_and_out_once(): void
    {
        $attendant = User::factory()->create(['role' => 'attendant']);
        $reservation = $this->createReservation(now()->subMinutes(5), now()->addHours(2));

        $this->actingAs($attendant)->post(route('staff.scan'), [
            'code' => $reservation->qr_token,
            'action' => 'check_in',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'checked_in',
        ]);

        $this->travel(65)->minutes();
        $this->post(route('staff.scan'), [
            'code' => $reservation->qr_token,
            'action' => 'check_out',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'completed',
            'total_cents' => 1000,
        ]);
    }

    public function test_driver_cannot_access_staff_scanner(): void
    {
        $driver = User::factory()->create(['role' => 'driver']);

        $this->actingAs($driver)
            ->get(route('staff.scanner'))
            ->assertForbidden();
    }

    public function test_admin_cannot_add_a_duplicate_space_label_to_the_same_lot(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $space = $this->createSpace();

        $this->actingAs($admin)
            ->post(route('admin.spaces.store', $space->parkingLot), [
                'label' => $space->label,
                'vehicle_type' => 'standard',
            ])
            ->assertSessionHasErrors('label');

        $this->assertDatabaseCount('parking_spaces', 1);
    }

    private function createSpace(): ParkingSpace
    {
        $lot = ParkingLot::create([
            'name' => 'Test Lot',
            'address' => '1 Test Street',
            'hourly_rate_cents' => 500,
            'is_active' => true,
        ]);

        return $lot->spaces()->create([
            'label' => 'A-01',
            'vehicle_type' => 'standard',
            'status' => 'active',
        ]);
    }

    private function createReservation($startsAt, $endsAt): Reservation
    {
        $driver = User::factory()->create(['role' => 'driver']);
        $space = $this->createSpace();
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');

        return Reservation::create([
            'parking_space_id' => $space->id,
            'user_id' => $driver->id,
            'reference' => 'PK-'.strtoupper(fake()->unique()->bothify('########')),
            'qr_token' => $token,
            'qr_token_hash' => hash('sha256', $token),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'hourly_rate_cents' => 500,
            'estimated_total_cents' => 1000,
            'status' => 'reserved',
        ]);
    }
}
