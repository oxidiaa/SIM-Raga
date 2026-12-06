@extends('layouts.dashboard')
@section('page-title', 'Manajemen Tarif Sewa')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 h-fit">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Tambah Aturan Tarif</h2>
        <form method="POST" action="{{ route('admin.pricing.store') }}" class="space-y-3">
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
                <label class="block text-xs font-bold mb-1">Nama Aturan (mis. Tarif Malam / Weekend)</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-bold mb-1">Tipe Hari</label>
                    <select name="day_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                        <option value="all">Semua Hari</option>
                        <option value="weekday">Weekday</option>
                        <option value="weekend">Weekend</option>
                        <option value="holiday">Hari Libur</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Prioritas</label>
                    <input type="number" name="priority" value="10" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-bold mb-1">Jam Mulai</label>
                    <input type="time" name="start_time" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Jam Selesai</label>
                    <input type="time" name="end_time" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-xs font-bold mb-1">Tarif/Jam</label>
                    <input type="number" name="price_per_hour" required class="w-full rounded-xl border border-slate-300 px-2 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Diskon %</label>
                    <input type="number" name="discount_percent" value="0" class="w-full rounded-xl border border-slate-300 px-2 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Extra Fee</label>
                    <input type="number" name="extra_fee" value="0" class="w-full rounded-xl border border-slate-300 px-2 py-2 text-xs">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700">Simpan Aturan Tarif</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] mb-4">Daftar Aturan Tarif Aktif</h2>
            <div class="space-y-3">
                @foreach($courts as $c)
                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="font-bold text-sm text-[#112d4e]">{{ $c->gor->name }} — {{ $c->name }} <span class="text-xs text-slate-400">(Dasar: Rp {{ number_format($c->base_price, 0, ',', '.') }})</span></p>
                        <div class="mt-2 space-y-1">
                            @foreach($c->pricingRules as $rule)
                                <div class="flex items-center justify-between text-xs bg-slate-50 px-3 py-2 rounded-lg">
                                    <span><strong>{{ $rule->name }}</strong> ({{ $rule->day_type }} {{ $rule->start_time ? substr($rule->start_time,0,5).'-'.substr($rule->end_time,0,5) : 'All day' }})</span>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-emerald-700">Rp {{ number_format($rule->price_per_hour, 0, ',', '.') }}</span>
                                        <form method="POST" action="{{ route('admin.pricing.destroy', $rule) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-rose-600 font-bold">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] mb-3">Riwayat Perubahan Tarif</h2>
            <div class="space-y-2 text-xs">
                @foreach($histories as $h)
                    <div class="flex items-center justify-between py-2 border-b border-slate-100">
                        <span><strong>{{ $h->court->name ?? '-' }}</strong> — {{ $h->reason }} ({{ $h->changedBy->name ?? 'Sistem' }})</span>
                        <span class="font-bold text-[#112d4e]">Rp {{ number_format($h->new_price, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
