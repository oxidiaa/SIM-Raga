@extends('layouts.dashboard')
@section('page-title', 'Dashboard Pelanggan')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Booking</p>
            <p class="text-2xl font-extrabold text-[#112d4e] mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Menunggu Persetujuan</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Disetujui</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Selesai</p>
            <p class="text-2xl font-extrabold text-slate-700 mt-1">{{ $stats['completed'] }}</p>
        </div>
    </div>

    @if($notifications->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] mb-3">Notifikasi Terbaru</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach($notifications as $n)
                    <li class="py-2.5">
                        <p class="font-semibold text-[#112d4e]">{{ $n->title }} <span class="text-xs font-normal text-slate-400">&bull; {{ $n->created_at->diffForHumans() }}</span></p>
                        <p class="text-xs text-slate-600">{{ $n->message }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-extrabold text-[#112d4e]">Riwayat Booking Terakhir</h2>
            <a href="{{ route('booking.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">+ Booking Baru</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3">Kode</th>
                        <th class="py-3">GOR & Lapangan</th>
                        <th class="py-3">Jadwal</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Pembayaran</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentBookings as $b)
                        <tr>
                            <td class="py-3 font-bold text-[#112d4e]">{{ $b->booking_code }}</td>
                            <td class="py-3">
                                <p class="font-semibold">{{ $b->gor->name }}</p>
                                <p class="text-xs text-slate-500">{{ $b->details->first()?->court?->name }}</p>
                            </td>
                            <td class="py-3 text-xs">{{ $b->booking_date->format('d M Y') }}<br>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
                            <td class="py-3 font-bold">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                            <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span></td>
                            <td class="py-3 text-xs font-semibold">{{ $b->latestPayment?->statusLabel() ?? 'Belum Dibayar' }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('booking.show', $b->booking_code) }}" class="text-xs font-bold text-emerald-600 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-slate-400">Belum ada riwayat booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
