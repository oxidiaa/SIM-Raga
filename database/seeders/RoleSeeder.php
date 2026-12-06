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
                'display_name' => 'Superadmin',
                'description' => 'Administrator utama DISPARPORA Kabupaten Karawang dengan akses penuh.',
            ],
            [
                'name' => Role::ADMIN,
                'display_name' => 'Admin',
                'description' => 'Pengelola operasional GOR, jadwal, reservasi, pembayaran, dan check-in.',
            ],
            [
                'name' => Role::USER,
                'display_name' => 'User',
                'description' => 'Pengguna terdaftar layanan reservasi fasilitas olahraga.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}
