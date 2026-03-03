<?php

namespace Database\Seeders;

use App\Models\ChargingSessionHistory;
use App\Models\ChargingStation;
use App\Models\Member;
use App\Models\RefChargingSessionStatus;
use Illuminate\Database\Seeder;

class ChargingSessionHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $memberId = Member::query()->where('email', 'member1@app.com')->value('id');
        $stationId = ChargingStation::query()->where('code', 'CS-001')->value('id');
        $statusId = RefChargingSessionStatus::query()->where('name', 'Completed')->value('id');

        if (! $memberId || ! $stationId || ! $statusId) {
            return;
        }

        ChargingSessionHistory::firstOrCreate(
            ['uuid' => '11111111-1111-1111-1111-111111111111'],
            [
                'member_id' => $memberId,
                'charging_station_id' => $stationId,
                'kwh_amount' => 12.345,
                'ref_charging_session_status' => $statusId,
                'description' => 'Seed charging session',
                'attr' => json_encode(['seed' => true]),
                'start_date' => $now->copy()->subMinutes(45),
                'start_by' => $memberId,
                'end_date' => $now,
                'end_by' => $memberId,
                'created_by' => $memberId,
                'updated_by' => $memberId,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );
    }
}
