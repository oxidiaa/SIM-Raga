@extends('layouts.public')
@section('title', 'Verifikasi Reservasi — SIM-RAGA')

@section('content')
<div class="max-w-lg mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        @if($booking)
            @php($valid = in_array($booking->status, ['confirmed', 'checked_in', 'completed']))
            <div class="mx-auto w-14 h-14 rounded-full flex items-center justify-center text-2xl {{ $valid ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                {{ $valid ? '✓' : '!' }}
            </div>
            <h1 class="text-xl font-extrabold text-[#112d4e] mt-4">{{ $valid ? 'Reservasi Valid' : 'Reservasi Belum Disetujui / Tidak Aktif' }}</h1>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $booking->booking_code }}</p>

            <div class="mt-6 text-left text-sm space-y-2 bg-slate-50 rounded-xl p-4 border border-slate-100">
                <p><span class="text-slate-500">Status:</span> <strong>{{ $booking->statusLabel() }}</strong></p>
                <p><span class="text-slate-500">Pemesan:</span> <strong>{{ $maskedName }}</strong></p>
                <p><span class="text-slate-500">GOR:</span> <strong>{{ $booking->gor->name }}</strong></p>
                <p><span class="text-slate-500">Lapangan:</span> <strong>{{ $booking->details->first()?->court?->name }}</strong></p>
                <p><span class="text-slate-500">Tanggal:</span> <strong>{{ $booking->booking_date->format('d M Y') }}</strong></p>
                <p><span class="text-slate-500">Jam:</span> <strong>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</strong></p>
            </div>
        @else
            <div class="mx-auto w-14 h-14 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center text-2xl">✕</div>
            <h1 class="text-xl font-extrabold text-[#112d4e] mt-4">Reservasi Tidak Ditemukan</h1>
            <p class="text-sm text-slate-500 mt-1">Kode booking tidak terdaftar di sistem SIM-RAGA.</p>
        @endif
    </div>
</div>
@endsection
