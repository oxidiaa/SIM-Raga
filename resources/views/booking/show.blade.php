@extends('layouts.public')
@section('title', 'Struk Pesanan ' . $booking->booking_code . ' — SIM-RAGA')

@push('styles')
<style>
    @media print {
        header, footer, .no-print { display: none !important; }
        body { background: #ffffff !important; }
        .receipt-card { border: 2px solid #0b1f33 !important; box-shadow: none !important; }
    }
    .barcode-bars {
        background-image: repeating-linear-gradient(
            90deg,
            #0b1f33 0px, #0b1f33 2px,
            transparent 2px, transparent 5px,
            #0b1f33 5px, #0b1f33 9px,
            transparent 9px, transparent 12px,
            #0b1f33 12px, #0b1f33 14px,
            transparent 14px, transparent 18px
        );
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <!-- Delivery Notification Banner -->
    <div class="no-print rounded-2xl bg-emerald-50 border border-emerald-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-extrabold shrink-0">✓</div>
            <div class="text-sm">
                <p class="font-extrabold text-emerald-950">Struk Pesanan & Barcode Siap Digunakan</p>
                <p class="text-emerald-800 text-xs mt-0.5">
                    Salinan struk beserta barcode/QR juga dikirim otomatis ke Email <strong>{{ $booking->customer_email }}</strong> dan WhatsApp <strong>{{ $booking->customer_whatsapp }}</strong>. Simpan halaman ini atau unduh PDF di bawah.
                </p>
            </div>
        </div>
        <a href="{{ $waSelfUrl }}" target="_blank" rel="noopener"
           class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
            <span>💬</span> Simpan ke WhatsApp
        </a>
    </div>

    <!-- Official Digital Receipt / Struk Card -->
    <div class="receipt-card bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Struk Header -->
        <div class="bg-[#0b1f33] text-white px-6 sm:px-8 py-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-extrabold text-base">SR</div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">Struk Resmi Reservasi Gelanggang Olahraga</p>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">SIM-RAGA KABUPATEN KARAWANG</h1>
                    <p class="text-xs text-slate-300">DISPARPORA Kabupaten Karawang</p>
                </div>
            </div>
            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $booking->statusBadgeClass() }}">
                {{ $booking->statusLabel() }}
            </span>
        </div>

        <!-- Barcode & QR Code Centerpiece -->
        <div class="bg-slate-50 border-b border-dashed border-slate-300 px-6 sm:px-8 py-6 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            <div class="md:col-span-4 flex flex-col items-center justify-center bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <img src="{{ $qr }}" alt="QR Verifikasi {{ $booking->booking_code }}" class="w-36 h-36">
                <span class="text-[11px] font-semibold text-slate-500 mt-2">Scan QR untuk Verifikasi Petugas</span>
            </div>

            <div class="md:col-span-8 space-y-3 text-center md:text-left">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 block">Kode Booking / Nomor Struk</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-[#112d4e] tracking-wider font-mono">{{ $booking->booking_code }}</p>

                <!-- 1D Barcode Visual Representation -->
                <div class="bg-white border border-slate-200 rounded-xl p-3 inline-block w-full max-w-sm">
                    <div class="barcode-bars h-10 w-full rounded-xs"></div>
                    <p class="text-[11px] font-mono tracking-[0.25em] text-center text-slate-700 mt-1.5 font-bold">{{ $booking->booking_code }}</p>
                </div>

                <p class="text-xs text-slate-500">
                    Diterbitkan pada {{ $booking->created_at->format('d M Y, H:i') }} WIB
                    @if($booking->latestPayment)
                        &bull; No. Invoice: <strong>{{ $booking->latestPayment->invoice_number }}</strong>
                    @endif
                </p>
            </div>
        </div>

        <!-- Struk Body Details -->
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm pb-6 border-b border-slate-100">
                <div class="space-y-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Identitas Pemesan</h2>
                    <p><span class="text-slate-500">Nama Lengkap:</span> <strong>{{ $booking->customer_name }}</strong></p>
                    <p><span class="text-slate-500">WhatsApp:</span> <strong>{{ $booking->customer_whatsapp }}</strong></p>
                    <p><span class="text-slate-500">Email:</span> <strong>{{ $booking->customer_email }}</strong></p>
                    <p><span class="text-slate-500">Kegiatan:</span> {{ $booking->activity_type }} ({{ $booking->participant_count }} orang)</p>
                    @if($booking->notes)
                        <p><span class="text-slate-500">Catatan:</span> {{ $booking->notes }}</p>
                    @endif
                </div>
                <div class="space-y-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Lokasi & Jadwal</h2>
                    <p><span class="text-slate-500">Lokasi GOR:</span> <strong>{{ $booking->gor->name }}</strong></p>
                    <p><span class="text-slate-500">Fasilitas:</span> <strong>{{ $booking->details->first()?->court?->name }}</strong> ({{ $booking->details->first()?->court?->sportCategory?->name }})</p>
                    <p><span class="text-slate-500">Tanggal Main:</span> <strong>{{ $booking->booking_date->format('d M Y') }}</strong></p>
                    <p><span class="text-slate-500">Jam Penggunaan:</span> <strong>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</strong> ({{ $booking->duration_hours }} jam)</p>
                    <p><span class="text-slate-500">Status Pembayaran:</span> <strong>{{ $booking->latestPayment?->statusLabel() ?? 'Belum Dibayar' }}</strong></p>
                </div>
            </div>

            <!-- Rincian Slot -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Rincian Jam & Biaya</h3>
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-2.5">Fasilitas / Lapangan</th>
                                <th class="px-4 py-2.5">Slot Waktu</th>
                                <th class="px-4 py-2.5 text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($booking->details as $detail)
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold text-slate-800">{{ $detail->court->name }}</td>
                                    <td class="px-4 py-2.5 text-slate-600">{{ substr($detail->start_time, 0, 5) }} - {{ substr($detail->end_time, 0, 5) }} WIB</td>
                                    <td class="px-4 py-2.5 text-right font-semibold">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 border-t border-slate-200">
                            <tr>
                                <td colspan="2" class="px-4 py-3 font-extrabold text-[#112d4e] text-right">TOTAL PEMBAYARAN</td>
                                <td class="px-4 py-3 font-extrabold text-emerald-600 text-right text-lg">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="no-print pt-2 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2.5">
                    <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-[#112d4e] hover:bg-[#0b1f33] text-white text-xs font-bold transition">
                        🖨️ Cetak Struk
                    </button>
                    <a href="{{ route('booking.invoice.pdf', ['bookingCode' => $booking->booking_code, 'token' => $booking->access_token]) }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                        📄 Unduh Struk / Invoice PDF
                    </a>
                    <a href="{{ route('booking.ticket.pdf', ['bookingCode' => $booking->booking_code, 'token' => $booking->access_token]) }}"
                       class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                        🎫 Unduh E-Tiket Barcode PDF
                    </a>
                </div>

                @if($booking->status === 'pending' && $booking->payment_deadline)
                    <div class="px-4 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                        Batas Pembayaran: {{ $booking->payment_deadline->format('d M Y H:i') }} WIB
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Payment Upload Section -->
    @if($booking->status === 'pending')
        <div class="no-print bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-5">
            <h2 class="text-lg font-extrabold text-[#112d4e]">Konfirmasi Pembayaran</h2>
            @php($payment = $booking->latestPayment)
            @if($payment && $payment->status === 'pending')
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-sm">
                    Bukti pembayaran Anda (<strong>{{ $payment->methodLabel() }}</strong>) sedang dalam proses verifikasi oleh Admin.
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
                <input type="hidden" name="token" value="{{ $booking->access_token }}">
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
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
