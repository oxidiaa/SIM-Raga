@extends('layouts.dashboard')
@section('page-title', 'Log Aktivitas Sistem')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">Waktu</th>
                    <th class="py-3">Pengguna</th>
                    <th class="py-3">Aksi</th>
                    <th class="py-3">Keterangan</th>
                    <th class="py-3">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($logs as $log)
                    <tr>
                        <td class="py-2.5 text-slate-500">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="py-2.5 font-semibold">{{ $log->user->name ?? 'Guest / Sistem' }}</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded bg-slate-100 font-mono">{{ $log->action }}</span></td>
                        <td class="py-2.5">{{ $log->description }}</td>
                        <td class="py-2.5 text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
