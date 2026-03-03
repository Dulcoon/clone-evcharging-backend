<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $permissions = Permission::query()
            ->whereIn('name', ['users-read', 'payments-read', 'profile-read'])
            ->pluck('id', 'name');

        $dashboardId = $this->upsertMenu(
            name: 'Dashboard',
            url: '/dashboard',
            icon: 'layout-dashboard',
            parentId: null,
            order: 1,
            isActive: true,
            permissionId: null,
            now: $now,
        );

        $adminId = $this->upsertMenu(
            name: 'Admin',
            url: '/admin',
            icon: 'settings',
            parentId: null,
            order: 2,
            isActive: true,
            permissionId: null,
            now: $now,
        );

        $this->upsertMenu(
            name: 'Users',
            url: '/users',
            icon: 'users',
            parentId: $adminId,
            order: 1,
            isActive: true,
            permissionId: $permissions->get('users-read'),
            now: $now,
        );

        $this->upsertMenu(
            name: 'Payments',
            url: '/payments',
            icon: 'credit-card',
            parentId: $adminId,
            order: 2,
            isActive: true,
            permissionId: $permissions->get('payments-read'),
            now: $now,
        );

        $this->upsertMenu(
            name: 'Profile',
            url: '/profile',
            icon: 'user',
            parentId: $dashboardId,
            order: 99,
            isActive: true,
            permissionId: $permissions->get('profile-read'),
            now: $now,
        );
    }

    private function upsertMenu(
        string $name,
        string $url,
        string $icon,
        ?string $parentId,
        int $order,
        bool $isActive,
        ?int $permissionId,
        $now,
    ): string {
        $existing = DB::table('menus')->where('url', $url)->first();

        if ($existing) {
            DB::table('menus')
                ->where('id', $existing->id)
                ->update([
                    'name' => $name,
                    'icon' => $icon,
                    'parent_id' => $parentId,
                    'order' => $order,
                    'is_active' => $isActive,
                    'permission_id' => $permissionId,
                    'updated_by' => 'seeder',
                    'updated_at' => $now,
                ]);

            return (string) $existing->id;
        }

        $id = (string) Str::uuid();
        DB::table('menus')->insert([
            'id' => $id,
            'name' => $name,
            'url' => $url,
            'icon' => $icon,
            'parent_id' => $parentId,
            'order' => $order,
            'is_active' => $isActive,
            'permission_id' => $permissionId,
            'created_by' => 'seeder',
            'updated_by' => 'seeder',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $id;
    }
}

