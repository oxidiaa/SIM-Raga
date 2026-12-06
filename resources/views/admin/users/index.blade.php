@extends('layouts.dashboard')
@section('page-title', 'Data Pengguna')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 h-fit">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Tambah Pengguna (Superadmin / Admin / User)</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Email</label>
                <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Role</label>
                <select name="role_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Penugasan GOR (opsional untuk role Admin)</label>
                <select name="gor_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="">-- Tidak Ditugaskan / Semua --</option>
                    @foreach($gors as $g)
                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold">Simpan Pengguna</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-extrabold text-[#112d4e] mb-4">Daftar Pengguna Sistem</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3">Nama & Email</th>
                        <th class="py-3">Role</th>
                        <th class="py-3">GOR Ditugaskan</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr>
                            <td class="py-3 font-semibold">{{ $u->name }}<br><span class="text-xs text-slate-500">{{ $u->email }}</span></td>
                            <td class="py-3 text-xs font-bold text-[#112d4e]">{{ $u->role->display_name ?? '-' }}</td>
                            <td class="py-3 text-xs">{{ $u->assignedGors->pluck('name')->implode(', ') ?: '-' }}</td>
                            <td class="py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $u->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-[#112d4e] hover:underline">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
