@extends('layouts.dashboard')
@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('pelanggan.profile.update') }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat</label>
            <textarea name="address" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('address', $user->address) }}</textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#112d4e] text-white text-sm font-bold hover:bg-[#0b1f33]">Simpan Perubahan</button>
    </form>
</div>
@endsection
