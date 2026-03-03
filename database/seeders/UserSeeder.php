<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'super_admin@app.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'uuid' => Str::uuid(),
            ],
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@app.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'uuid' => Str::uuid(),
            ],
        );

        $user = User::firstOrCreate(
            ['email' => 'user@app.com'],
            [
                'name' => 'User',
                'password' => Hash::make('password'),
                'uuid' => Str::uuid(),
            ],
        );

        $this->attachRoleIfExists($superAdmin, 'super_admin');
        $this->attachRoleIfExists($admin, 'admin');
        $this->attachRoleIfExists($user, 'user');
    }

    private function attachRoleIfExists(User $user, string $roleName): void
    {
        $role = Role::query()->where('name', $roleName)->first();
        if (! $role) {
            return;
        }

        if (! $user->hasRole($roleName)) {
            $user->addRole($role);
        }
    }
}
