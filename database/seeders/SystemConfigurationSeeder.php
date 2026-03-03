<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SystemConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $this->upsertConfig(
            name: 'App Name',
            key: 'app.name',
            value: 'EV',
            attributes: ['type' => 'string'],
            description: 'Application name',
            isActive: true,
            now: $now,
        );

        $this->upsertConfig(
            name: 'Default Currency',
            key: 'app.currency',
            value: 'IDR',
            attributes: ['type' => 'string'],
            description: 'Default currency code',
            isActive: true,
            now: $now,
        );

        $this->upsertConfig(
            name: 'Charging Price per kWh',
            key: 'charging.price_per_kwh',
            value: '2500',
            attributes: ['type' => 'number', 'unit' => 'IDR'],
            description: 'Price per kWh',
            isActive: true,
            now: $now,
        );
    }

    private function upsertConfig(
        string $name,
        string $key,
        string $value,
        ?array $attributes,
        ?string $description,
        bool $isActive,
        $now,
    ): void {
        $existing = DB::table('system_configurations')->where('key', $key)->first();

        if ($existing) {
            DB::table('system_configurations')
                ->where('id', $existing->id)
                ->update([
                    'name' => $name,
                    'value' => $value,
                    'attributes' => $attributes ? json_encode($attributes) : null,
                    'description' => $description,
                    'is_active' => $isActive,
                    'updated_by' => 'seeder',
                    'updated_at' => $now,
                ]);

            return;
        }

        DB::table('system_configurations')->insert([
            'id' => (string) Str::uuid(),
            'name' => $name,
            'key' => $key,
            'value' => $value,
            'attributes' => $attributes ? json_encode($attributes) : null,
            'description' => $description,
            'is_active' => $isActive,
            'created_by' => 'seeder',
            'updated_by' => 'seeder',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}

