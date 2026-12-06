@extends('layouts.public')
@section('title', 'SIM-RAGA — Sistem Informasi Manajemen dan Reservasi GOR Kabupaten Karawang')

@section('content')
<!-- 1. Hero Section -->
<section class="relative bg-gradient-to-br from-[#0b1f33] via-[#112d4e] to-[#163d66] text-white overflow-hidden">
    <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#10b981_1px,transparent_1px)] [background-size:24px_24px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-emerald-300">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Layanan Publik Resmi DISPARPORA Kabupaten Karawang
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Booking Lapangan Olahraga Kini Lebih Mudah
            </h1>
            <p class="text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                Temukan dan pesan fasilitas olahraga di Kabupaten Karawang secara online, cepat, dan transparan.
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('booking.create') }}" class="px-6 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm shadow-lg shadow-emerald-950/30 transition">
                    Booking Sekarang &rarr;
                </a>
                <a href="{{ route('public.facilities') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm transition">
                    Jelajahi Fasilitas
                </a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <div class="rounded-2xl bg-white/10 border border-white/15 p-6 backdrop-blur-sm space-y-4">
                <div class="aspect-video rounded-xl bg-gradient-to-tr from-emerald-600/30 to-sky-500/20 border border-white/15 flex flex-col items-center justify-center text-center p-6">
                    <span class="text-4xl mb-2">🏟️</span>
                    <p class="font-bold text-white text-lg">3 Gelanggang Olahraga Unggulan</p>
                    <p class="text-xs text-slate-300 mt-1">Singaperbangsa • Panatayudha • Adiarsa</p>
                </div>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-white/10 rounded-xl p-3">
                        <span class="block text-emerald-300 font-bold text-sm">Real-Time</span>
                        <span class="text-slate-300">Cek slot & anti double booking</span>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3">
                        <span class="block text-emerald-300 font-bold text-sm">E-Invoice PDF</span>
                        <span class="text-slate-300">Bukti reservasi resmi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pencarian GOR & Fasilitas -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-30">
    <form method="GET" action="{{ route('public.facilities') }}" class="bg-white rounded-2xl shadow-lg border border-slate-200 p-3 grid grid-cols-1 md:grid-cols-12 gap-2.5">
        <input type="text" name="q" placeholder="Cari GOR atau fasilitas (mis. tenis, voli, basket)..." class="md:col-span-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:bg-white focus:border-[#112d4e]">
        <select name="gor_id" class="md:col-span-3 rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm outline-none">
            <option value="">Semua GOR</option>
            @foreach($gors as $g)
                <option value="{{ $g->id }}">{{ $g->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="md:col-span-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm py-3 transition">Cari Fasilitas</button>
    </form>
</section>

<!-- 2. Statistik Jumlah GOR & Fasilitas -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 relative z-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Gelanggang Olahraga</p>
            <p class="text-3xl font-extrabold text-[#112d4e] mt-1">{{ $stats['total_gor'] }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Lokasi strategis Karawang</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Cabang Olahraga</p>
            <p class="text-3xl font-extrabold text-[#112d4e] mt-1">{{ $stats['total_categories'] }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Jenis olahraga dengan lapangan aktif</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Unit Lapangan Aktif</p>
            <p class="text-3xl font-extrabold text-[#112d4e] mt-1">{{ $stats['total_courts'] }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Siap digunakan masyarakat</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Reservasi</p>
            <p class="text-3xl font-extrabold text-[#112d4e] mt-1">{{ $stats['total_bookings'] }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Tercatat di sistem</p>
        </div>
    </div>
</section>

<!-- 3. Daftar GOR -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Fasilitas Daerah</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#112d4e] mt-1">Daftar Gelanggang Olahraga</h2>
        </div>
        <a href="{{ route('public.gors') }}" class="text-sm font-bold text-[#112d4e] hover:text-emerald-600 transition">Lihat Semua GOR &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($gors as $gor)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="h-44 bg-gradient-to-br from-[#112d4e] to-[#1b4372] relative flex items-center justify-center text-white">
                    @if($gor->main_image)
                        <img src="{{ asset('storage/' . $gor->main_image) }}" alt="{{ $gor->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="text-center p-4">
                            <span class="text-4xl">🏟️</span>
                            <p class="text-xs font-semibold text-emerald-300 mt-2">{{ $gor->code }}</p>
                        </div>
                    @endif
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $gor->status === 'active' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                        {{ $gor->status === 'active' ? 'Operasional' : ucfirst($gor->status) }}
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-lg font-extrabold text-[#112d4e]">{{ $gor->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $gor->address }}</p>
                    <p class="text-sm text-slate-600 mt-3 line-clamp-2 flex-1">{{ $gor->description }}</p>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span><strong>{{ $gor->courts_count }}</strong> Unit Lapangan</span>
                        <span>08.00 - 22.00 WIB</span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <a href="{{ route('public.gors.show', $gor->slug) }}" class="text-center py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                            Lihat Detail
                        </a>
                        <a href="{{ route('booking.create', ['gor_id' => $gor->id]) }}" class="text-center py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-xs hover:bg-emerald-700 transition">
                            Booking
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- 4. Kategori Olahraga -->
<section class="bg-white border-y border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Cabang Olahraga</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#112d4e] mt-1">Pilih Kategori Olahraga</h2>
            <p class="text-sm text-slate-500 mt-2">Tersedia {{ $categories->count() }} cabang olahraga di GOR Kabupaten Karawang.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @php($icons = ['badminton' => '🏸', 'futsal' => '⚽', 'basket' => '🏀', 'sepak-bola' => '🥅', 'voli' => '🏐', 'tenis' => '🎾', 'atletik' => '🏃', 'panjat-tebing' => '🧗', 'serbaguna' => '🏛️'])
            @foreach($categories as $cat)
                <a href="{{ route('public.facilities', ['category_id' => $cat->id]) }}" class="group rounded-2xl border border-slate-200 p-5 text-center hover:border-emerald-500 hover:shadow-sm transition bg-slate-50/50">
                    <div class="text-3xl mb-2">{{ $icons[$cat->slug] ?? '🏅' }}</div>
                    <h3 class="font-bold text-[#112d4e] group-hover:text-emerald-600 transition">{{ $cat->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $cat->courts_count }} Lapangan</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. Lapangan Populer -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Rekomendasi</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#112d4e] mt-1">Lapangan Populer</h2>
        </div>
        <a href="{{ route('public.facilities') }}" class="text-sm font-bold text-[#112d4e] hover:text-emerald-600">Semua Lapangan &rarr;</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($popularCourts as $court)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between hover:shadow-sm transition">
                <div>
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-navy-900/5 text-[#112d4e] font-semibold">{{ $court->sportCategory->name }}</span>
                        <span class="text-slate-400">{{ $court->code }}</span>
                    </div>
                    <h3 class="font-bold text-lg text-[#112d4e]">{{ $court->name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $court->gor->name }}</p>
                    <p class="text-xs text-slate-600 mt-2">Lantai: {{ $court->floor_type ?? '-' }} • Kapasitas: {{ $court->capacity }} orang</p>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                        <span class="font-extrabold text-emerald-600">Rp {{ number_format($court->base_price, 0, ',', '.') }}/jam</span>
                    </div>
                    <a href="{{ route('booking.create', ['gor_id' => $court->gor_id, 'category_id' => $court->sport_category_id, 'court_id' => $court->id]) }}" class="px-4 py-2 rounded-xl bg-[#112d4e] text-white text-xs font-semibold hover:bg-[#0b1f33] transition">
                        Pesan
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- 6. Cara Melakukan Booking & 7. Keunggulan Layanan -->
<section id="cara-booking" class="bg-[#0b1f33] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Panduan Cepat</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold mt-1">Cara Melakukan Booking</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['01', 'Pilih GOR & Lapangan', 'Tentukan GOR, cabang olahraga, serta unit lapangan yang diinginkan.'],
                ['02', 'Pilih Tanggal & Jam', 'Lihat ketersediaan slot secara real-time dan pilih durasi bermain.'],
                ['03', 'Konfirmasi & Bayar', 'Isi data pemesan dan selesaikan pembayaran via Transfer, QRIS, atau Loket.'],
                ['04', 'Check-In di Lokasi', 'Tunjukkan kode booking atau E-Tiket PDF kepada petugas GOR saat tiba.'],
            ] as [$step, $title, $desc])
                <div class="rounded-2xl bg-white/5 border border-white/10 p-6">
                    <span class="inline-block text-2xl font-extrabold text-emerald-400 mb-3">{{ $step }}</span>
                    <h3 class="font-bold text-lg mb-2">{{ $title }}</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 pt-12 border-t border-white/10 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-start gap-3">
                <span class="text-2xl">🔒</span>
                <div>
                    <h4 class="font-bold">Anti Double Booking</h4>
                    <p class="text-xs text-slate-300 mt-1">Sistem penguncian slot otomatis mencegah bentrok jadwal antar pemesan.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">📄</span>
                <div>
                    <h4 class="font-bold">Transparansi Tarif Daerah</h4>
                    <p class="text-xs text-slate-300 mt-1">Tarif sewa sesuai ketentuan resmi Pemerintah Kabupaten Karawang.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-2xl">⚡</span>
                <div>
                    <h4 class="font-bold">Notifikasi & E-Tiket Instan</h4>
                    <p class="text-xs text-slate-300 mt-1">Unduh invoice dan bukti reservasi PDF langsung setelah booking.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Informasi & Pengumuman -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Berita & Pengumuman</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#112d4e] mt-1">Informasi Terbaru</h2>
        </div>
        <a href="{{ route('public.announcements') }}" class="text-sm font-bold text-[#112d4e] hover:text-emerald-600">Semua Informasi &rarr;</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($announcements as $item)
            <article class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 mb-3">{{ $item->category }}</span>
                    <h3 class="font-bold text-lg text-[#112d4e] leading-snug">{{ $item->title }}</h3>
                    <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $item->content }}</p>
                </div>
                <p class="text-xs text-slate-400 mt-4">{{ $item->published_at?->format('d M Y') }}</p>
            </article>
        @endforeach
    </div>
</section>

<!-- 9. FAQ -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="text-center mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Tanya Jawab</span>
        <h2 class="text-2xl font-extrabold text-[#112d4e] mt-1">Pertanyaan Umum (FAQ)</h2>
    </div>
    <div class="space-y-3" x-data="{ active: 1 }">
        @foreach([
            [1, 'Bagaimana cara melakukan pembayaran booking lapangan?', 'Anda dapat memilih metode Transfer Bank BJB, QRIS, pembayaran langsung di loket GOR, atau payment gateway jika diaktifkan.'],
            [2, 'Berapa lama batas waktu pembayaran setelah booking dibuat?', 'Batas waktu pembayaran adalah 60 menit sejak booking dibuat. Jika melewati batas waktu, slot otomatis dilepas kembali.'],
            [3, 'Apakah jadwal yang sedang dalam proses maintenance bisa dipesan?', 'Tidak. Sistem otomatis memblokir jadwal yang sedang dalam pemeliharaan atau kegiatan resmi pemerintah daerah.'],
            [4, 'Apakah saya bisa membatalkan booking?', 'Ya, pelanggan dapat mengajukan pembatalan melalui Dashboard Pelanggan sesuai kebijakan H-1 DISPARPORA Kabupaten Karawang.'],
        ] as [$id, $q, $a])
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <button @click="active = active === {{ $id }} ? null : {{ $id }}" class="w-full px-5 py-4 text-left flex items-center justify-between font-semibold text-sm text-[#112d4e]">
                    <span>{{ $q }}</span>
                    <span x-text="active === {{ $id }} ? '−' : '+'" class="text-lg text-emerald-600"></span>
                </button>
                <div x-show="active === {{ $id }}" x-cloak class="px-5 pb-4 text-sm text-slate-600">
                    {{ $a }}
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
