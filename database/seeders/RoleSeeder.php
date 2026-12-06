<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => Role::SUPER_ADMIN,
                'display_name' => 'Super Admin',
                'description' => 'Administrator penuh DISPARPORA Kabupaten Karawang.',
            ],
            [
                'name' => Role::ADMIN_GOR,
                'display_name' => 'Admin GOR',
                'description' => 'Pengelola operasional untuk GOR yang ditugaskan.',
            ],
            [
                'name' => Role::PETUGAS,
                'display_name' => 'Petugas Lapangan',
                'description' => 'Petugas verifikasi kedatangan dan check-in pelanggan di GOR.',
            ],
            [
                'name' => Role::PELANGGAN,
                'display_name' => 'Pelanggan',
                'description' => 'Masyarakat umum yang melakukan reservasi fasilitas olahraga.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}
