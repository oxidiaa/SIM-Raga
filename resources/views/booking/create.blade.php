@extends('layouts.public')
@section('title', 'Booking Lapangan Olahraga — SIM-RAGA')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
     x-data="bookingWizard({
        initialGorId: {{ $selectedGorId ?? 'null' }},
        initialCategoryId: {{ $selectedCategoryId ?? 'null' }},
        initialCourtId: {{ $selectedCourtId ?? 'null' }},
        courtsUrl: '{{ route('api.booking.courts') }}',
        slotsUrl: '{{ route('api.booking.slots') }}'
     })">
    <div class="mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Reservasi Online — Tanpa Wajib Akun</span>
        <h1 class="text-3xl font-extrabold text-[#112d4e] mt-1">Booking Lapangan Olahraga</h1>
        <p class="text-sm text-slate-500 mt-1">Pemesanan dapat dilakukan langsung tanpa harus login/registrasi. Struk & barcode pesanan akan langsung muncul di layar serta dikirim ke Email dan WhatsApp Anda.</p>
    </div>

    <form method="POST" action="{{ route('booking.store') }}" class="space-y-6">
        @csrf
        <input type="hidden" name="gor_id" :value="gorId">
        <input type="hidden" name="court_id" :value="courtId">
        <input type="hidden" name="booking_date" :value="bookingDate">
        <template x-for="slotId in selectedSlotIds" :key="slotId">
            <input type="hidden" name="time_slot_ids[]" :value="slotId">
        </template>

        <!-- STEP 1: PILIH GOR -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-extrabold text-[#112d4e] mb-4">1. Pilih Gelanggang Olahraga (GOR)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($gors as $g)
                    <button type="button" @click="selectGor({{ $g->id }}, '{{ addslashes($g->name) }}')"
                            :class="gorId == {{ $g->id }} ? 'border-emerald-600 bg-emerald-50/50 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-slate-300'"
                            class="text-left rounded-xl border p-4 transition">
                        <p class="font-bold text-[#112d4e] text-sm">{{ $g->name }}</p>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $g->address }}</p>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- STEP 2: PILIH OLAHRAGA -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs" x-show="gorId" x-cloak>
            <h2 class="text-base font-extrabold text-[#112d4e] mb-4">2. Pilih Cabang Olahraga</h2>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @foreach($categories as $c)
                    <button type="button" @click="selectCategory({{ $c->id }}, '{{ addslashes($c->name) }}')"
                            :class="categoryId == {{ $c->id }} ? 'border-emerald-600 bg-emerald-50 text-emerald-800 ring-2 ring-emerald-500/20' : 'border-slate-200 text-slate-700 hover:border-slate-300'"
                            class="rounded-xl border p-3.5 text-center font-bold text-sm transition">
                        {{ $c->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- STEP 3: PILIH LAPANGAN -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs" x-show="gorId && categoryId" x-cloak>
            <h2 class="text-base font-extrabold text-[#112d4e] mb-4">3. Pilih Unit Lapangan</h2>
            <div x-show="loadingCourts" class="text-sm text-slate-500 py-4">Memuat daftar lapangan...</div>
            <div x-show="!loadingCourts && courts.length === 0" class="text-sm text-amber-600 py-4">Belum ada lapangan aktif untuk kategori ini di GOR terpilih.</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" x-show="!loadingCourts && courts.length > 0">
                <template x-for="court in courts" :key="court.id">
                    <button type="button" @click="selectCourt(court)"
                            :class="courtId == court.id ? 'border-emerald-600 bg-emerald-50/60 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-slate-300'"
                            class="text-left rounded-xl border p-4 transition">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-emerald-700" x-text="court.code"></span>
                            <span class="text-slate-400" x-text="'Kap. ' + court.capacity + ' org'"></span>
                        </div>
                        <p class="font-bold text-[#112d4e] text-sm" x-text="court.name"></p>
                        <p class="text-xs text-slate-500 mt-1" x-text="court.floor_type || '-'"></p>
                        <p class="text-xs font-extrabold text-emerald-600 mt-2" x-text="'Mulai Rp ' + formatRp(court.base_price) + '/jam'"></p>
                    </button>
                </template>
            </div>
        </div>

        <!-- STEP 4 & 5: PILIH TANGGAL & SLOT JAM -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5" x-show="courtId" x-cloak>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-end">
                <div>
                    <h2 class="text-base font-extrabold text-[#112d4e] mb-2">4. Pilih Tanggal</h2>
                    <input type="date" x-model="bookingDate" min="{{ date('Y-m-d') }}" @change="fetchSlots()"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold focus:border-[#112d4e] outline-none">
                </div>
                <div class="text-xs text-slate-500 flex flex-wrap gap-3">
                    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded bg-white border border-emerald-500"></span> Tersedia</span>
                    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded bg-emerald-600"></span> Dipilih</span>
                    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded bg-amber-100 border border-amber-300"></span> Menunggu Bayar</span>
                    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded bg-rose-100 border border-rose-300"></span> Terpesan</span>
                    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded bg-slate-200"></span> Maintenance/Lewat</span>
                </div>
            </div>

            <div>
                <h2 class="text-base font-extrabold text-[#112d4e] mb-3">5. Pilih Jam Bermain (Real-Time)</h2>
                <div x-show="loadingSlots" class="text-sm text-slate-500 py-4">Memeriksa ketersediaan slot waktu...</div>
                <div x-show="!loadingSlots && !isOpen" class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm" x-text="closedReason"></div>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-3" x-show="!loadingSlots && isOpen">
                    <template x-for="slot in slots" :key="slot.id">
                        <button type="button"
                                :disabled="!slot.is_selectable"
                                @click="toggleSlot(slot)"
                                :class="{
                                    'bg-emerald-600 text-white border-emerald-700 shadow-sm': selectedSlotIds.includes(slot.id),
                                    'bg-white text-slate-800 border-emerald-400 hover:bg-emerald-50': slot.is_selectable && !selectedSlotIds.includes(slot.id),
                                    'bg-amber-50 text-amber-700 border-amber-200 cursor-not-allowed opacity-80': slot.status === 'pending',
                                    'bg-rose-50 text-rose-700 border-rose-200 cursor-not-allowed opacity-80': slot.status === 'booked',
                                    'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed': slot.status === 'maintenance' || slot.status === 'past'
                                }"
                                class="rounded-xl border p-3 text-left transition">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold" x-text="slot.label"></span>
                                <span x-show="slot.is_peak_hour" class="text-[9px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-700 font-bold">Sibuk</span>
                            </div>
                            <div class="mt-1 text-[11px] font-semibold" x-text="slot.is_selectable ? 'Rp ' + formatRp(slot.price) : slot.status_label"></div>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- STEP 6: ISI DATA BOOKING -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs" x-show="selectedSlotIds.length > 0" x-cloak>
            <h2 class="text-base font-extrabold text-[#112d4e] mb-4">6. Data Pemesan & Metode Pembayaran</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pemesan</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#112d4e]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="customer_whatsapp" value="{{ old('customer_whatsapp', auth()->user()->phone ?? '') }}" placeholder="08xxxxxxxxxx" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#112d4e]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#112d4e]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kegiatan</label>
                    <input type="text" name="activity_type" value="{{ old('activity_type', 'Latihan Rutin / Pertandingan Persahabatan') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#112d4e]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Peserta</label>
                    <input type="number" name="participant_count" value="{{ old('participant_count', 4) }}" min="1" max="500" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#112d4e]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#112d4e]">
                        <option value="bank_transfer">Transfer Bank (Verifikasi Admin)</option>
                        <option value="qris">QRIS</option>
                        <option value="cash_on_site">Pembayaran Langsung di Lokasi</option>
                        <option value="midtrans">Payment Gateway (Midtrans)</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#112d4e]">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- STEP 7 & 8: RINGKASAN & KONFIRMASI -->
        <div class="bg-[#0b1f33] text-white rounded-2xl p-6 shadow-md" x-show="selectedSlotIds.length > 0" x-cloak>
            <h2 class="text-base font-extrabold text-emerald-400 mb-4">7. Ringkasan Booking</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm pb-5 border-b border-white/10">
                <div>
                    <span class="text-xs text-slate-400 block">GOR</span>
                    <span class="font-bold" x-text="gorName"></span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Olahraga & Lapangan</span>
                    <span class="font-bold" x-text="categoryName + ' — ' + courtName"></span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Tanggal & Durasi</span>
                    <span class="font-bold" x-text="bookingDate + ' (' + selectedSlotIds.length + ' jam)'"></span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Jam Terpilih</span>
                    <span class="font-bold" x-text="selectedTimeRange()"></span>
                </div>
            </div>
            <div class="pt-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs text-slate-300 block">Total Biaya Sewa</span>
                    <span class="text-2xl font-extrabold text-emerald-400" x-text="'Rp ' + formatRp(totalPrice())"></span>
                </div>
                <button type="submit" class="px-8 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm shadow-lg transition">
                    8. Konfirmasi Booking &rarr;
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function bookingWizard(config) {
    return {
        gorId: config.initialGorId,
        gorName: '',
        categoryId: config.initialCategoryId,
        categoryName: '',
        courtId: config.initialCourtId,
        courtName: '',
        courts: [],
        loadingCourts: false,
        bookingDate: '{{ date("Y-m-d") }}',
        slots: [],
        loadingSlots: false,
        isOpen: true,
        closedReason: '',
        selectedSlotIds: [],

        init() {
            if (this.gorId && this.categoryId) {
                this.fetchCourts(true);
            }
        },
        selectGor(id, name) {
            this.gorId = id;
            this.gorName = name;
            this.courtId = null;
            this.selectedSlotIds = [];
            this.slots = [];
            if (this.categoryId) this.fetchCourts();
        },
        selectCategory(id, name) {
            this.categoryId = id;
            this.categoryName = name;
            this.courtId = null;
            this.selectedSlotIds = [];
            this.slots = [];
            if (this.gorId) this.fetchCourts();
        },
        fetchCourts(autoSelect = false) {
            this.loadingCourts = true;
            fetch(`${config.courtsUrl}?gor_id=${this.gorId}&sport_category_id=${this.categoryId}`)
                .then(r => r.json())
                .then(data => {
                    this.courts = data.courts || [];
                    if (autoSelect && this.courtId) {
                        const found = this.courts.find(c => c.id == this.courtId);
                        if (found) this.selectCourt(found);
                    }
                })
                .finally(() => this.loadingCourts = false);
        },
        selectCourt(court) {
            this.courtId = court.id;
            this.courtName = court.name;
            this.selectedSlotIds = [];
            this.fetchSlots();
        },
        fetchSlots() {
            if (!this.courtId || !this.bookingDate) return;
            this.loadingSlots = true;
            this.selectedSlotIds = [];
            fetch(`${config.slotsUrl}?court_id=${this.courtId}&date=${this.bookingDate}`)
                .then(r => r.json())
                .then(data => {
                    this.isOpen = data.is_open;
                    this.closedReason = data.reason || '';
                    this.slots = data.slots || [];
                })
                .finally(() => this.loadingSlots = false);
        },
        toggleSlot(slot) {
            if (!slot.is_selectable) return;
            const idx = this.selectedSlotIds.indexOf(slot.id);
            if (idx > -1) {
                this.selectedSlotIds.splice(idx, 1);
            } else {
                this.selectedSlotIds.push(slot.id);
            }
        },
        selectedSlotsList() {
            return this.slots.filter(s => this.selectedSlotIds.includes(s.id));
        },
        selectedTimeRange() {
            const list = this.selectedSlotsList();
            if (!list.length) return '-';
            return list[0].start_time + ' - ' + list[list.length - 1].end_time + ' WIB';
        },
        totalPrice() {
            return this.selectedSlotsList().reduce((sum, s) => sum + Number(s.price), 0);
        },
        formatRp(num) {
            return Number(num || 0).toLocaleString('id-ID');
        }
    }
}
</script>
@endpush
