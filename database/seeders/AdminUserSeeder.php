<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ecertify.local'],
            [
                'name' => 'Admin CMS E-Certify',
                'phone' => '081234567890',
                'password' => Hash::make('AdminEcertify123!'),
                'role' => 'admin',
                'free_certificates_used' => 0,
            ]
        );
    }
}