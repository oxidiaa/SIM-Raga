@extends('layouts.dashboard')
@section('page-title', $court->exists ? 'Edit Lapangan: ' . $court->name : 'Tambah Lapangan')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ $court->exists ? route('admin.courts.update', $court) : route('admin.courts.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($court->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">GOR</label>
                <select name="gor_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach($gors as $g)
                        <option value="{{ $g->id }}" @selected(old('gor_id', $court->gor_id) == $g->id)>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Olahraga</label>
                <select name="sport_category_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('sport_category_id', $court->sport_category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Lapangan</label>
                <input type="text" name="code" value="{{ old('code', $court->code) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lapangan</label>
                <input type="text" name="name" value="{{ old('name', $court->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kapasitas (Orang)</label>
                <input type="number" name="capacity" value="{{ old('capacity', $court->capacity ?? 10) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tarif Dasar / Jam (Rp)</label>
                <input type="number" name="base_price" value="{{ old('base_price', $court->base_price ?? 50000) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach(['active' => 'Aktif', 'maintenance' => 'Maintenance', 'inactive' => 'Nonaktif'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('status', $court->status ?? 'active') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Lantai</label>
            <input type="text" name="floor_type" value="{{ old('floor_type', $court->floor_type) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Foto Fasilitas (maks. 6 file, JPG/PNG/WEBP, 4MB)</label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $court->description) }}</textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">Simpan</button>
            <a href="{{ route('admin.courts.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@if($court->exists && $court->images->isNotEmpty())
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 mt-6">
    <h2 class="font-extrabold text-[#112d4e] mb-3 text-sm">Foto Fasilitas Tersimpan</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach($court->images as $img)
            <div class="relative rounded-xl overflow-hidden border border-slate-200">
                <img src="{{ $img->url }}" alt="Foto {{ $court->name }}" class="w-full h-28 object-cover">
                <form method="POST" action="{{ route('admin.courts.images.destroy', $img) }}" onsubmit="return confirm('Hapus foto ini?')" class="absolute top-1 right-1">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-2 py-1 rounded-lg bg-rose-600 text-white text-[10px] font-bold">Hapus</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
