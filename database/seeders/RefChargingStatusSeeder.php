<?php

namespace Database\Seeders;

use App\Models\RefChargingStatus;
use Illuminate\Database\Seeder;

class RefChargingStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        RefChargingStatus::query()->insert([
            [
                'name' => 'Idle',
                'description' => 'Charging station is available and not in use.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Charging',
                'description' => 'Charging session is currently in progress.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Offline',
                'description' => 'Charging station is offline or unreachable.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Maintenance',
                'description' => 'Charging station is under maintenance.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Error',
                'description' => 'Charging station has an error condition.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

