@extends('layouts.public')
@section('title', 'Daftar GOR Kabupaten Karawang — SIM-RAGA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-[#112d4e]">Daftar Gelanggang Olahraga (GOR)</h1>
        <p class="text-slate-500 mt-1">Pilih GOR di Kabupaten Karawang untuk melihat detail fasilitas dan jadwal tersedia.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($gors as $gor)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="h-48 bg-gradient-to-br from-[#112d4e] to-[#1b4372] flex items-center justify-center text-white relative">
                    @if($gor->main_image)
                        <img src="{{ asset('storage/' . $gor->main_image) }}" alt="{{ $gor->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-5xl">🏟️</span>
                    @endif
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-bold {{ $gor->status === 'active' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                        {{ $gor->status === 'active' ? 'Aktif' : ucfirst($gor->status) }}
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h2 class="text-xl font-extrabold text-[#112d4e]">{{ $gor->name }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $gor->address }}</p>
                    <p class="text-sm text-slate-600 mt-3 flex-1">{{ $gor->description }}</p>

                    <div class="mt-4 flex flex-wrap gap-1.5">
                        @foreach($gor->courts->pluck('sportCategory.name')->unique() as $sport)
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">{{ $sport }}</span>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span><strong>{{ $gor->courts_count }}</strong> Unit Lapangan</span>
                        <span>08.00 - 22.00 WIB</span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <a href="{{ route('public.gors.show', $gor->slug) }}" class="text-center py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50">Lihat Detail</a>
                        <a href="{{ route('booking.create', ['gor_id' => $gor->id]) }}" class="text-center py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-xs hover:bg-emerald-700">Booking</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
