@extends('layouts.dashboard')
@section('page-title', 'Kategori Olahraga')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 h-fit">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Tambah Kategori</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Cabang Olahraga</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">Simpan Kategori</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Daftar Kategori Olahraga</h2>
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">Nama</th>
                    <th class="py-3">Jumlah Lapangan</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($categories as $c)
                    <tr>
                        <td class="py-3 font-bold text-[#112d4e]">{{ $c->name }}</td>
                        <td class="py-3">{{ $c->courts_count }} unit</td>
                        <td class="py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $c->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="py-3 text-right">
                            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
