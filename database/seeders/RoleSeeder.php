<?php

namespace Database\Seeders;

use Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        // --- Rollar yaratish ---
        Role::firstOrCreate(['name' => 'Super Admin']);
        Role::firstOrCreate(['name' => 'Director']);
        Role::firstOrCreate(['name' => 'Dekan']);
        Role::firstOrCreate(['name' => 'Registrator']);
        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'User']);

        // --- Permissions yaratish ---
        Permission::firstOrCreate(['name' => 'edit articles', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete articles', 'guard_name' => 'web']);

        // --- Super Admin user yaratish ---
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'], // email bo‘yicha tekshiriladi
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // parol
            ]
        );

        // Userga rolni biriktirish
        $superAdmin->assignRole('Super Admin');
    }
}

