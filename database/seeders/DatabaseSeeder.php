<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\RefChargingConnectorSeeder;
use Database\Seeders\RefChargingSessionStatusSeeder;
use Database\Seeders\RefChargingStatusSeeder;
use Database\Seeders\RefMemberTierSeeder;
use Database\Seeders\RefTransactionStatusSeeder;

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
            RefChargingStatusSeeder::class,
            RefChargingConnectorSeeder::class,
            RefMemberTierSeeder::class,
            RefTransactionStatusSeeder::class,
            RefChargingSessionStatusSeeder::class,
        ]);
    }
}
