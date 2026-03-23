<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (UserRole::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@bloome.test'],
            [
                'name' => 'Bloomé Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'avatar' => null,
                'provider' => null,
                'provider_id' => null,
                'email_verified_at' => now(),
            ]
        );

        $admin->syncRoles([UserRole::Admin->value]);
    }
}
