@extends('layouts.public')
@section('title', 'Direktori Fasilitas Olahraga — SIM-RAGA Kabupaten Karawang')

@section('content')
<!-- Portal Header Banner (Dispora-style Directory Header) -->
<section class="bg-gradient-to-br from-[#0b1f33] via-[#112d4e] to-[#163d66] text-white py-12 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold mb-3">
                    Direktori Fasilitas & E-Booking Resmi
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Fasilitas Gelanggang Olahraga</h1>
                <p class="text-slate-200 text-sm sm:text-base mt-2">
                    Temukan arena dan lapangan olahraga di bawah pengelolaan DISPARPORA Kabupaten Karawang, cek ketersediaan jadwal real-time, dan lakukan reservasi daring.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('public.calendar') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-xs font-bold transition">
                    📅 Kalender Ketersediaan
                </a>
                <a href="{{ route('booking.create') }}" class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold shadow-sm transition">
                    + Booking Lapangan
                </a>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <form method="GET" action="{{ route('public.facilities') }}" class="mt-8 bg-white rounded-2xl p-3 shadow-lg grid grid-cols-1 md:grid-cols-12 gap-2.5 text-slate-800">
            <div class="md:col-span-5">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama lapangan, GOR, atau cabang olahraga..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:bg-white focus:border-[#112d4e] outline-none">
            </div>
            <div class="md:col-span-3">
                <select name="gor_id" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:bg-white outline-none">
                    <option value="">Semua GOR ({{ $gors->count() }})</option>
                    @foreach($gors as $g)
                        <option value="{{ $g->id }}" @selected(request('gor_id') == $g->id)>{{ $g->name }} ({{ $g->courts_count }})</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="category_id" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:bg-white outline-none">
                    <option value="">Semua Olahraga</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#112d4e] hover:bg-[#0b1f33] text-white font-bold text-sm py-2.5 px-4 transition">
                    Cari Arena
                </button>
                @if(request()->hasAny(['q', 'gor_id', 'category_id']))
                    <a href="{{ route('public.facilities') }}" class="rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>

<!-- Quick Category Pills & Main Directory -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8"
     x-data="facilityDirectory('{{ route('api.booking.slots') }}')">

    <!-- Category Filter Pills -->
    <div class="flex flex-wrap items-center gap-2">
        @php($icons = ['badminton' => '🏸', 'futsal' => '⚽', 'basket' => '🏀', 'sepak-bola' => '🥅', 'voli' => '🏐', 'tenis' => '🎾', 'atletik' => '🏃', 'panjat-tebing' => '🧗', 'serbaguna' => '🏛️'])
        <a href="{{ route('public.facilities', request()->except('category_id', 'page')) }}"
           class="px-4 py-2 rounded-full text-xs font-bold border transition {{ !request('category_id') ? 'bg-[#112d4e] text-white border-[#112d4e]' : 'bg-white text-slate-600 border-slate-200 hover:border-[#112d4e]' }}">
            Semua Cabang ({{ $courts->total() }})
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('public.facilities', array_merge(request()->except('page'), ['category_id' => $cat->id])) }}"
               class="px-4 py-2 rounded-full text-xs font-bold border transition inline-flex items-center gap-1.5 {{ request('category_id') == $cat->id ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-500' }}">
                <span>{{ $icons[$cat->slug] ?? '🏅' }}</span>
                <span>{{ $cat->name }}</span>
                <span class="opacity-75">({{ $cat->courts_count }})</span>
            </a>
        @endforeach
    </div>

    <!-- Facility Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courts as $court)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition overflow-hidden flex flex-col">
                <!-- Card Top Visual Banner -->
                <div class="h-36 bg-gradient-to-r from-[#112d4e] to-[#1b4372] p-5 flex flex-col justify-between text-white relative"
                     @if($court->cover_url) style="background-image: linear-gradient(rgba(11,31,51,.55), rgba(11,31,51,.8)), url('{{ $court->cover_url }}'); background-size: cover; background-position: center;" @endif>
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-lg bg-white/15 backdrop-blur text-[11px] font-bold">
                            {{ $icons[$court->sportCategory->slug] ?? '🏅' }} {{ $court->sportCategory->name }}
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500 text-white text-[10px] font-bold uppercase tracking-wide">
                            Tersedia
                        </span>
                    </div>
                    <div>
                        <p class="text-[11px] text-emerald-300 font-semibold">{{ $court->code }}</p>
                        <h2 class="text-lg font-extrabold leading-snug">{{ $court->name }}</h2>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div>
                            <a href="{{ route('public.gors.show', $court->gor->slug) }}" class="text-sm font-bold text-[#112d4e] hover:text-emerald-600 transition">
                                📍 {{ $court->gor->name }}
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $court->gor->address }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 rounded-xl p-3 border border-slate-100">
                            <div>
                                <span class="text-slate-400 block text-[10px] uppercase font-bold">Lantai</span>
                                <span class="font-semibold text-slate-700">{{ $court->floor_type ?? 'Standar' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kapasitas</span>
                                <span class="font-semibold text-slate-700">{{ $court->capacity }} Orang</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-1.5">
                            @foreach(array_slice(array_map('trim', explode(',', $court->gor->facilities_summary ?? 'Parkir, Mushola, Toilet')), 0, 3) as $fac)
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium">{{ $fac }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Tarif Retribusi Mulai</span>
                                <span class="text-base font-extrabold text-emerald-600">Rp {{ number_format($court->base_price, 0, ',', '.') }}<span class="text-xs font-normal text-slate-500">/jam</span></span>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-500">08.00 - 22.00 WIB</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="button"
                                    @click="openScheduleModal({{ $court->id }}, '{{ addslashes($court->name) }}', '{{ addslashes($court->gor->name) }}')"
                                    class="py-2.5 px-3 rounded-xl border border-slate-300 hover:border-[#112d4e] text-[#112d4e] text-xs font-bold transition">
                                Cek Jadwal
                            </button>
                            <a href="{{ route('booking.create', ['gor_id' => $court->gor_id, 'category_id' => $court->sport_category_id, 'court_id' => $court->id]) }}"
                               class="text-center py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                Booking
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-slate-200">
                <p class="text-slate-500 font-semibold">Tidak ada fasilitas yang sesuai dengan filter pencarian Anda.</p>
                <a href="{{ route('public.facilities') }}" class="inline-block mt-3 text-xs font-bold text-emerald-600 hover:underline">Tampilkan Semua Fasilitas</a>
            </div>
        @endforelse
    </div>

    <div>{{ $courts->links() }}</div>

    <!-- Quick Schedule Check Modal (Real-time Slot Preview) -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div @click.away="modalOpen = false" class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between border-b border-slate-100 pb-3">
                <div>
                    <p class="text-xs font-bold text-emerald-600 uppercase">Cek Ketersediaan Real-Time</p>
                    <h3 class="text-lg font-extrabold text-[#112d4e]" x-text="modalCourtName"></h3>
                    <p class="text-xs text-slate-500" x-text="modalGorName"></p>
                </div>
                <button @click="modalOpen = false" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500 font-bold">✕</button>
            </div>

            <div class="flex items-center gap-3">
                <label class="text-xs font-bold text-slate-700">Tanggal:</label>
                <input type="date" x-model="modalDate" min="{{ date('Y-m-d') }}" @change="fetchModalSlots()"
                       class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm font-semibold">
            </div>

            <div x-show="loadingSlots" class="py-6 text-center text-sm text-slate-500">Memuat jadwal tersedia...</div>
            <div x-show="!loadingSlots && !isOpen" class="p-4 rounded-xl bg-amber-50 text-amber-800 text-sm" x-text="closedReason"></div>

            <div x-show="!loadingSlots && isOpen" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                <template x-for="slot in modalSlots" :key="slot.id">
                    <div :class="{
                            'border-emerald-300 bg-emerald-50/50 text-slate-800': slot.status === 'available',
                            'border-amber-200 bg-amber-50 text-amber-800': slot.status === 'pending',
                            'border-rose-200 bg-rose-50 text-rose-800': slot.status === 'booked',
                            'border-slate-200 bg-slate-100 text-slate-400': slot.status === 'maintenance' || slot.status === 'past'
                         }"
                         class="rounded-xl border p-2.5 text-xs">
                        <p class="font-extrabold" x-text="slot.label"></p>
                        <p class="mt-0.5 font-semibold" x-text="slot.is_selectable ? 'Rp ' + Number(slot.price).toLocaleString('id-ID') : slot.status_label"></p>
                    </div>
                </template>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button @click="modalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Tutup</button>
                <a :href="'{{ route('booking.create') }}?court_id=' + modalCourtId" class="px-5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">
                    Lanjut Booking &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function facilityDirectory(slotsUrl) {
    return {
        modalOpen: false,
        modalCourtId: null,
        modalCourtName: '',
        modalGorName: '',
        modalDate: '{{ date("Y-m-d") }}',
        modalSlots: [],
        loadingSlots: false,
        isOpen: true,
        closedReason: '',

        openScheduleModal(courtId, courtName, gorName) {
            this.modalCourtId = courtId;
            this.modalCourtName = courtName;
            this.modalGorName = gorName;
            this.modalOpen = true;
            this.fetchModalSlots();
        },
        fetchModalSlots() {
            this.loadingSlots = true;
            fetch(`${slotsUrl}?court_id=${this.modalCourtId}&date=${this.modalDate}`)
                .then(r => r.json())
                .then(data => {
                    this.isOpen = data.is_open;
                    this.closedReason = data.reason || '';
                    this.modalSlots = data.slots || [];
                })
                .finally(() => this.loadingSlots = false);
        }
    }
}
</script>
@endpush
