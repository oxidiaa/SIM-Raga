@extends('layouts.public')
@section('title', 'Lupa Kata Sandi — SIM-RAGA')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <h1 class="text-2xl font-extrabold text-[#112d4e] text-center">Lupa Kata Sandi</h1>
        <p class="text-sm text-slate-500 mt-1 text-center">Masukkan email akun Anda untuk menerima tautan reset.</p>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4 mt-6">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#112d4e] outline-none">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-[#112d4e] hover:bg-[#0b1f33] text-white font-bold text-sm">Kirim Tautan Reset</button>
        </form>
        <p class="text-center text-sm mt-5"><a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:underline">&larr; Kembali ke Login</a></p>
    </div>
</div>
@endsection
