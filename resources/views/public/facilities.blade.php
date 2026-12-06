@extends('layouts.public')
@section('title', 'Fasilitas Olahraga — SIM-RAGA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-[#112d4e]">Jelajahi Fasilitas & Lapangan</h1>
        <p class="text-slate-500 mt-1">Filter lapangan berdasarkan GOR dan cabang olahraga di Kabupaten Karawang.</p>
    </div>

    <form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 mb-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <select name="gor_id" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Semua GOR</option>
            @foreach($gors as $g)
                <option value="{{ $g->id }}" @selected(request('gor_id') == $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
        <select name="category_id" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Semua Cabang Olahraga</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-[#112d4e] text-white font-semibold text-sm py-2.5 px-4 hover:bg-[#0b1f33]">Terapkan Filter</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courts as $court)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">{{ $court->sportCategory->name }}</span>
                        <span class="text-slate-400">{{ $court->code }}</span>
                    </div>
                    <h2 class="text-lg font-extrabold text-[#112d4e]">{{ $court->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $court->gor->name }}</p>
                    <p class="text-xs text-slate-600 mt-3">Lantai: {{ $court->floor_type ?? '-' }} • Kapasitas: {{ $court->capacity }} orang</p>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="font-extrabold text-[#112d4e]">Rp {{ number_format($court->base_price, 0, ',', '.') }}/jam</span>
                    <a href="{{ route('booking.create', ['gor_id' => $court->gor_id, 'category_id' => $court->sport_category_id, 'court_id' => $court->id]) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                        Booking
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-slate-200 text-slate-500">
                Tidak ada lapangan yang sesuai filter.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $courts->links() }}</div>
</div>
@endsection
