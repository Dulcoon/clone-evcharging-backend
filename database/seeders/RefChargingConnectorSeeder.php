<?php

namespace Database\Seeders;

use App\Models\RefChargingConnector;
use Illuminate\Database\Seeder;

class RefChargingConnectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        RefChargingConnector::query()->insert([
            [
                'name' => 'CCS2 AC',
                'description' => 'Combined Charging System Type 2 AC connector.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'CCS2 DC',
                'description' => 'Combined Charging System Type 2 DC fast charging connector.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'CHAdeMO',
                'description' => 'CHAdeMO DC fast charging connector.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Type 2 AC',
                'description' => 'IEC Type 2 AC connector.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'GB/T',
                'description' => 'GB/T AC/DC connector.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

