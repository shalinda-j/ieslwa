<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles - lowercase names to match usage in controllers/tests
        $roles = [
            'super-admin',
            'admin',
            'secretary',
            'member',
            'guest',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // Define Permissions (Example set, can be expanded)
        $permissions = [
            'view admin dashboard',
            'manage members',
            'view member applications',
            'manage events',
            'manage news',
            'manage settings',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        // Assign Permissions to Roles
        $superAdminRole = Role::findByName('super-admin');
        $superAdminRole->givePermissionTo(Permission::all());

        $adminRole = Role::findByName('admin');
        $adminRole->givePermissionTo([
            'view admin dashboard',
            'manage members',
            'view member applications',
            'manage events',
            'manage news',
        ]);

        $secretaryRole = Role::findByName('secretary');
        $secretaryRole->givePermissionTo([
            'view admin dashboard',
            'manage members',
            'view member applications',
            'manage events',
        ]);

        $this->command->info('Roles and Permissions seeded successfully!');
    }
}
