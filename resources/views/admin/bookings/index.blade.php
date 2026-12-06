@extends('layouts.dashboard')
@section('page-title', 'Manajemen Booking')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama..." class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
        <select name="gor_id" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua GOR</option>
            @foreach($gors as $g)
                <option value="{{ $g->id }}" @selected(request('gor_id') == $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Status</option>
            @foreach(['pending', 'confirmed', 'rejected', 'checked_in', 'completed', 'cancelled', 'expired'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#112d4e] text-white text-xs font-bold">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">Kode</th>
                    <th class="py-3">Pemesan</th>
                    <th class="py-3">GOR & Lapangan</th>
                    <th class="py-3">Jadwal</th>
                    <th class="py-3">Total</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Pembayaran</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($bookings as $b)
                    <tr>
                        <td class="py-3 font-bold text-[#112d4e]"><a href="{{ route('booking.show', $b->booking_code) }}" class="hover:underline">{{ $b->booking_code }}</a></td>
                        <td class="py-3">{{ $b->customer_name }}<br><span class="text-xs text-slate-500">{{ $b->customer_whatsapp }}</span></td>
                        <td class="py-3 text-xs">{{ $b->gor->name }}<br>{{ $b->details->first()?->court?->name }}</td>
                        <td class="py-3 text-xs">{{ $b->booking_date->format('d M Y') }}<br>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
                        <td class="py-3 font-bold">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span></td>
                        <td class="py-3 text-xs font-semibold">{{ $b->latestPayment?->statusLabel() ?? 'Belum Dibayar' }}</td>
                        <td class="py-3 text-right">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="text-xs font-bold text-[#112d4e] hover:underline mr-2">Detail</a>
                            @if(in_array($b->status, ['pending', 'confirmed']))
                                <form method="POST" action="{{ route('admin.bookings.cancel', $b) }}" class="inline" onsubmit="return confirm('Batalkan booking ini?')">
                                    @csrf
                                    <input type="hidden" name="reason" value="Dibatalkan oleh Admin">
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $bookings->links() }}</div>
</div>
@endsection
