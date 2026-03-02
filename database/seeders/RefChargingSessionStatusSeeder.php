<?php

namespace Database\Seeders;

use App\Models\RefChargingSessionStatus;
use Illuminate\Database\Seeder;

class RefChargingSessionStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        RefChargingSessionStatus::query()->insert([
            [
                'name' => 'Pending',
                'description' => 'Charging session is created but not yet started.',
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
                'name' => 'Completed',
                'description' => 'Charging session finished successfully.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Error',
                'description' => 'Charging session ended with an error.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Aborted',
                'description' => 'Charging session was aborted by user or system.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

