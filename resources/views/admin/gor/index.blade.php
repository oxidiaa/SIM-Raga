@extends('layouts.dashboard')
@section('page-title', 'Data Gelanggang Olahraga (GOR)')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="font-extrabold text-[#112d4e]">Daftar GOR</h2>
        @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.gor.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">+ Tambah GOR</a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">Kode</th>
                    <th class="py-3">Nama GOR</th>
                    <th class="py-3">Alamat</th>
                    <th class="py-3">Lapangan</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($gors as $g)
                    <tr>
                        <td class="py-3 font-bold text-[#112d4e]">{{ $g->code }}</td>
                        <td class="py-3 font-semibold">{{ $g->name }}</td>
                        <td class="py-3 text-xs text-slate-500 max-w-xs">{{ $g->address }}</td>
                        <td class="py-3">{{ $g->courts_count }} unit</td>
                        <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">{{ ucfirst($g->status) }}</span></td>
                        <td class="py-3 text-right space-x-2">
                            <a href="{{ route('admin.gor.edit', $g) }}" class="text-xs font-bold text-[#112d4e] hover:underline">Edit</a>
                            @if(auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.gor.destroy', $g) }}" class="inline" onsubmit="return confirm('Hapus GOR ini? Data booking tetap tersimpan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
