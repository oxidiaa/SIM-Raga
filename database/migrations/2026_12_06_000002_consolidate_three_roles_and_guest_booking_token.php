<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('access_token', 64)->nullable()->after('booking_code')->index();
        });

        // Backfill access_token for any existing bookings
        DB::table('bookings')->whereNull('access_token')->orderBy('id')->each(function ($row) {
            DB::table('bookings')->where('id', $row->id)->update([
                'access_token' => Str::random(40),
            ]);
        });

        // Consolidate roles into: super_admin, admin, user
        $now = now();

        DB::table('roles')->updateOrInsert(
            ['name' => 'super_admin'],
            ['display_name' => 'Superadmin', 'description' => 'Akses penuh seluruh sistem SIM-RAGA.', 'updated_at' => $now, 'created_at' => $now]
        );
        DB::table('roles')->updateOrInsert(
            ['name' => 'admin'],
            ['display_name' => 'Admin', 'description' => 'Pengelola operasional GOR, jadwal, reservasi, pembayaran, dan check-in.', 'updated_at' => $now, 'created_at' => $now]
        );
        DB::table('roles')->updateOrInsert(
            ['name' => 'user'],
            ['display_name' => 'User', 'description' => 'Pengguna layanan reservasi terdaftar.', 'updated_at' => $now, 'created_at' => $now]
        );

        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        $userRoleId = DB::table('roles')->where('name', 'user')->value('id');

        $oldStaffRoleIds = DB::table('roles')->whereIn('name', ['admin_gor', 'petugas'])->pluck('id')->all();
        if (! empty($oldStaffRoleIds) && $adminRoleId) {
            DB::table('users')->whereIn('role_id', $oldStaffRoleIds)->update(['role_id' => $adminRoleId]);
        }

        $oldCustomerRoleIds = DB::table('roles')->whereIn('name', ['pelanggan'])->pluck('id')->all();
        if (! empty($oldCustomerRoleIds) && $userRoleId) {
            DB::table('users')->whereIn('role_id', $oldCustomerRoleIds)->update(['role_id' => $userRoleId]);
        }

        DB::table('roles')->whereIn('name', ['admin_gor', 'petugas', 'pelanggan'])->delete();
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('access_token');
        });
    }
};
