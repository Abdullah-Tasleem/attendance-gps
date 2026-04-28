<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Location;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'employee_id' => 'ADM001',
                'department' => 'Management',
                'designation' => 'Administrator',
            ]
        );
        $admin->assignRole($adminRole);

        // Create a Location
        $office = Location::firstOrCreate(
            ['name' => 'Main Office'],
            [
                'latitude' => -6.2088, // Example: Jakarta
                'longitude' => 106.8456,
                'radius_meters' => 200,
            ]
        );

        // Create Employee User
        $employee = User::firstOrCreate(
            ['email' => 'employee@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'employee_id' => 'EMP001',
                'department' => 'IT',
                'designation' => 'Developer',
                'gps_tracking_enabled' => true,
            ]
        );
        $employee->assignRole($employeeRole);
        $employee->locations()->sync([$office->id]);

        // Create some more employees
        User::factory(5)->create()->each(function ($user) use ($employeeRole, $office) {
            $user->assignRole($employeeRole);
            $user->locations()->sync([$office->id]);
        });
    }
}
