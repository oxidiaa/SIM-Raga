@extends('layouts.dashboard')
@section('page-title', 'Dashboard Petugas Lapangan')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Booking Hari Ini</p>
            <p class="text-2xl font-extrabold text-[#112d4e] mt-1">{{ $todayStats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Siap Check-In</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $todayStats['confirmed'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Sedang Bermain</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $todayStats['checked_in'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Selesai Hari Ini</p>
            <p class="text-2xl font-extrabold text-slate-700 mt-1">{{ $todayStats['completed'] }}</p>
        </div>
    </div>

    <!-- Search & Check-In Table -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking (SRG-...) atau nama pelanggan..."
                   class="flex-1 min-w-64 rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#112d4e] text-white text-sm font-bold">Cari Booking</button>
            @if(request('search'))
                <a href="{{ route('petugas.dashboard') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3">Kode</th>
                        <th class="py-3">Pelanggan</th>
                        <th class="py-3">Lapangan</th>
                        <th class="py-3">Jadwal</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-right">Aksi Kedatangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $b)
                        <tr>
                            <td class="py-3 font-bold text-[#112d4e]">{{ $b->booking_code }}</td>
                            <td class="py-3">
                                <p class="font-semibold">{{ $b->customer_name }}</p>
                                <p class="text-xs text-slate-500">{{ $b->customer_whatsapp }}</p>
                            </td>
                            <td class="py-3 text-xs">
                                <strong>{{ $b->details->first()?->court?->name }}</strong><br>{{ $b->gor->name }}
                            </td>
                            <td class="py-3 text-xs">{{ $b->booking_date->format('d M Y') }}<br>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
                            <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span></td>
                            <td class="py-3 text-right space-x-2">
                                @if($b->status === 'confirmed')
                                    <form method="POST" action="{{ route('petugas.checkin', $b) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">Check-In</button>
                                    </form>
                                @elseif($b->status === 'checked_in')
                                    <form method="POST" action="{{ route('petugas.complete', $b) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#112d4e] text-white text-xs font-bold hover:bg-[#0b1f33]">Selesaikan</button>
                                    </form>
                                @endif
                                <a href="{{ route('booking.show', $b->booking_code) }}" class="text-xs font-bold text-slate-600 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Tidak ada jadwal booking ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $bookings->links() }}</div>
    </div>

    <!-- Status Lapangan -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Informasi Status Lapangan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($courts as $c)
                <div class="rounded-xl border border-slate-200 p-3.5">
                    <p class="text-xs font-bold text-emerald-600">{{ $c->sportCategory->name }}</p>
                    <p class="font-bold text-sm text-[#112d4e]">{{ $c->name }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Status: <strong>{{ ucfirst($c->status) }}</strong></p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
