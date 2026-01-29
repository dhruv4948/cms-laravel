<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [
            'view_dashboard',
            'manage_profile',
            'manage_students',
            'manage_admins',
            'system_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'sanctum',
            ]);
        }

        $student = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => 'sanctum',
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'sanctum',
        ]);

        $superAdmin = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'sanctum',
        ]);

        $student->givePermissionTo([
            'view_dashboard',
            'manage_profile',
        ]);

        $admin->givePermissionTo([
            'view_dashboard',
            'manage_profile',
            'manage_students',
        ]);

        $superAdmin->givePermissionTo(Permission::all());
    }
}
