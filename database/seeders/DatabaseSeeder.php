<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage contacts',
            'manage leads',
            'manage clients',
            'manage meta connections',
            'manage whatsapp',
            'view failed jobs',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        Role::findOrCreate('administrator')->syncPermissions($permissions);
    }
}
