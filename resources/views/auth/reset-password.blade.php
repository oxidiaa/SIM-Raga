@extends('layouts.public')
@section('title', 'Reset Kata Sandi — SIM-RAGA')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <h1 class="text-2xl font-extrabold text-[#112d4e] text-center">Buat Kata Sandi Baru</h1>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4 mt-6">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#112d4e]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#112d4e]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#112d4e]">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm">Simpan Kata Sandi</button>
        </form>
    </div>
</div>
@endsection
