@extends('layouts.public')
@section('title', 'Masuk — SIM-RAGA Kabupaten Karawang')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 mb-3">
                DISPARPORA Kab. Karawang
            </span>
            <h1 class="text-2xl font-extrabold text-[#112d4e]">Masuk ke SIM-RAGA</h1>
            <p class="text-sm text-slate-500 mt-1">Akses portal reservasi & manajemen GOR</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] focus:ring-2 focus:ring-[#112d4e]/20 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] focus:ring-2 focus:ring-[#112d4e]/20 outline-none">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#112d4e]">
                    Ingat saya
                </label>
                <a href="{{ route('password.request') }}" class="font-semibold text-emerald-600 hover:underline">Lupa kata sandi?</a>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-[#112d4e] hover:bg-[#0b1f33] text-white font-bold text-sm transition shadow-sm">
                Masuk Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-emerald-600 hover:underline">Daftar Akun User</a>
            <span class="block text-xs text-slate-400 mt-1">Atau <a href="{{ route('booking.create') }}" class="underline text-[#112d4e] font-semibold">pesan langsung tanpa akun</a></span>
        </p>

        <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500 space-y-1">
            <p class="font-semibold text-slate-700">Akun Demo 3 Role (Password: <code class="bg-slate-100 px-1 rounded">password</code>):</p>
            <p>Superadmin: <code class="bg-slate-100 px-1 rounded">superadmin@disparpora-karawang.go.id</code></p>
            <p>Admin: <code class="bg-slate-100 px-1 rounded">admin1@disparpora-karawang.go.id</code></p>
            <p>User: <code class="bg-slate-100 px-1 rounded">user@example.com</code></p>
        </div>
    </div>
</div>
@endsection
