@extends('layouts.public')
@section('title', $gor->name . ' — SIM-RAGA')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-5 bg-gradient-to-br from-[#112d4e] to-[#1b4372] min-h-64 flex items-center justify-center text-white">
            @if($gor->main_image)
                <img src="{{ asset('storage/' . $gor->main_image) }}" alt="{{ $gor->name }}" class="w-full h-full object-cover">
            @else
                <div class="text-center p-8">
                    <span class="text-6xl">🏟️</span>
                    <p class="text-sm font-bold text-emerald-300 mt-2">{{ $gor->code }}</p>
                </div>
            @endif
        </div>
        <div class="lg:col-span-7 p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $gor->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $gor->status === 'active' ? 'Operasional' : ucfirst($gor->status) }}
                    </span>
                    <span class="text-xs text-slate-400">Kode: {{ $gor->code }}</span>
                </div>
                <h1 class="text-3xl font-extrabold text-[#112d4e] mt-3">{{ $gor->name }}</h1>
                <p class="text-sm text-slate-500 mt-1">{{ $gor->address }}</p>
                <p class="text-sm text-slate-700 mt-4 leading-relaxed">{{ $gor->description }}</p>

                <div class="mt-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Fasilitas Pendukung</h3>
                    <p class="text-sm text-slate-700">{{ $gor->facilities_summary ?? 'Parkir, Mushola, Toilet' }}</p>
                </div>
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('booking.create', ['gor_id' => $gor->id]) }}" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition">
                    Booking di GOR Ini &rarr;
                </a>
                <span class="px-4 py-3 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold">Telp: {{ $gor->phone ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Daftar Lapangan & Tarif -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-xl font-extrabold text-[#112d4e] mb-4">Daftar Lapangan & Tarif Sewa</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($gor->courts as $court)
                <div class="rounded-xl border border-slate-200 p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-emerald-600">{{ $court->sportCategory->name }}</span>
                            <span class="text-slate-400">{{ $court->code }}</span>
                        </div>
                        <h3 class="font-bold text-[#112d4e]">{{ $court->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Lantai: {{ $court->floor_type }} • Kapasitas: {{ $court->capacity }} org</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="font-extrabold text-[#112d4e] text-sm">Rp {{ number_format($court->base_price, 0, ',', '.') }}/jam</span>
                        <a href="{{ route('booking.create', ['gor_id' => $gor->id, 'category_id' => $court->sport_category_id, 'court_id' => $court->id]) }}" class="px-3 py-1.5 rounded-lg bg-[#112d4e] text-white text-xs font-semibold">
                            Pilih
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Jam Operasional & Lokasi Maps -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-lg font-extrabold text-[#112d4e] mb-4">Jam Operasional</h2>
            <div class="divide-y divide-slate-100 text-sm">
                @foreach($gor->operatingHours as $oh)
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="font-semibold text-slate-700">{{ $oh->day_name }}</span>
                        @if($oh->is_closed)
                            <span class="text-rose-600 font-semibold">Tutup</span>
                        @else
                            <span class="text-emerald-700 font-medium">{{ substr($oh->open_time, 0, 5) }} - {{ substr($oh->close_time, 0, 5) }} WIB</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-lg font-extrabold text-[#112d4e] mb-4">Lokasi Google Maps</h2>
            @if($gor->maps_embed_url)
                <iframe src="{{ $gor->maps_embed_url }}" class="w-full h-64 rounded-xl border border-slate-200" loading="lazy"></iframe>
            @else
                <div class="h-64 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 text-sm">Peta belum dikonfigurasi</div>
            @endif
        </div>
    </div>

    <!-- Kalender Ketersediaan GOR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-xl font-extrabold text-[#112d4e] mb-4">Kalender Ketersediaan {{ $gor->name }}</h2>
        <div id="gor-calendar"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('gor-calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'id',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
        slotMinTime: '08:00:00',
        slotMaxTime: '22:00:00',
        events: '{{ route("api.calendar.events", ["gor_id" => $gor->id]) }}',
        height: 'auto',
    });
    calendar.render();
});
</script>
@endpush
