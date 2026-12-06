@extends('layouts.public')
@section('title', 'Daftar Akun User — SIM-RAGA')

@section('content')
<div class="max-w-lg mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-extrabold text-[#112d4e]">Registrasi Akun User</h1>
            <p class="text-sm text-slate-500 mt-1">Opsional — buat akun untuk menyimpan riwayat reservasi di dashboard pribadi Anda</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] focus:ring-2 focus:ring-[#112d4e]/20 outline-none">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea name="address" rows="2" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] outline-none">{{ old('address') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] outline-none">
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition shadow-sm">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Sudah memiliki akun? <a href="{{ route('login') }}" class="font-bold text-[#112d4e] hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
