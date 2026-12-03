<?php

namespace Database\Seeders;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('DEMO_PASSWORD', 'password');

        $admin = User::firstOrCreate(
            ['email' => 'admin@parkside.test'],
            ['name' => 'Morgan Lee', 'role' => 'admin', 'password' => $password],
        );
        $attendant = User::firstOrCreate(
            ['email' => 'attendant@parkside.test'],
            ['name' => 'Jamie Rivera', 'role' => 'attendant', 'password' => $password],
        );
        $driver = User::firstOrCreate(
            ['email' => 'driver@parkside.test'],
            ['name' => 'Taylor Morgan', 'role' => 'driver', 'password' => $password],
        );

        $lot = ParkingLot::firstOrCreate(
            ['name' => 'Riverside Parking'],
            ['address' => '24 River Street, Berlin', 'hourly_rate_cents' => 450, 'is_active' => true],
        );

        $space = ParkingSpace::firstOrCreate(
            ['parking_lot_id' => $lot->id, 'label' => 'B-14'],
            ['vehicle_type' => 'standard', 'status' => 'active'],
        );
        ParkingSpace::firstOrCreate(
            ['parking_lot_id' => $lot->id, 'label' => 'B-15'],
            ['vehicle_type' => 'ev', 'status' => 'active'],
        );
        ParkingSpace::firstOrCreate(
            ['parking_lot_id' => $lot->id, 'label' => 'A-03'],
            ['vehicle_type' => 'accessible', 'status' => 'active'],
        );

        $reference = 'PK-DEMO001';
        if (! Reservation::where('reference', $reference)->exists()) {
            $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
            Reservation::create([
                'parking_space_id' => $space->id,
                'user_id' => $driver->id,
                'reference' => $reference,
                'qr_token' => $token,
                'qr_token_hash' => hash('sha256', $token),
                'starts_at' => now()->addHour(),
                'ends_at' => now()->addHours(3),
                'hourly_rate_cents' => $lot->hourly_rate_cents,
                'estimated_total_cents' => $lot->hourly_rate_cents * 2,
                'status' => 'reserved',
            ]);
        }
    }
}
