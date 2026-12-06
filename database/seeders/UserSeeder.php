<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('name', Role::SUPER_ADMIN)->firstOrFail();
        $adminRole = Role::where('name', Role::ADMIN)->firstOrFail();
        $userRole = Role::where('name', Role::USER)->firstOrFail();

        $users = [
            [
                'name' => 'Superadmin DISPARPORA',
                'email' => 'superadmin@disparpora-karawang.go.id',
                'phone' => '081122334455',
                'role_id' => $superAdminRole->id,
                'address' => 'Kantor DISPARPORA Kab. Karawang',
            ],
            [
                'name' => 'Admin Stadion Singaperbangsa',
                'email' => 'admin1@disparpora-karawang.go.id',
                'phone' => '081234567801',
                'role_id' => $adminRole->id,
                'address' => 'Stadion Singaperbangsa Karawang',
            ],
            [
                'name' => 'Admin GOR Panatayudha',
                'email' => 'admin2@disparpora-karawang.go.id',
                'phone' => '081234567802',
                'role_id' => $adminRole->id,
                'address' => 'GOR Panatayudha Karawang',
            ],
            [
                'name' => 'Admin GOR Sport Hall Adiarsa',
                'email' => 'admin3@disparpora-karawang.go.id',
                'phone' => '081234567803',
                'role_id' => $adminRole->id,
                'address' => 'GOR Sport Hall Adiarsa Karawang',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'user@example.com',
                'phone' => '085612345678',
                'role_id' => $userRole->id,
                'address' => 'Jl. Tuparev No. 45, Karawang',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ])
            );
        }
    }
}
