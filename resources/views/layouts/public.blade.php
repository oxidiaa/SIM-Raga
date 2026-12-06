<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM-RAGA — DISPARPORA Kabupaten Karawang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased flex flex-col min-h-screen">
    <!-- Top Government Strip -->
    <div class="bg-[#0b1f33] text-slate-200 text-xs py-2 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                <span class="font-medium">Portal Resmi Layanan Digital DISPARPORA Kabupaten Karawang</span>
            </div>
            <div class="flex items-center gap-4 text-slate-300">
                <span>Layanan Informasi: (0267) 401234</span>
                <span class="hidden sm:inline">|</span>
                <a href="{{ route('public.calendar') }}" class="hover:text-emerald-400 transition">Cek Kalender Ketersediaan</a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <!-- Official Logo Placeholder (Pemkab Karawang & DISPARPORA) -->
                    <div class="flex items-center gap-1.5">
                        <div class="w-10 h-10 rounded-xl bg-[#112d4e] text-white flex flex-col items-center justify-center text-[9px] font-bold leading-tight border border-emerald-500/40 shadow-sm" title="Slot Logo Pemkab Karawang">
                            <span>PEMKAB</span>
                            <span class="text-emerald-400">KRW</span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-extrabold text-sm shadow-sm">
                            SR
                        </div>
                    </div>
                    <div>
                        <span class="block text-lg font-extrabold tracking-tight text-[#112d4e] leading-none">SIM-RAGA</span>
                        <span class="block text-[11px] font-medium text-slate-500 mt-0.5">DISPARPORA Kab. Karawang</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-[#112d4e] transition {{ request()->routeIs('home') ? 'text-[#112d4e]' : '' }}">Beranda</a>
                    <a href="{{ route('public.gors') }}" class="hover:text-[#112d4e] transition {{ request()->routeIs('public.gors*') ? 'text-[#112d4e]' : '' }}">Daftar GOR</a>
                    <a href="{{ route('public.facilities') }}" class="hover:text-[#112d4e] transition {{ request()->routeIs('public.facilities') ? 'text-[#112d4e]' : '' }}">Fasilitas</a>
                    <a href="{{ route('public.calendar') }}" class="hover:text-[#112d4e] transition {{ request()->routeIs('public.calendar') ? 'text-[#112d4e]' : '' }}">Kalender</a>
                    <a href="{{ route('booking.track') }}" class="hover:text-[#112d4e] transition {{ request()->routeIs('booking.track') ? 'text-[#112d4e]' : '' }}">Cek Pesanan</a>
                    <a href="{{ route('public.announcements') }}" class="hover:text-[#112d4e] transition {{ request()->routeIs('public.announcements') ? 'text-[#112d4e]' : '' }}">Informasi</a>
                    <a href="{{ route('home') }}#kontak" class="hover:text-[#112d4e] transition">Kontak</a>
                </nav>

                <div class="hidden lg:flex items-center gap-3">
                    <a href="{{ route('booking.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                        Booking Sekarang
                    </a>
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="px-4 py-2 rounded-xl bg-[#112d4e] hover:bg-[#0b1f33] text-white text-sm font-semibold transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl border border-slate-300 hover:border-[#112d4e] text-slate-700 text-sm font-semibold transition">
                            Masuk / Daftar
                        </a>
                    @endauth
                </div>

                <button @click="open = !open" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile menu -->
            <div x-show="open" x-cloak class="lg:hidden pb-4 space-y-2 border-t border-slate-100 pt-3">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Beranda</a>
                <a href="{{ route('public.gors') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Daftar GOR</a>
                <a href="{{ route('public.facilities') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Fasilitas</a>
                <a href="{{ route('public.calendar') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Kalender</a>
                <a href="{{ route('booking.track') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Cek Pesanan</a>
                <a href="{{ route('public.announcements') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Informasi</a>
                <div class="pt-2 flex flex-col gap-2">
                    <a href="{{ route('booking.create') }}" class="w-full text-center px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold">Booking Sekarang</a>
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="w-full text-center px-4 py-2.5 rounded-xl bg-[#112d4e] text-white text-sm font-semibold">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Masuk / Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Resmi DISPARPORA -->
    <footer id="kontak" class="bg-[#0b1f33] text-slate-300 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-[10px] font-bold text-white text-center">
                        <span>LOGO</span>
                        <span class="text-emerald-400">PEMDA</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/20 flex flex-col items-center justify-center text-[10px] font-bold text-white text-center">
                        <span>LOGO</span>
                        <span class="text-emerald-400">DISPAR</span>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg">SIM-RAGA Kabupaten Karawang</h3>
                        <p class="text-xs text-emerald-400">Dinas Pariwisata, Pemuda dan Olahraga</p>
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                    Sistem Informasi Manajemen dan Reservasi Gelanggang Olahraga resmi Pemerintah Kabupaten Karawang untuk pelayanan publik yang cepat, transparan, dan akuntabel.
                </p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Tautan Cepat</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('public.gors') }}" class="hover:text-emerald-400 transition">Daftar GOR</a></li>
                    <li><a href="{{ route('public.facilities') }}" class="hover:text-emerald-400 transition">Fasilitas Olahraga</a></li>
                    <li><a href="{{ route('public.calendar') }}" class="hover:text-emerald-400 transition">Kalender Ketersediaan</a></li>
                    <li><a href="{{ route('booking.create') }}" class="hover:text-emerald-400 transition">Booking Lapangan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Kontak Instansi</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li>Jl. Jenderal Ahmad Yani No. 1, Karawang Barat, Kab. Karawang</li>
                    <li>Telp: (0267) 401234</li>
                    <li>Email: disparpora@karawangkab.go.id</li>
                    <li>Jam Layanan: 08.00 - 22.00 WIB</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} DISPARPORA Kabupaten Karawang — SIM-RAGA. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 4000 });
            });
        </script>
    @endif
    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({ icon: 'error', title: 'Perhatian', text: @json($errors->first()), confirmButtonColor: '#112d4e' });
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>
