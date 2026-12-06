@extends('layouts.dashboard')
@section('page-title', 'Detail Reservasi ' . $booking->booking_code)

@section('content')
<div class="space-y-6 max-w-5xl">
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase text-emerald-600">Nomor Booking</p>
                <h2 class="text-2xl font-extrabold text-[#112d4e]">{{ $booking->booking_code }}</h2>
                <p class="text-xs text-slate-500 mt-1">Dibuat {{ $booking->created_at->format('d M Y H:i') }} WIB</p>
            </div>
            <span class="px-3 py-1.5 rounded-full text-xs font-bold border {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6 text-sm">
            <div class="space-y-1.5">
                <h3 class="text-xs font-bold uppercase text-slate-400">Pemesan</h3>
                <p><strong>{{ $booking->customer_name }}</strong></p>
                <p>{{ $booking->customer_whatsapp }} &bull; {{ $booking->customer_email }}</p>
                <p class="text-slate-600">{{ $booking->activity_type }} ({{ $booking->participant_count }} peserta)</p>
                @if($booking->notes)<p class="text-slate-500 text-xs">Catatan: {{ $booking->notes }}</p>@endif
            </div>
            <div class="space-y-1.5">
                <h3 class="text-xs font-bold uppercase text-slate-400">Fasilitas</h3>
                <p><strong>{{ $booking->gor->name }}</strong></p>
                <p>{{ $booking->booking_date->format('d M Y') }} &bull; {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} jam)</p>
                <p class="font-extrabold text-[#112d4e] text-lg">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>

        <table class="w-full text-sm text-left mt-6">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr><th class="py-2">Lapangan</th><th class="py-2">Jenis</th><th class="py-2">Slot</th><th class="py-2 text-right">Tarif</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($booking->details as $d)
                    <tr>
                        <td class="py-2 font-semibold">{{ $d->court->name }}</td>
                        <td class="py-2">{{ $d->court->sportCategory->name }}</td>
                        <td class="py-2">{{ substr($d->start_time, 0, 5) }} - {{ substr($d->end_time, 0, 5) }}</td>
                        <td class="py-2 text-right">Rp {{ number_format($d->price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($booking->cancellation_reason)
            <p class="mt-4 text-xs p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800">Alasan: {{ $booking->cancellation_reason }}</p>
        @endif
        @if($booking->approved_at)
            <p class="mt-4 text-xs text-slate-500">Disetujui {{ $booking->approved_at->format('d M Y H:i') }} oleh {{ $booking->approver->name ?? '-' }}</p>
        @endif
    </div>

    @can('approve', $booking)
        @if($booking->status === 'pending')
            <div class="bg-white rounded-2xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="space-y-3">
                    @csrf
                    <h3 class="font-extrabold text-[#112d4e]">Setujui Reservasi</h3>
                    <p class="text-xs text-slate-500">Slot akan dikonfirmasi dan pelanggan diberi notifikasi.</p>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">Setujui Booking</button>
                </form>
                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="space-y-3">
                    @csrf
                    <h3 class="font-extrabold text-[#112d4e]">Tolak Reservasi</h3>
                    <textarea name="reason" required rows="2" placeholder="Alasan penolakan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold">Tolak Booking</button>
                </form>
            </div>
        @endif
    @endcan

    @can('checkIn', $booking)
        @if(in_array($booking->status, ['confirmed', 'checked_in']))
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="font-extrabold text-[#112d4e]">Verifikasi Kedatangan & Check-In</h3>
                    <p class="text-xs text-slate-500">Gunakan tombol ini setelah memindai barcode/QR struk pemesan di lokasi GOR.</p>
                </div>
                @if($booking->status === 'confirmed')
                    <form method="POST" action="{{ route('admin.bookings.checkin', $booking) }}">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">Check-In Pemesan</button>
                    </form>
                @elseif($booking->status === 'checked_in')
                    <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#112d4e] hover:bg-[#0b1f33] text-white text-sm font-bold">Tandai Selesai</button>
                    </form>
                @endif
            </div>
        @endif
    @endcan

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h3 class="font-extrabold text-[#112d4e] mb-3">Pembayaran</h3>
        @forelse($booking->payments as $p)
            <div class="flex flex-wrap items-center justify-between gap-3 border border-slate-200 rounded-xl p-4 mb-3 text-sm">
                <div>
                    <p class="font-bold text-[#112d4e]">{{ $p->invoice_number }} &bull; {{ $p->methodLabel() }}</p>
                    <p class="text-xs text-slate-500">Rp {{ number_format($p->amount, 0, ',', '.') }} &bull; <strong>{{ $p->statusLabel() }}</strong>
                        @if($p->verifier) &bull; diverifikasi {{ $p->verifier->name }} @endif</p>
                    @if($p->rejection_reason)<p class="text-xs text-rose-600">Alasan: {{ $p->rejection_reason }}</p>@endif
                    @if($p->proof_file)<a href="{{ asset('storage/' . $p->proof_file) }}" target="_blank" class="text-xs font-bold text-emerald-600 hover:underline">Lihat Bukti Pembayaran</a>@endif
                </div>
                @can('verify', $p)
                    @if(in_array($p->status, ['pending', 'unpaid']))
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('admin.payments.verify', $p) }}">@csrf
                                <button class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">Verifikasi Lunas</button></form>
                            <form method="POST" action="{{ route('admin.payments.reject', $p) }}">@csrf
                                <input type="hidden" name="rejection_reason" value="Bukti pembayaran tidak valid.">
                                <button class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold">Tolak</button></form>
                        </div>
                    @endif
                @endcan
            </div>
        @empty
            <p class="text-sm text-slate-400">Belum ada data pembayaran.</p>
        @endforelse
    </div>

    <a href="{{ route('admin.bookings.index') }}" class="inline-block text-sm font-bold text-[#112d4e] hover:underline">&larr; Kembali ke Data Reservasi</a>
</div>
@endsection
