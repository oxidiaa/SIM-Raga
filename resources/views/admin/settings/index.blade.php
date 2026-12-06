@extends('layouts.dashboard')
@section('page-title', 'Pengaturan Website')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
        @csrf @method('PUT')
        @foreach($settings as $s)
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ $s->label ?? $s->key }}</label>
                <input type="text" name="settings[{{ $s->key }}]" value="{{ $s->value }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        @endforeach
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#112d4e] text-white text-sm font-bold hover:bg-[#0b1f33]">Simpan Pengaturan</button>
    </form>
</div>
@endsection
