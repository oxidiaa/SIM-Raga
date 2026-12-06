@extends('layouts.dashboard')
@section('page-title', 'Jadwal Operasional & Slot Waktu')

@section('content')
<div class="space-y-6">
    <form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 flex items-center gap-3">
        <label class="text-xs font-bold text-slate-600">Pilih GOR:</label>
        <select name="gor_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            @foreach($gors as $g)
                <option value="{{ $g->id }}" @selected($selectedGor?->id === $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
    </form>

    @if($selectedGor)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="font-extrabold text-[#112d4e] mb-4">Jam Operasional Mingguan</h2>
                <form method="POST" action="{{ route('admin.gor.operating-hours', $selectedGor) }}" class="space-y-3">
                    @csrf @method('PUT')
                    @foreach($selectedGor->operatingHours as $oh)
                        <div class="grid grid-cols-12 gap-2 items-center text-xs">
                            <span class="col-span-3 font-bold">{{ $oh->day_name }}</span>
                            <input type="time" name="hours[{{ $oh->day_of_week }}][open_time]" value="{{ substr($oh->open_time, 0, 5) }}" class="col-span-3 rounded-lg border border-slate-300 px-2 py-1.5">
                            <input type="time" name="hours[{{ $oh->day_of_week }}][close_time]" value="{{ substr($oh->close_time, 0, 5) }}" class="col-span-3 rounded-lg border border-slate-300 px-2 py-1.5">
                            <label class="col-span-3 inline-flex items-center gap-1 text-rose-600 font-semibold">
                                <input type="checkbox" name="hours[{{ $oh->day_of_week }}][is_closed]" @checked($oh->is_closed)> Tutup
                            </label>
                        </div>
                    @endforeach
                    <button type="submit" class="mt-3 px-5 py-2.5 rounded-xl bg-[#112d4e] text-white text-xs font-bold">Simpan Jam Operasional</button>
                </form>
            </div>

            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <h2 class="font-extrabold text-[#112d4e]">Slot Waktu Booking</h2>
                <form method="POST" action="{{ route('admin.gor.time-slots.store', $selectedGor) }}" class="grid grid-cols-4 gap-2 items-end">
                    @csrf
                    <div>
                        <label class="text-[11px] font-bold">Mulai</label>
                        <input type="time" name="start_time" required class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[11px] font-bold">Selesai</label>
                        <input type="time" name="end_time" required class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                    </div>
                    <label class="inline-flex items-center gap-1 text-xs font-semibold pb-2">
                        <input type="checkbox" name="is_peak_hour" value="1"> Jam Sibuk
                    </label>
                    <button type="submit" class="py-2 px-3 rounded-lg bg-emerald-600 text-white text-xs font-bold">+ Tambah</button>
                </form>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 pt-2 border-t border-slate-100">
                    @foreach($selectedGor->timeSlots as $slot)
                        <form method="POST" action="{{ route('admin.time-slots.toggle', $slot) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl border p-2.5 text-left text-xs transition {{ $slot->is_active ? 'border-emerald-300 bg-emerald-50/50' : 'border-slate-200 bg-slate-100 text-slate-400' }}">
                                <span class="font-bold block">{{ $slot->label }}</span>
                                <span class="text-[10px]">{{ $slot->is_active ? 'Aktif' : 'Nonaktif' }} {{ $slot->is_peak_hour ? '• Sibuk' : '' }}</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
