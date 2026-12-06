@extends('layouts.public')
@section('title', 'Cek Struk & Status Pesanan — SIM-RAGA')

@section('content')
<div class="max-w-lg mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 mb-3">
                Tanpa Login Akun
            </span>
            <h1 class="text-2xl font-extrabold text-[#112d4e]">Cek Struk & Barcode Pesanan</h1>
            <p class="text-sm text-slate-500 mt-1">Masukkan Kode Booking beserta Email atau Nomor WhatsApp yang digunakan saat memesan.</p>
        </div>

        <form method="POST" action="{{ route('booking.track.search') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Booking</label>
                <input type="text" name="booking_code" value="{{ old('booking_code') }}" placeholder="Contoh: SRG-20261206-0001" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono focus:border-[#112d4e] outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email atau Nomor WhatsApp Pemesan</label>
                <input type="text" name="contact" value="{{ old('contact') }}" placeholder="email@contoh.com atau 08xxxxxxxxxx" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] outline-none">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-[#112d4e] hover:bg-[#0b1f33] text-white font-bold text-sm transition shadow-sm">
                Tampilkan Struk & Barcode
            </button>
        </form>
    </div>
</div>
@endsection
