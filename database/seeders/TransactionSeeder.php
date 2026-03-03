<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\RefTransactionStatus;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $memberId = Member::query()->where('email', 'member1@app.com')->value('id');
        $statusId = RefTransactionStatus::query()->where('name', 'Completed')->value('id');
        $actorUserId = User::query()->where('email', 'super_admin@app.com')->value('id');

        if (! $memberId || ! $statusId) {
            return;
        }

        Transaction::firstOrCreate(
            ['code' => 'TRX-0001'],
            [
                'member_id' => $memberId,
                'amount' => 100000,
                'kwh_amount' => null,
                'ref_transaction_status' => $statusId,
                'type' => 'credit',
                'balance_before' => 0,
                'balance_after' => 100000,
                'description' => 'Seed top up',
                'attr' => json_encode(['seed' => true]),
                'created_by' => $actorUserId,
                'updated_by' => $actorUserId,
                'created_at' => $now,
                'updated_at' => $now,
                'uuid' => Str::uuid(),
            ],
        );
    }
}
