<?php

namespace Database\Seeders;

use App\Models\ChargingStation;
use App\Models\RefChargingConnector;
use App\Models\RefChargingStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChargingStationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $connectorId = RefChargingConnector::query()->where('name', 'CCS2 AC')->value('id');
        $statusId = RefChargingStatus::query()->where('name', 'Idle')->value('id');
        $actorUserId = User::query()->where('email', 'super_admin@app.com')->value('id');

        if (! $connectorId || ! $statusId) {
            return;
        }

        ChargingStation::firstOrCreate(
            ['code' => 'CS-001'],
            [
                'name' => 'Charging Station 001',
                'capacity' => '22 kW',
                'ref_charging_connector' => $connectorId,
                'ref_charging_status' => $statusId,
                'location' => json_encode([
                    'address' => 'Sample Address',
                    'lat' => -6.200000,
                    'lng' => 106.816666,
                ]),
                'attr' => json_encode(['seed' => true]),
                'is_active' => true,
                'is_deleted' => false,
                'created_by' => $actorUserId,
                'updated_by' => $actorUserId,
                'created_at' => $now,
                'updated_at' => $now,
                'uuid' => Str::uuid(),
            ],
        );
    }
}
