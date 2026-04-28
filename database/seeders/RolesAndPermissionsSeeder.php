<?php
// database/seeders/RolesAndPermissionsSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage employees',
            'manage locations',
            'manage attendance',
            'view all attendance',
            'view team attendance',
            'view own attendance',
            'manage gps tracking',
            'view gps routes',
            'manage corrections',
            'export reports',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        Role::firstOrCreate(['name' => 'super_admin'])->givePermissionTo(Permission::all());

        Role::firstOrCreate(['name' => 'admin'])->givePermissionTo([
            'manage employees', 'manage locations', 'manage attendance',
            'view all attendance', 'manage gps tracking', 'view gps routes',
            'manage corrections', 'export reports',
        ]);

        Role::firstOrCreate(['name' => 'manager'])->givePermissionTo([
            'view team attendance', 'view own attendance',
        ]);

        Role::firstOrCreate(['name' => 'employee'])->givePermissionTo([
            'view own attendance',
        ]);

        // Create Super Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@company.com'],
            [
                'name'     => 'Super Admin',
                'password' => bcrypt('password'),
                'employee_id' => 'EMP001',
            ]
        );
        $admin->assignRole('super_admin');
    }
}