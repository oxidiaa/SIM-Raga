@extends('layouts.dashboard')
@section('page-title', 'Laporan & Analitik')

@section('content')
<div class="space-y-6">
    <!-- Filter & Export -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
            <div>
                <label class="block text-xs font-bold mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">GOR</label>
                <select name="gor_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua GOR</option>
                    @foreach($gors as $g)
                        <option value="{{ $g->id }}" @selected(request('gor_id') == $g->id)>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Olahraga</label>
                <select name="sport_category_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('sport_category_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua</option>
                    @foreach(['pending', 'confirmed', 'rejected', 'checked_in', 'completed', 'cancelled', 'expired'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-[#112d4e] text-white text-xs font-bold">Tampilkan</button>
        </form>

        <div class="flex flex-wrap gap-2 pt-3 border-t border-slate-100">
            <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700">Export PDF</a>
            <a href="{{ route('admin.reports.excel', request()->query()) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">Export Excel (.xlsx)</a>
            <button onclick="window.print()" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold hover:bg-slate-50">Print Laporan</button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Booking</p>
            <p class="text-2xl font-extrabold text-[#112d4e] mt-1">{{ $summary['total_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Booking Sukses</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $summary['confirmed_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Batal / Kedaluwarsa</p>
            <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $summary['cancelled_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Pendapatan</p>
            <p class="text-2xl font-extrabold text-[#112d4e] mt-1">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">Kode</th>
                    <th class="py-3">GOR & Lapangan</th>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">Pemesan</th>
                    <th class="py-3">Total</th>
                    <th class="py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($bookings as $b)
                    <tr>
                        <td class="py-3 font-bold">{{ $b->booking_code }}</td>
                        <td class="py-3 text-xs">{{ $b->gor->name }} — {{ $b->details->first()?->court?->name }}</td>
                        <td class="py-3 text-xs">{{ $b->booking_date->format('d M Y') }}</td>
                        <td class="py-3 text-xs">{{ $b->customer_name }}</td>
                        <td class="py-3 font-bold">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td class="py-3 text-xs">{{ $b->statusLabel() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
