<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrganizationAdminSeeder extends Seeder
{
    public function run(): void
    {
        $organization = Organization::firstOrCreate(
            ['slug' => 'abc-school'],
            [
                'name' => 'ABC School',
                'email' => 'info@abcschool.com',
                'phone' => '9876543210',
                'status' => 'active',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'admin@abcschool.com'],
            [
                'name' => 'ABC School Admin',
                'password' => Hash::make('Admin@123'),
                'organization_id' => $organization->id,
                'user_type' => 'organization',
            ]
        );

        $user->assignRole('admin');
    }
}