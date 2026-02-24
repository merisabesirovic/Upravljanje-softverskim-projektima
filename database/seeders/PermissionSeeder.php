<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sve permisije koje želiš da postoje
        $permissions = [
            "role-list",          // ostaje
            "trainings-list",
            "trainings-create",
            "trainings-edit",
            "trainings-delete",

            "users-create",
            "users-list",
            "users-show",
            "users-edit",
            "users-delete",
        ];

        // obriši stare koje više ne želiš
        Permission::whereIn('name', [
            "role-create",
            "role-edit",
            "role-delete"
        ])->delete();

        // dodaj nove (ako ne postoje)
        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
        }
    }
}
