<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\Gor;
use App\Models\GorStaff;
use App\Models\OperatingHour;
use App\Models\PricingRule;
use App\Models\SportCategory;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data awal 3 lokasi SIM-RAGA. Seluruh data (termasuk harga) hanyalah nilai awal
 * dan dapat diubah/ditambah/dihapus dari dashboard admin. Tarif bersifat sementara
 * sampai dikonfirmasi pengelola/DISPARPORA.
 */
class GorAndCourtSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'Sepak Bola', 'slug' => 'sepak-bola', 'icon' => 'sepak-bola', 'description' => 'Lapangan sepak bola berumput dengan tribun penonton.'],
            ['name' => 'Atletik', 'slug' => 'atletik', 'icon' => 'atletik', 'description' => 'Lintasan lari dan fasilitas atletik.'],
            ['name' => 'Tenis', 'slug' => 'tenis', 'icon' => 'tenis', 'description' => 'Lapangan tenis outdoor untuk latihan dan kejuaraan.'],
            ['name' => 'Basket', 'slug' => 'basket', 'icon' => 'basket', 'description' => 'Lapangan bola basket untuk latihan klub maupun kompetisi.'],
            ['name' => 'Voli', 'slug' => 'voli', 'icon' => 'voli', 'description' => 'Lapangan bola voli dengan net standar kompetisi.'],
            ['name' => 'Panjat Tebing', 'slug' => 'panjat-tebing', 'icon' => 'panjat-tebing', 'description' => 'Fasilitas dinding panjat tebing.'],
            ['name' => 'Serbaguna', 'slug' => 'serbaguna', 'icon' => 'serbaguna', 'description' => 'Gedung olahraga serbaguna untuk berbagai kegiatan.'],
            ['name' => 'Badminton', 'slug' => 'badminton', 'icon' => 'badminton', 'description' => 'Lapangan bulu tangkis (fasilitas tambahan).'],
            ['name' => 'Futsal', 'slug' => 'futsal', 'icon' => 'futsal', 'description' => 'Lapangan futsal (fasilitas tambahan).'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = SportCategory::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
        }

        $gorsData = [
            [
                'code' => 'GOR-01',
                'name' => 'Stadion Singaperbangsa',
                'slug' => 'stadion-singaperbangsa',
                'address' => 'Jl. Jenderal Ahmad Yani, Kel. Nagasari, Kec. Karawang Barat, Kab. Karawang, Jawa Barat 41314',
                'description' => 'Stadion kebanggaan Kabupaten Karawang dengan lapangan sepak bola berkapasitas sekitar 20.000 penonton dan lintasan atletik.',
                'phone' => '(0267) 409012',
                'email' => 'singaperbangsa@disparpora-karawang.go.id',
                'status' => 'active',
                'facilities_summary' => 'Tribun Penonton, Lintasan Atletik, Parkir Luas, Ruang Medis, Mushola, Toilet Umum',
                'maps_embed_url' => 'https://www.google.com/maps?q=-6.3036,107.3029&output=embed',
                'latitude' => -6.3036000,
                'longitude' => 107.3029000,
            ],
            [
                'code' => 'GOR-02',
                'name' => 'GOR Panatayudha',
                'slug' => 'gor-panatayudha-karawang',
                'address' => 'Jl. Jenderal Ahmad Yani, Kel. Nagasari, Kec. Karawang Barat, Kab. Karawang, Jawa Barat 41314',
                'description' => 'Gelanggang olahraga di pusat Kota Karawang dengan konsep sport park: lapangan tenis, basket, voli outdoor, dan fasilitas panjat tebing.',
                'phone' => '(0267) 401234',
                'email' => 'panatayudha@disparpora-karawang.go.id',
                'status' => 'active',
                'facilities_summary' => 'Jogging Track, Playground Anak, Taman Terbuka, Parkir, Mushola, Toilet',
                'maps_embed_url' => 'https://www.google.com/maps?q=-6.3055,107.3025&output=embed',
                'latitude' => -6.3055000,
                'longitude' => 107.3025000,
            ],
            [
                'code' => 'GOR-03',
                'name' => 'GOR Sport Hall Adiarsa',
                'slug' => 'gor-sport-hall-adiarsa',
                'address' => 'Jl. Dr. Taruno, Adiarsa Barat, Kec. Karawang Barat, Kab. Karawang, Jawa Barat 41311',
                'description' => 'Sport hall indoor untuk basket, voli, dan kegiatan serbaguna. Badminton dan futsal disiapkan sebagai fasilitas tambahan.',
                'phone' => '(0267) 405678',
                'email' => 'adiarsa@disparpora-karawang.go.id',
                'status' => 'active',
                'facilities_summary' => 'Indoor Hall, Tribun Indoor, Area Parkir, Ruang Ganti, Mushola',
                'maps_embed_url' => 'https://www.google.com/maps?q=-6.3112,107.3088&output=embed',
                'latitude' => -6.3112000,
                'longitude' => 107.3088000,
            ],
        ];

        $gors = [];
        foreach ($gorsData as $gorData) {
            $gor = Gor::updateOrCreate(['code' => $gorData['code']], $gorData);
            $gors[$gorData['code']] = $gor;

            for ($day = 0; $day <= 6; $day++) {
                OperatingHour::updateOrCreate(
                    ['gor_id' => $gor->id, 'day_of_week' => $day],
                    ['open_time' => '08:00:00', 'close_time' => '22:00:00', 'is_closed' => false]
                );
            }

            for ($hour = 8; $hour < 22; $hour++) {
                TimeSlot::updateOrCreate(
                    ['gor_id' => $gor->id, 'start_time' => sprintf('%02d:00:00', $hour), 'end_time' => sprintf('%02d:00:00', $hour + 1)],
                    ['label' => sprintf('%02d.00 - %02d.00', $hour, $hour + 1), 'is_peak_hour' => $hour >= 17, 'is_active' => true]
                );
            }
        }

        $staffAssignments = [
            ['email' => 'admingor3@disparpora-karawang.go.id', 'gor' => 'GOR-01', 'position' => 'Kepala Pengelola Stadion Singaperbangsa'],
            ['email' => 'admingor1@disparpora-karawang.go.id', 'gor' => 'GOR-02', 'position' => 'Kepala Pengelola GOR Panatayudha'],
            ['email' => 'admingor2@disparpora-karawang.go.id', 'gor' => 'GOR-03', 'position' => 'Kepala Pengelola GOR Sport Hall Adiarsa'],
            ['email' => 'petugas1@disparpora-karawang.go.id', 'gor' => 'GOR-01', 'position' => 'Petugas Operasional'],
            ['email' => 'petugas2@disparpora-karawang.go.id', 'gor' => 'GOR-02', 'position' => 'Petugas Operasional'],
        ];

        foreach ($staffAssignments as $assign) {
            $user = User::where('email', $assign['email'])->first();
            if ($user) {
                GorStaff::updateOrCreate(
                    ['user_id' => $user->id, 'gor_id' => $gors[$assign['gor']]->id],
                    ['position' => $assign['position'], 'is_active' => true]
                );
            }
        }

        // Lapangan versi lama dari seeder sebelumnya: di-soft-delete (data booking terkait tetap aman).
        Court::whereIn('code', [
            'SGP-FT-01', 'SGP-FT-02', 'SGP-BK-01', 'SGP-VL-01', 'SGP-BD-01', 'SGP-BD-02',
            'PNT-BD-01', 'PNT-BD-02', 'PNT-BD-03', 'PNT-FT-01', 'PNT-SB-01', 'ADR-SB-01',
        ])->delete();

        // 'active' => bool menentukan status awal; admin dapat mengaktifkan lewat dashboard.
        $courtsByGor = [
            'GOR-01' => [
                ['cat' => 'sepak-bola', 'code' => 'SGP-SB-01', 'name' => 'Lapangan Sepak Bola Stadion Singaperbangsa', 'capacity' => 22, 'floor' => 'Rumput Alami', 'price' => 450000, 'active' => true],
                ['cat' => 'atletik', 'code' => 'SGP-AT-01', 'name' => 'Lintasan Atletik Stadion Singaperbangsa', 'capacity' => 100, 'floor' => 'Lintasan Atletik', 'price' => 150000, 'active' => true],
            ],
            'GOR-02' => [
                ['cat' => 'tenis', 'code' => 'PNT-TN-01', 'name' => 'Lapangan Tenis Outdoor 1', 'capacity' => 4, 'floor' => 'Hard Court Outdoor', 'price' => 60000, 'active' => true],
                ['cat' => 'tenis', 'code' => 'PNT-TN-02', 'name' => 'Lapangan Tenis Outdoor 2', 'capacity' => 4, 'floor' => 'Hard Court Outdoor', 'price' => 60000, 'active' => true],
                ['cat' => 'tenis', 'code' => 'PNT-TN-03', 'name' => 'Lapangan Tenis Outdoor 3', 'capacity' => 4, 'floor' => 'Hard Court Outdoor', 'price' => 60000, 'active' => true],
                ['cat' => 'basket', 'code' => 'PNT-BK-01', 'name' => 'Lapangan Basket Outdoor Panatayudha', 'capacity' => 16, 'floor' => 'Akrilik Outdoor', 'price' => 100000, 'active' => true],
                ['cat' => 'voli', 'code' => 'PNT-VL-01', 'name' => 'Lapangan Voli Outdoor Panatayudha', 'capacity' => 14, 'floor' => 'Akrilik Outdoor', 'price' => 70000, 'active' => true],
                ['cat' => 'panjat-tebing', 'code' => 'PNT-PT-01', 'name' => 'Fasilitas Panjat Tebing Panatayudha', 'capacity' => 10, 'floor' => 'Dinding Panjat', 'price' => 50000, 'active' => true],
            ],
            'GOR-03' => [
                ['cat' => 'basket', 'code' => 'ADR-BK-01', 'name' => 'Lapangan Basket Indoor Adiarsa', 'capacity' => 16, 'floor' => 'Lantai Indoor', 'price' => 150000, 'active' => true],
                ['cat' => 'voli', 'code' => 'ADR-VL-01', 'name' => 'Lapangan Voli Indoor Adiarsa', 'capacity' => 14, 'floor' => 'Lantai Indoor', 'price' => 100000, 'active' => true],
                ['cat' => 'serbaguna', 'code' => 'ADR-SV-01', 'name' => 'Gedung Olahraga Serbaguna Adiarsa', 'capacity' => 200, 'floor' => 'Lantai Indoor Serbaguna', 'price' => 400000, 'active' => true],
                ['cat' => 'badminton', 'code' => 'ADR-BD-01', 'name' => 'Badminton Court 1 Adiarsa (menunggu konfirmasi pengelola)', 'capacity' => 4, 'floor' => 'Lantai Indoor', 'price' => 60000, 'active' => false],
                ['cat' => 'badminton', 'code' => 'ADR-BD-02', 'name' => 'Badminton Court 2 Adiarsa (menunggu konfirmasi pengelola)', 'capacity' => 4, 'floor' => 'Lantai Indoor', 'price' => 60000, 'active' => false],
                ['cat' => 'badminton', 'code' => 'ADR-BD-03', 'name' => 'Badminton Court 3 Adiarsa (menunggu konfirmasi pengelola)', 'capacity' => 4, 'floor' => 'Lantai Indoor', 'price' => 60000, 'active' => false],
                ['cat' => 'futsal', 'code' => 'ADR-FT-01', 'name' => 'Lapangan Futsal 1 Adiarsa (menunggu konfirmasi pengelola)', 'capacity' => 14, 'floor' => 'Lantai Indoor', 'price' => 130000, 'active' => false],
                ['cat' => 'futsal', 'code' => 'ADR-FT-02', 'name' => 'Lapangan Futsal 2 Adiarsa (menunggu konfirmasi pengelola)', 'capacity' => 14, 'floor' => 'Lantai Indoor', 'price' => 130000, 'active' => false],
            ],
        ];

        foreach ($courtsByGor as $gorCode => $courtList) {
            $gor = $gors[$gorCode];
            foreach ($courtList as $item) {
                $court = Court::updateOrCreate(
                    ['code' => $item['code']],
                    [
                        'gor_id' => $gor->id,
                        'sport_category_id' => $categories[$item['cat']]->id,
                        'name' => $item['name'],
                        'capacity' => $item['capacity'],
                        'floor_type' => $item['floor'],
                        'status' => $item['active'] ? 'active' : 'inactive',
                        'description' => "{$item['name']} di {$gor->name}, dikelola oleh DISPARPORA Kabupaten Karawang.",
                        'base_price' => $item['price'],
                    ]
                );

                $rules = [
                    ['Tarif Reguler Weekday', 'weekday', '08:00:00', '17:00:00', $item['price'], 1],
                    ['Tarif Jam Sibuk (Malam)', 'all', '17:00:00', '22:00:00', $item['price'] + 20000, 5],
                    ['Tarif Weekend', 'weekend', '08:00:00', '22:00:00', $item['price'] + 25000, 3],
                ];
                foreach ($rules as [$name, $dayType, $start, $end, $price, $priority]) {
                    PricingRule::updateOrCreate(
                        ['court_id' => $court->id, 'name' => $name],
                        ['day_type' => $dayType, 'start_time' => $start, 'end_time' => $end, 'price_per_hour' => $price, 'extra_fee' => 0, 'discount_percent' => 0, 'priority' => $priority, 'is_active' => true]
                    );
                }
            }
        }
    }
}
