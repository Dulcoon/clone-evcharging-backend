<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LaratrustSeeder::class,
            UserSeeder::class,
            RefChargingStatusSeeder::class,
            RefChargingConnectorSeeder::class,
            RefMemberTierSeeder::class,
            RefTransactionStatusSeeder::class,
            RefChargingSessionStatusSeeder::class,
            MemberSeeder::class,
            ChargingStationSeeder::class,
            VoucherSeeder::class,
            TransactionSeeder::class,
            ChargingSessionHistorySeeder::class,
            MenuSeeder::class,
            SystemConfigurationSeeder::class,
        ]);
    }
}
