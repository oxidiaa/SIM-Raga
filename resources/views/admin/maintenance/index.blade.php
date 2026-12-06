@extends('layouts.dashboard')
@section('page-title', 'Manajemen Maintenance Lapangan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 h-fit">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Blokir Jadwal Maintenance</h2>
        <form method="POST" action="{{ route('admin.maintenance.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold mb-1">Lapangan</label>
                <select name="court_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    @foreach($courts as $c)
                        <option value="{{ $c->id }}">{{ $c->gor->name }} — {{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tanggal</label>
                <input type="date" name="maintenance_date" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-bold mb-1">Jam Mulai</label>
                    <input type="time" name="start_time" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Jam Selesai</label>
                    <input type="time" name="end_time" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Alasan</label>
                <select name="reason_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="perawatan">Perawatan Rutin</option>
                    <option value="kerusakan">Perbaikan Kerusakan</option>
                    <option value="renovasi">Renovasi</option>
                    <option value="kegiatan_pemerintah">Kegiatan Resmi Pemerintah</option>
                    <option value="event_olahraga">Event Olahraga</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Keterangan</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700">Simpan Jadwal Maintenance</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Jadwal Maintenance Terdaftar</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3">Lapangan</th>
                        <th class="py-3">Tanggal & Jam</th>
                        <th class="py-3">Alasan</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($schedules as $m)
                        <tr>
                            <td class="py-3 font-semibold">{{ $m->court->name }}<br><span class="text-xs text-slate-500">{{ $m->court->gor->name }}</span></td>
                            <td class="py-3 text-xs">{{ $m->maintenance_date->format('d M Y') }}<br>{{ substr($m->start_time,0,5) }} - {{ substr($m->end_time,0,5) }}</td>
                            <td class="py-3 text-xs"><span class="font-bold">{{ ucfirst(str_replace('_', ' ', $m->reason_type)) }}</span><br>{{ $m->description }}</td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.maintenance.destroy', $m) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $schedules->links() }}</div>
    </div>
</div>
@endsection
