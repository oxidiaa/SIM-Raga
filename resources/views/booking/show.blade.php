@extends('layouts.public')
@section('title', 'Detail Booking ' . $booking->booking_code . ' — SIM-RAGA')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-wrap items-start justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Bukti Reservasi</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#112d4e] mt-1">{{ $booking->booking_code }}</h1>
                <p class="text-xs text-slate-500 mt-1">Dibuat pada {{ $booking->created_at->format('d M Y H:i') }} WIB</p>
                <img src="{{ $qr }}" alt="QR Verifikasi" class="w-24 h-24 mt-3 rounded-lg border border-slate-200">
                <p class="text-[10px] text-slate-400">Scan untuk verifikasi reservasi</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1.5 rounded-full text-xs font-bold border {{ $booking->statusBadgeClass() }}">
                    {{ $booking->statusLabel() }}
                </span>
                <a href="{{ route('booking.invoice.pdf', $booking->booking_code) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold">
                    Unduh Invoice PDF
                </a>
                @if(in_array($booking->status, ['confirmed', 'checked_in', 'completed']))
                    <a href="{{ route('booking.ticket.pdf', $booking->booking_code) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                        Unduh E-Tiket PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-slate-100 text-sm">
            <div class="space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Pemesan</h2>
                <p><span class="text-slate-500">Nama:</span> <strong>{{ $booking->customer_name }}</strong></p>
                <p><span class="text-slate-500">WhatsApp:</span> <strong>{{ $booking->customer_whatsapp }}</strong></p>
                <p><span class="text-slate-500">Email:</span> <strong>{{ $booking->customer_email }}</strong></p>
                <p><span class="text-slate-500">Kegiatan:</span> {{ $booking->activity_type }} ({{ $booking->participant_count }} peserta)</p>
            </div>
            <div class="space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Detail Fasilitas</h2>
                <p><span class="text-slate-500">GOR:</span> <strong>{{ $booking->gor->name }}</strong></p>
                <p><span class="text-slate-500">Lapangan:</span> <strong>{{ $booking->details->first()?->court?->name }}</strong> ({{ $booking->details->first()?->court?->sportCategory?->name }})</p>
                <p><span class="text-slate-500">Tanggal:</span> <strong>{{ $booking->booking_date->format('d M Y') }}</strong></p>
                <p><span class="text-slate-500">Waktu:</span> <strong>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</strong> ({{ $booking->duration_hours }} jam)</p>
            </div>
        </div>

        <div class="py-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs text-slate-500">Total Biaya Sewa</p>
                <p class="text-2xl font-extrabold text-[#112d4e]">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
            </div>
            @if($booking->status === 'pending' && $booking->payment_deadline)
                <div class="px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                    Batas Pembayaran: {{ $booking->payment_deadline->format('d M Y H:i') }} WIB
                </div>
            @endif
        </div>
    </div>

    <!-- Payment Section -->
    @if($booking->status === 'pending')
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-5">
            <h2 class="text-lg font-extrabold text-[#112d4e]">Pembayaran Reservasi</h2>
            @php($payment = $booking->latestPayment)
            @if($payment && $payment->status === 'pending')
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-sm">
                    Bukti pembayaran Anda (<strong>{{ $payment->methodLabel() }}</strong>) sedang dalam proses verifikasi oleh Admin GOR / Petugas.
                </div>
            @endif

            @if($payment && $payment->status === 'failed' && $payment->rejection_reason)
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    Pembayaran sebelumnya ditolak: <strong>{{ $payment->rejection_reason }}</strong>. Silakan unggah ulang bukti pembayaran yang valid.
                </div>
            @endif

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm space-y-1">
                <p class="font-bold text-[#112d4e]">Rekening Resmi Pembayaran Retribusi:</p>
                <p>{{ $bankInfo['bank_name'] }} — No. Rek: <strong>{{ $bankInfo['account_number'] }}</strong></p>
                <p>a.n. <strong>{{ $bankInfo['account_holder'] }}</strong></p>
            </div>

            <form method="POST" action="{{ route('booking.payment', $booking->booking_code) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                            <option value="bank_transfer" @selected($payment?->payment_method === 'bank_transfer')>Transfer Bank</option>
                            <option value="qris" @selected($payment?->payment_method === 'qris')>QRIS</option>
                            <option value="cash_on_site" @selected($payment?->payment_method === 'cash_on_site')>Bayar Langsung di Lokasi</option>
                            @if($midtransEnabled)
                                <option value="midtrans">Payment Gateway (Midtrans)</option>
                            @endif
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Upload Bukti Pembayaran (JPG/PNG/PDF, maks 4MB)</label>
                        <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                    </div>
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition">
                    Kirim Konfirmasi Pembayaran
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
