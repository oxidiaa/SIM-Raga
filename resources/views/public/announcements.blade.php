@extends('layouts.public')
@section('title', 'Informasi & Pengumuman — SIM-RAGA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-[#112d4e]">Informasi & Pengumuman Resmi</h1>
        <p class="text-slate-500 mt-1">Pembaruan layanan, tarif, dan jadwal pemeliharaan fasilitas olahraga DISPARPORA Kab. Karawang.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($announcements as $item)
            <article class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 mb-3">{{ $item->category }}</span>
                    <h2 class="font-bold text-lg text-[#112d4e]">{{ $item->title }}</h2>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $item->content }}</p>
                </div>
                <p class="text-xs text-slate-400 mt-4 pt-4 border-t border-slate-100">Diterbitkan {{ $item->published_at?->format('d M Y H:i') }}</p>
            </article>
        @endforeach
    </div>

    <div class="mt-8">{{ $announcements->links() }}</div>
</div>
@endsection
