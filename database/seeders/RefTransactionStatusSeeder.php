<?php

namespace Database\Seeders;

use App\Models\RefTransactionStatus;
use Illuminate\Database\Seeder;

class RefTransactionStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        RefTransactionStatus::query()->insert([
            [
                'name' => 'Pending',
                'description' => 'Transaction is created but not yet completed.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Completed',
                'description' => 'Transaction has been successfully completed.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Failed',
                'description' => 'Transaction failed due to an error.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Cancelled',
                'description' => 'Transaction was cancelled.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

