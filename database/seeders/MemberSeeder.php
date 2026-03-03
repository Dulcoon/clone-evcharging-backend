<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\RefMemberTier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $actorUserId = User::query()->where('email', 'super_admin@app.com')->value('id');
        $goldTierId = RefMemberTier::query()->where('name', 'Gold')->value('id');
        $silverTierId = RefMemberTier::query()->where('name', 'Silver')->value('id');

        Member::firstOrCreate(
            ['email' => 'member1@app.com'],
            [
                'username' => 'member1',
                'first_name' => 'Member',
                'last_name' => 'One',
                'phone' => '081234567890',
                'credit_balance' => '100000',
                'ref_member_tier' => $goldTierId,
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

        Member::firstOrCreate(
            ['email' => 'member2@app.com'],
            [
                'username' => 'member2',
                'first_name' => 'Member',
                'last_name' => 'Two',
                'phone' => '081234567891',
                'credit_balance' => '50000',
                'ref_member_tier' => $silverTierId,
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
