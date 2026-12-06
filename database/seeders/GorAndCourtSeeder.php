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

class GorAndCourtSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'Badminton', 'slug' => 'badminton', 'icon' => 'badminton', 'description' => 'Lapangan bulu tangkis standar nasional dengan pencahayaan LED dan karpet vinyl.'],
            ['name' => 'Futsal', 'slug' => 'futsal', 'icon' => 'futsal', 'description' => 'Lapangan futsal indoor dengan lantai interlock/vinyl berkualitas tinggi.'],
            ['name' => 'Basket', 'slug' => 'basket', 'icon' => 'basket', 'description' => 'Lapangan bola basket standar FIBA dengan ring hidrolik dan papan skor digital.'],
            ['name' => 'Sepak Bola', 'slug' => 'sepak-bola', 'icon' => 'sepak-bola', 'description' => 'Lapangan sepak bola berumput terawat dengan tribun penonton.'],
            ['name' => 'Voli', 'slug' => 'voli', 'icon' => 'voli', 'description' => 'Lapangan bola voli indoor dengan net standar kompetisi.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = SportCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $gorsData = [
            [
                'code' => 'GOR-01',
                'name' => 'GOR Panatayudha Karawang',
                'slug' => 'gor-panatayudha-karawang',
                'address' => 'Jl. Ahmad Yani No. 1, Nagasari, Kec. Karawang Barat, Kab. Karawang, Jawa Barat 41312',
                'description' => 'Gelanggang Olahraga utama di pusat Kota Karawang dengan fasilitas indoor dan outdoor lengkap untuk pembinaan atlet dan masyarakat umum.',
                'phone' => '(0267) 401234',
                'email' => 'panatayudha@disparpora-karawang.go.id',
                'status' => 'active',
                'facilities_summary' => 'Area Parkir Luas, Mushola, Toilet & Ruang Ganti, Kantin Sehat, Tribun Penonton, Wi-Fi Publik, P3K',
                'maps_embed_url' => 'https://www.google.com/maps?q=-6.3055,107.3025&output=embed',
                'latitude' => -6.3055000,
                'longitude' => 107.3025000,
            ],
            [
                'code' => 'GOR-02',
                'name' => 'GOR Adiarsa Karawang',
                'slug' => 'gor-adiarsa-karawang',
                'address' => 'Jl. Kertabumi, Adiarsa Barat, Kec. Karawang Barat, Kab. Karawang, Jawa Barat 41313',
                'description' => 'Pusat kegiatan olahraga komunitas Karawang dengan berbagai lapangan multifungsi yang nyaman dan terjangkau.',
                'phone' => '(0267) 405678',
                'email' => 'adiarsa@disparpora-karawang.go.id',
                'status' => 'active',
                'facilities_summary' => 'Parkir Motor & Mobil, Mushola, Kamar Bilas, Locker, Area Tunggu, Penerangan LED',
                'maps_embed_url' => 'https://www.google.com/maps?q=-6.3112,107.3088&output=embed',
                'latitude' => -6.3112000,
                'longitude' => 107.3088000,
            ],
            [
                'code' => 'GOR-03',
                'name' => 'GOR Singaperbangsa Karawang',
                'slug' => 'gor-singaperbangsa-karawang',
                'address' => 'Jl. Jenderal Sudirman, Sukaharja, Kec. Telukjambe Timur, Kab. Karawang, Jawa Barat 41361',
                'description' => 'Kompleks olahraga modern kebanggaan Kabupaten Karawang yang melayani pertandingan tingkat daerah hingga provinsi.',
                'phone' => '(0267) 409012',
                'email' => 'singaperbangsa@disparpora-karawang.go.id',
                'status' => 'active',
                'facilities_summary' => 'Stadion & Indoor Hall, Parkir Bus & Mobil, Ruang Medis, Mushola, Tribun VIP, Kantin',
                'maps_embed_url' => 'https://www.google.com/maps?q=-6.3228,107.2974&output=embed',
                'latitude' => -6.3228000,
                'longitude' => 107.2974000,
            ],
        ];

        $gors = [];
        foreach ($gorsData as $idx => $gorData) {
            $gor = Gor::updateOrCreate(['code' => $gorData['code']], $gorData);
            $gors[$idx + 1] = $gor;

            // Operating Hours: 08:00 - 22:00 setiap hari
            for ($day = 0; $day <= 6; $day++) {
                OperatingHour::updateOrCreate(
                    ['gor_id' => $gor->id, 'day_of_week' => $day],
                    ['open_time' => '08:00:00', 'close_time' => '22:00:00', 'is_closed' => false]
                );
            }

            // Time Slots: 08.00 - 22.00 per 1 jam
            for ($hour = 8; $hour < 22; $hour++) {
                $start = sprintf('%02d:00:00', $hour);
                $end = sprintf('%02d:00:00', $hour + 1);
                $label = sprintf('%02d.00 - %02d.00', $hour, $hour + 1);

                TimeSlot::updateOrCreate(
                    ['gor_id' => $gor->id, 'start_time' => $start, 'end_time' => $end],
                    [
                        'label' => $label,
                        'is_peak_hour' => $hour >= 17,
                        'is_active' => true,
                    ]
                );
            }
        }

        // Assign Admin GOR & Petugas
        $staffAssignments = [
            ['email' => 'admingor1@disparpora-karawang.go.id', 'gor' => $gors[1], 'position' => 'Kepala Pengelola GOR Panatayudha'],
            ['email' => 'admingor2@disparpora-karawang.go.id', 'gor' => $gors[2], 'position' => 'Kepala Pengelola GOR Adiarsa'],
            ['email' => 'admingor3@disparpora-karawang.go.id', 'gor' => $gors[3], 'position' => 'Kepala Pengelola GOR Singaperbangsa'],
            ['email' => 'petugas1@disparpora-karawang.go.id', 'gor' => $gors[1], 'position' => 'Petugas Operasional'],
            ['email' => 'petugas2@disparpora-karawang.go.id', 'gor' => $gors[2], 'position' => 'Petugas Operasional'],
        ];

        foreach ($staffAssignments as $assign) {
            $user = User::where('email', $assign['email'])->first();
            if ($user) {
                GorStaff::updateOrCreate(
                    ['user_id' => $user->id, 'gor_id' => $assign['gor']->id],
                    ['position' => $assign['position'], 'is_active' => true]
                );
            }
        }

        // Courts per GOR (5 categories x 3 GOR = 15 category-facilities, with multiple courts in categories)
        $courtTemplates = [
            'badminton' => ['count' => 3, 'capacity' => 4, 'floor' => 'Karpet Vinyl BWF', 'price' => 50000],
            'futsal' => ['count' => 2, 'capacity' => 14, 'floor' => 'Interlock PP / Vinyl', 'price' => 120000],
            'basket' => ['count' => 1, 'capacity' => 16, 'floor' => 'Parket Kayu / Akrilik', 'price' => 150000],
            'sepak-bola' => ['count' => 1, 'capacity' => 26, 'floor' => 'Rumput Alami Terawat', 'price' => 350000],
            'voli' => ['count' => 2, 'capacity' => 14, 'floor' => 'Karpet Taraflex', 'price' => 80000],
        ];

        foreach ($gors as $gorNum => $gor) {
            foreach ($courtTemplates as $catSlug => $tpl) {
                $cat = $categories[$catSlug];
                for ($i = 1; $i <= $tpl['count']; $i++) {
                    $code = sprintf('G%d-%s-%02d', $gorNum, strtoupper(substr($catSlug, 0, 3)), $i);
                    $name = $cat->name . ' Court ' . $i;
                    if ($catSlug === 'sepak-bola') {
                        $name = 'Lapangan Sepak Bola Utama ' . $i;
                    }

                    $court = Court::updateOrCreate(
                        ['code' => $code],
                        [
                            'gor_id' => $gor->id,
                            'sport_category_id' => $cat->id,
                            'name' => $name,
                            'capacity' => $tpl['capacity'],
                            'floor_type' => $tpl['floor'],
                            'status' => 'active',
                            'description' => $name . ' di ' . $gor->name . ' dengan standar kebersihan dan keamanan DISPARPORA Karawang.',
                            'base_price' => $tpl['price'],
                        ]
                    );

                    // Pricing Rules: Weekday, Weekend, Peak Hour
                    PricingRule::updateOrCreate(
                        ['court_id' => $court->id, 'name' => 'Tarif Reguler Weekday'],
                        [
                            'day_type' => 'weekday',
                            'start_time' => '08:00:00',
                            'end_time' => '17:00:00',
                            'price_per_hour' => $tpl['price'],
                            'extra_fee' => 0,
                            'discount_percent' => 0,
                            'priority' => 1,
                            'is_active' => true,
                        ]
                    );

                    PricingRule::updateOrCreate(
                        ['court_id' => $court->id, 'name' => 'Tarif Jam Sibuk (Malam)'],
                        [
                            'day_type' => 'all',
                            'start_time' => '17:00:00',
                            'end_time' => '22:00:00',
                            'price_per_hour' => $tpl['price'] + 20000,
                            'extra_fee' => 0,
                            'discount_percent' => 0,
                            'priority' => 5,
                            'is_active' => true,
                        ]
                    );

                    PricingRule::updateOrCreate(
                        ['court_id' => $court->id, 'name' => 'Tarif Weekend'],
                        [
                            'day_type' => 'weekend',
                            'start_time' => '08:00:00',
                            'end_time' => '22:00:00',
                            'price_per_hour' => $tpl['price'] + 25000,
                            'extra_fee' => 0,
                            'discount_percent' => 0,
                            'priority' => 3,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
