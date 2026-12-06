@extends('layouts.dashboard')
@section('page-title', 'Riwayat Pembayaran')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="py-3">No. Invoice</th>
                    <th class="py-3">Kode Booking</th>
                    <th class="py-3">Metode</th>
                    <th class="py-3">Jumlah</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-right">Unduh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($payments as $p)
                    <tr>
                        <td class="py-3 font-bold text-[#112d4e]">{{ $p->invoice_number }}</td>
                        <td class="py-3">{{ $p->booking->booking_code }} ({{ $p->booking->gor->name }})</td>
                        <td class="py-3 text-xs">{{ $p->methodLabel() }}</td>
                        <td class="py-3 font-bold">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                        <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $p->statusLabel() }}</span></td>
                        <td class="py-3 text-right">
                            <a href="{{ route('booking.invoice.pdf', $p->booking->booking_code) }}" class="text-xs font-bold text-emerald-600 hover:underline">Invoice PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada riwayat transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $payments->links() }}</div>
</div>
@endsection
