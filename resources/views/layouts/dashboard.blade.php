<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — SIM-RAGA Karawang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased" x-data="{ sidebarOpen: true, mobileSidebar: false }">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside :class="[sidebarOpen ? 'w-64' : 'w-20', mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
               class="fixed lg:sticky top-0 left-0 z-40 h-screen bg-[#0b1f33] text-slate-200 flex flex-col transition-all duration-200 shrink-0">
            <div class="h-16 flex items-center justify-between px-4 border-b border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-extrabold text-sm shrink-0">SR</div>
                    <div x-show="sidebarOpen" class="truncate">
                        <span class="block font-bold text-white text-sm leading-none">SIM-RAGA</span>
                        <span class="block text-[10px] text-emerald-400 mt-0.5">DISPARPORA Karawang</span>
                    </div>
                </a>
                <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:block p-1.5 rounded-lg hover:bg-white/10 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
                @php($user = auth()->user())
                @if($user->isSuperAdmin() || $user->isAdminGor())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin-gor.dashboard') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>📊</span><span x-show="sidebarOpen">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.gor.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.gor.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>🏟️</span><span x-show="sidebarOpen">Data GOR</span>
                    </a>
                    @if($user->isSuperAdmin())
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <span>🏅</span><span x-show="sidebarOpen">Kategori Olahraga</span>
                        </a>
                    @endif
                    <a href="{{ route('admin.courts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.courts.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>🏸</span><span x-show="sidebarOpen">Data Lapangan</span>
                    </a>
                    <a href="{{ route('admin.schedules.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.schedules.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>⏰</span><span x-show="sidebarOpen">Jadwal Operasional</span>
                    </a>
                    <a href="{{ route('admin.pricing.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.pricing.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>💰</span><span x-show="sidebarOpen">Tarif Sewa</span>
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bookings.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>📅</span><span x-show="sidebarOpen">Data Reservasi</span>
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.payments.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>💳</span><span x-show="sidebarOpen">Pembayaran</span>
                    </a>
                    <a href="{{ route('admin.maintenance.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.maintenance.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>🔧</span><span x-show="sidebarOpen">Jadwal Libur & Penutupan</span>
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>📈</span><span x-show="sidebarOpen">Laporan</span>
                    </a>
                    @if($user->isSuperAdmin())
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <span>👥</span><span x-show="sidebarOpen">Data Pengguna</span>
                        </a>
                        <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.announcements.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <span>📢</span><span x-show="sidebarOpen">Pengumuman</span>
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <span>⚙️</span><span x-show="sidebarOpen">Pengaturan Sistem</span>
                        </a>
                        <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.activity-logs.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                            <span>🛡️</span><span x-show="sidebarOpen">Log Aktivitas</span>
                        </a>
                    @endif
                @elseif($user->isPetugas())
                    <a href="{{ route('petugas.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('petugas.dashboard') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>📋</span><span x-show="sidebarOpen">Jadwal & Check-In</span>
                    </a>
                    <a href="{{ route('public.calendar') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition hover:bg-white/10 text-slate-300">
                        <span>📅</span><span x-show="sidebarOpen">Kalender Lapangan</span>
                    </a>
                @else
                    <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('pelanggan.dashboard') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>🏠</span><span x-show="sidebarOpen">Dashboard</span>
                    </a>
                    <a href="{{ route('booking.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition hover:bg-white/10 text-slate-300">
                        <span>➕</span><span x-show="sidebarOpen">Booking Lapangan</span>
                    </a>
                    <a href="{{ route('pelanggan.bookings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('pelanggan.bookings') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>🎫</span><span x-show="sidebarOpen">Booking Saya</span>
                    </a>
                    <a href="{{ route('pelanggan.payments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('pelanggan.payments') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>💳</span><span x-show="sidebarOpen">Pembayaran</span>
                    </a>
                    <a href="{{ route('pelanggan.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('pelanggan.profile') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-white/10 text-slate-300' }}">
                        <span>👤</span><span x-show="sidebarOpen">Profil Saya</span>
                    </a>
                @endif
            </nav>

            <div class="p-3 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-rose-300 hover:bg-rose-500/15 transition text-sm font-medium">
                        <span>🚪</span><span x-show="sidebarOpen">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button @click="mobileSidebar = !mobileSidebar" class="lg:hidden p-2 rounded-lg hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-bold text-[#112d4e] truncate">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-[#112d4e] hidden sm:inline">Lihat Portal Publik &rarr;</a>
                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                        <div class="w-8 h-8 rounded-full bg-[#112d4e] text-white flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="hidden sm:block text-right">
                            <p class="text-xs font-bold text-slate-800 leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-emerald-600 font-medium mt-0.5">{{ auth()->user()->role->display_name ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>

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
                Swal.fire({ icon: 'error', title: 'Terjadi Kesalahan', text: @json($errors->first()), confirmButtonColor: '#112d4e' });
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>
