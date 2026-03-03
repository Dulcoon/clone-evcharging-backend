<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $memberId = Member::query()->where('email', 'member1@app.com')->value('id');
        $actorUserId = User::query()->where('email', 'super_admin@app.com')->value('id');

        Voucher::firstOrCreate(
            ['code' => 'VOUCHER-0001'],
            [
                'member_id' => $memberId,
                'is_used' => false,
                'used_at' => null,
                'created_by' => $actorUserId,
                'updated_by' => $actorUserId,
                'created_at' => $now,
                'updated_at' => $now,
                'uuid' => Str::uuid(),
            ],
        );
    }
}
