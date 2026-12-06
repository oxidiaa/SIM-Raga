@extends('layouts.public')
@section('title', 'Kalender Ketersediaan Lapangan — SIM-RAGA')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-[#112d4e]">Kalender Ketersediaan Lapangan</h1>
            <p class="text-slate-500 mt-1">Pantau jadwal terpesan, menunggu pembayaran, dan maintenance secara real-time.</p>
        </div>
        <a href="{{ route('booking.create') }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">
            Booking Lapangan &rarr;
        </a>
    </div>

    <!-- Filter & Legend -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <select id="filter-gor" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua GOR</option>
                @foreach($gors as $g)
                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                @endforeach
            </select>
            <select id="filter-sport" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Olahraga</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
            <select id="filter-court" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Lapangan</option>
                @foreach($courts as $ct)
                    <option value="{{ $ct->id }}">{{ $ct->gor->name }} — {{ $ct->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-wrap items-center gap-4 text-xs font-semibold pt-2 border-t border-slate-100">
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500"></span> Slot Kosong = Tersedia</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-600"></span> Sudah Dikonfirmasi</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-600"></span> Menunggu Pembayaran</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-500"></span> Maintenance</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div id="public-calendar"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gorEl = document.getElementById('filter-gor');
    const sportEl = document.getElementById('filter-sport');
    const courtEl = document.getElementById('filter-court');

    const calendar = new FullCalendar.Calendar(document.getElementById('public-calendar'), {
        initialView: 'timeGridWeek',
        locale: 'id',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
        slotMinTime: '08:00:00',
        slotMaxTime: '22:00:00',
        height: 'auto',
        events: function(info, successCallback, failureCallback) {
            const params = new URLSearchParams({
                start: info.startStr,
                end: info.endStr,
                gor_id: gorEl.value,
                sport_category_id: sportEl.value,
                court_id: courtEl.value,
            });
            fetch('{{ route("api.calendar.events") }}?' + params.toString())
                .then(r => r.json())
                .then(data => successCallback(data))
                .catch(err => failureCallback(err));
        }
    });
    calendar.render();

    [gorEl, sportEl, courtEl].forEach(el => el.addEventListener('change', () => calendar.refetchEvents()));
});
</script>
@endpush
