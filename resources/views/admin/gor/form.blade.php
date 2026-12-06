@extends('layouts.dashboard')
@section('page-title', $gor->exists ? 'Edit GOR: ' . $gor->name : 'Tambah GOR Baru')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ $gor->exists ? route('admin.gor.update', $gor) : route('admin.gor.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($gor->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode GOR</label>
                <input type="text" name="code" value="{{ old('code', $gor->code) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Operasional</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach(['active' => 'Aktif', 'maintenance' => 'Maintenance', 'inactive' => 'Nonaktif'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('status', $gor->status ?? 'active') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama GOR</label>
            <input type="text" name="name" value="{{ old('name', $gor->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('address', $gor->address) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $gor->description) }}</textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $gor->phone) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $gor->email) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Fasilitas Pendukung</label>
            <input type="text" name="facilities_summary" value="{{ old('facilities_summary', $gor->facilities_summary) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">URL Embed Google Maps</label>
            <input type="text" name="maps_embed_url" value="{{ old('maps_embed_url', $gor->maps_embed_url) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Foto Utama GOR (Opsional)</label>
            <input type="file" name="main_image" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">Simpan Data</button>
            <a href="{{ route('admin.gor.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
