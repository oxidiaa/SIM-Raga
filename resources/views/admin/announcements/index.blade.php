@extends('layouts.dashboard')
@section('page-title', 'Pengumuman & Informasi Publik')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 h-fit">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Buat Pengumuman Baru</h2>
        <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold mb-1">Judul</label>
                <input type="text" name="title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kategori</label>
                <input type="text" name="category" value="Pengumuman Resmi" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Isi Pengumuman</label>
                <textarea name="content" rows="4" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold">Terbitkan</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
        <h2 class="font-extrabold text-[#112d4e]">Daftar Pengumuman</h2>
        @foreach($announcements as $a)
            <div class="border border-slate-200 rounded-xl p-4 flex items-start justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold text-emerald-600">{{ $a->category }}</span>
                    <h3 class="font-bold text-[#112d4e]">{{ $a->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1">{{ $a->content }}</p>
                </div>
                <form method="POST" action="{{ route('admin.announcements.destroy', $a) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                </form>
            </div>
        @endforeach
        {{ $announcements->links() }}
    </div>
</div>
@endsection
