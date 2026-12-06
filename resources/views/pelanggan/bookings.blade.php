@extends('layouts.dashboard')
@section('page-title', 'Booking Saya')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex items-center gap-2">
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <option value="">Semua Status</option>
                @foreach(['pending' => 'Menunggu Pembayaran', 'confirmed' => 'Dikonfirmasi', 'checked_in' => 'Checked-In', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa', 'rejected' => 'Ditolak'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#112d4e] text-white text-xs font-bold">Filter</button>
        </form>
        <a href="{{ route('booking.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">+ Booking Lapangan</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">Kode</th>
                    <th class="py-3">GOR & Lapangan</th>
                    <th class="py-3">Tanggal & Jam</th>
                    <th class="py-3">Total</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $b)
                    <tr>
                        <td class="py-3 font-bold text-[#112d4e]">{{ $b->booking_code }}</td>
                        <td class="py-3">
                            <p class="font-semibold">{{ $b->gor->name }}</p>
                            <p class="text-xs text-slate-500">{{ $b->details->first()?->court?->name }}</p>
                        </td>
                        <td class="py-3 text-xs">{{ $b->booking_date->format('d M Y') }}<br>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }} WIB</td>
                        <td class="py-3 font-bold">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td class="py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span>
                            @if($b->refunds->isNotEmpty())
                                <span class="block text-[11px] text-amber-600 mt-1">Refund: {{ ucfirst($b->refunds->first()->status) }}</span>
                            @endif
                        </td>
                        <td class="py-3 text-right space-x-2">
                            <a href="{{ route('booking.show', $b->booking_code) }}" class="text-xs font-bold text-[#112d4e] hover:underline">Detail / Bayar</a>
                            <a href="{{ route('booking.invoice.pdf', $b->booking_code) }}" class="text-xs font-bold text-emerald-600 hover:underline">Invoice</a>
                            @if(in_array($b->status, ['pending', 'confirmed']))
                                <form method="POST" action="{{ route('pelanggan.bookings.cancel', $b) }}" class="inline" onsubmit="return confirm('Ajukan pembatalan booking ini?')">
                                    @csrf
                                    <input type="hidden" name="reason" value="Dibatalkan oleh pelanggan melalui dashboard.">
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-400">Tidak ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $bookings->links() }}</div>
</div>
@endsection
