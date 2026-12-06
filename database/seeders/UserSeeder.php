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
        $adminGorRole = Role::where('name', Role::ADMIN_GOR)->firstOrFail();
        $petugasRole = Role::where('name', Role::PETUGAS)->firstOrFail();
        $pelangganRole = Role::where('name', Role::PELANGGAN)->firstOrFail();

        $users = [
            [
                'name' => 'Super Admin DISPARPORA',
                'email' => 'superadmin@disparpora-karawang.go.id',
                'phone' => '081122334455',
                'role_id' => $superAdminRole->id,
                'address' => 'Kantor DISPARPORA Kab. Karawang',
            ],
            [
                'name' => 'Admin GOR Panatayudha',
                'email' => 'admingor1@disparpora-karawang.go.id',
                'phone' => '081234567801',
                'role_id' => $adminGorRole->id,
                'address' => 'GOR Panatayudha Karawang',
            ],
            [
                'name' => 'Admin GOR Adiarsa',
                'email' => 'admingor2@disparpora-karawang.go.id',
                'phone' => '081234567802',
                'role_id' => $adminGorRole->id,
                'address' => 'GOR Adiarsa Karawang',
            ],
            [
                'name' => 'Admin GOR Singaperbangsa',
                'email' => 'admingor3@disparpora-karawang.go.id',
                'phone' => '081234567803',
                'role_id' => $adminGorRole->id,
                'address' => 'GOR Singaperbangsa Karawang',
            ],
            [
                'name' => 'Petugas GOR Panatayudha',
                'email' => 'petugas1@disparpora-karawang.go.id',
                'phone' => '081298765401',
                'role_id' => $petugasRole->id,
                'address' => 'Karawang Barat',
            ],
            [
                'name' => 'Petugas GOR Adiarsa',
                'email' => 'petugas2@disparpora-karawang.go.id',
                'phone' => '081298765402',
                'role_id' => $petugasRole->id,
                'address' => 'Karawang Timur',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'pelanggan@example.com',
                'phone' => '085612345678',
                'role_id' => $pelangganRole->id,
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
