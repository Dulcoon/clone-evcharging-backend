<?php

namespace Database\Seeders;

use App\Models\RefMemberTier;
use Illuminate\Database\Seeder;

class RefMemberTierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        RefMemberTier::query()->insert([
            [
                'name' => 'Gold',
                'description' => 'Highest tier with maximum benefits.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Silver',
                'description' => 'Mid tier with standard benefits.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Bronze',
                'description' => 'Entry tier with basic benefits.',
                'is_active' => true,
                'is_deleted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

