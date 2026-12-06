@extends('layouts.dashboard')
@section('page-title', 'Data Lapangan')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2">
            <select name="gor_id" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <option value="">Semua GOR</option>
                @foreach($gors as $g)
                    <option value="{{ $g->id }}" @selected(request('gor_id') == $g->id)>{{ $g->name }}</option>
                @endforeach
            </select>
            <select name="sport_category_id" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <option value="">Semua Olahraga</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('sport_category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#112d4e] text-white text-xs font-bold">Filter</button>
        </form>
        <a href="{{ route('admin.courts.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">+ Tambah Lapangan</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">Kode</th>
                    <th class="py-3">Nama Lapangan</th>
                    <th class="py-3">GOR & Olahraga</th>
                    <th class="py-3">Tarif Dasar</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($courts as $court)
                    <tr>
                        <td class="py-3 font-bold text-[#112d4e]">{{ $court->code }}</td>
                        <td class="py-3 font-semibold">{{ $court->name }}</td>
                        <td class="py-3 text-xs">{{ $court->gor->name }}<br><span class="text-emerald-600 font-semibold">{{ $court->sportCategory->name }}</span></td>
                        <td class="py-3 font-bold">Rp {{ number_format($court->base_price, 0, ',', '.') }}/jam</td>
                        <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $court->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ ucfirst($court->status) }}</span></td>
                        <td class="py-3 text-right space-x-2">
                            <a href="{{ route('admin.courts.edit', $court) }}" class="text-xs font-bold text-[#112d4e] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.courts.destroy', $court) }}" class="inline" onsubmit="return confirm('Hapus lapangan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $courts->links() }}</div>
</div>
@endsection
