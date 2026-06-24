<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        Role::firstOrCreate(['name' => 'superadmin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'trainer']);
        Role::firstOrCreate(['name' => 'learner']);

        // Super Admin
        $user = User::firstOrCreate(
            ['email' => 'admin@lms.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password123'),
                'user_type' => 'independent',
            ]
        );

        $user->assignRole('superadmin');
    }
}