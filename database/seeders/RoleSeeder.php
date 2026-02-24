<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Kreiraj role (ako ne postoje)
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $trainerRole = Role::firstOrCreate(['name' => 'trainer', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // User -> samo može da vidi treninge
        $userRole->syncPermissions([
            'trainings-list'
        ]);

        // Trainer -> sve oko treninga (kreira, edituje, briše + vidi listu)
        $trainerRole->syncPermissions([
            'trainings-list',
            'trainings-create',
            'trainings-edit',
            'trainings-delete',
        ]);

        // Admin -> sve permisije
        $adminRole->syncPermissions(Permission::all());
    }
}
