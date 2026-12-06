@extends('layouts.dashboard')
@section('page-title', 'Verifikasi Pembayaran & Refund')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-extrabold text-[#112d4e]">Daftar Transaksi Pembayaran</h2>
            <form method="GET" class="flex gap-2">
                <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="">Semua Status</option>
                    @foreach(['unpaid', 'pending', 'paid', 'failed', 'expired', 'refunded'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#112d4e] text-white text-xs font-bold">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3">Invoice</th>
                        <th class="py-3">Booking</th>
                        <th class="py-3">Metode</th>
                        <th class="py-3">Nominal</th>
                        <th class="py-3">Bukti</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-right">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($payments as $p)
                        <tr>
                            <td class="py-3 font-bold text-[#112d4e]">{{ $p->invoice_number }}</td>
                            <td class="py-3 text-xs">{{ $p->booking->booking_code }}<br>{{ $p->booking->customer_name }}</td>
                            <td class="py-3 text-xs">{{ $p->methodLabel() }}</td>
                            <td class="py-3 font-bold">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                            <td class="py-3 text-xs">
                                @if($p->proof_file)
                                    <a href="{{ asset('storage/' . $p->proof_file) }}" target="_blank" class="text-emerald-600 font-bold hover:underline">Lihat Bukti</a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $p->statusLabel() }}</span></td>
                            <td class="py-3 text-right space-x-2">
                                @if(in_array($p->status, ['pending', 'unpaid']))
                                    <form method="POST" action="{{ route('admin.payments.verify', $p) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">Verifikasi Lunas</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.payments.reject', $p) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="rejection_reason" value="Bukti transfer tidak valid / tidak terbaca.">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold hover:bg-rose-700">Tolak</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $payments->links() }}</div>
    </div>

    @if($refunds->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] mb-4">Pengajuan Pengembalian Dana (Refund)</h2>
            <div class="space-y-3">
                @foreach($refunds as $r)
                    <div class="border border-slate-200 rounded-xl p-4 flex flex-wrap items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="font-bold text-[#112d4e]">{{ $r->booking->booking_code }} — Rp {{ number_format($r->amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-500">Alasan: {{ $r->reason }} • Rek: {{ $r->bank_account_info }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.refunds.process', $r) }}" class="flex items-center gap-2">
                            @csrf
                            <select name="status" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                <option value="approved" @selected($r->status === 'approved')>Disetujui</option>
                                <option value="processed" @selected($r->status === 'processed')>Sudah Ditransfer</option>
                                <option value="rejected" @selected($r->status === 'rejected')>Ditolak</option>
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#112d4e] text-white text-xs font-bold">Update</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
