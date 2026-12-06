<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class SettingAndAnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'SIM-RAGA Kabupaten Karawang', 'group' => 'general', 'label' => 'Nama Aplikasi'],
            ['key' => 'agency_name', 'value' => 'Dinas Pariwisata, Pemuda dan Olahraga (DISPARPORA) Kabupaten Karawang', 'group' => 'general', 'label' => 'Nama Instansi'],
            ['key' => 'agency_address', 'value' => 'Jl. Jenderal Ahmad Yani No. 1, Karawang Barat, Kabupaten Karawang, Jawa Barat 41312', 'group' => 'general', 'label' => 'Alamat Instansi'],
            ['key' => 'agency_phone', 'value' => '(0267) 401234', 'group' => 'general', 'label' => 'Telepon Resmi'],
            ['key' => 'agency_email', 'value' => 'disparpora@karawangkab.go.id', 'group' => 'general', 'label' => 'Email Resmi'],
            ['key' => 'booking_payment_deadline_minutes', 'value' => '60', 'group' => 'booking', 'label' => 'Batas Waktu Pembayaran (Menit)'],
            ['key' => 'bank_name', 'value' => 'Bank BJB (Rekening Kas Daerah / Retribusi GOR)', 'group' => 'payment', 'label' => 'Nama Bank'],
            ['key' => 'bank_account_number', 'value' => '0012345678900', 'group' => 'payment', 'label' => 'Nomor Rekening'],
            ['key' => 'bank_account_holder', 'value' => 'BPKAD / DISPARPORA KAB. KARAWANG', 'group' => 'payment', 'label' => 'Atas Nama Rekening'],
            ['key' => 'midtrans_enabled', 'value' => '0', 'group' => 'payment', 'label' => 'Aktifkan Midtrans Payment Gateway'],
            ['key' => 'cancellation_policy', 'value' => 'Pembatalan dapat diajukan maksimal H-1 (24 jam sebelum jadwal). Pengembalian dana diproses 3-5 hari kerja.', 'group' => 'booking', 'label' => 'Kebijakan Pembatalan'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }

        $admin = User::first();
        $announcements = [
            [
                'title' => 'Peluncuran Sistem Reservasi Online SIM-RAGA Kabupaten Karawang',
                'slug' => 'peluncuran-sistem-reservasi-online-sim-raga',
                'category' => 'Pengumuman Resmi',
                'content' => 'DISPARPORA Kabupaten Karawang resmi menghadirkan portal SIM-RAGA untuk memudahkan masyarakat dalam mengecek ketersediaan dan melakukan pemesanan fasilitas olahraga di Stadion Singaperbangsa, GOR Panatayudha, dan GOR Sport Hall Adiarsa secara transparan dan daring.',
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Ketentuan Tarif Retribusi Penggunaan Gelanggang Olahraga',
                'slug' => 'ketentuan-tarif-retribusi-penggunaan-gor',
                'category' => 'Informasi Layanan',
                'content' => 'Seluruh tarif sewa lapangan mengikuti Peraturan Daerah Kabupaten Karawang tentang Retribusi Jasa Usaha. Pembayaran dilakukan secara non-tunai melalui Transfer Bank, QRIS, maupun pembayaran terverifikasi di loket resmi GOR.',
                'is_published' => true,
                'published_at' => now()->subDay(),
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Jadwal Pemeliharaan Berkala Lapangan Indoor Triwulan IV',
                'slug' => 'jadwal-pemeliharaan-berkala-triwulan-iv',
                'category' => 'Pemeliharaan',
                'content' => 'Untuk menjaga kualitas karpet vinyl dan pencahayaan LED, tim teknis DISPARPORA melakukan perawatan rutin setiap bulan. Jadwal pemeliharaan otomatis terblokir pada kalender booking.',
                'is_published' => true,
                'published_at' => now(),
                'created_by' => $admin?->id,
            ],
        ];

        foreach ($announcements as $ann) {
            Announcement::updateOrCreate(['slug' => $ann['slug']], $ann);
        }
    }
}
