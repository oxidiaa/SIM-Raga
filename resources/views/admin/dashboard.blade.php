@extends('layouts.dashboard')
@section('page-title', auth()->user()->isSuperAdmin() ? 'Dashboard Super Admin' : 'Dashboard Admin GOR')

@section('content')
<div class="space-y-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total GOR / Lapangan</p>
            <p class="text-2xl font-extrabold text-[#112d4e] mt-1">{{ $totalGor }} GOR • {{ $totalCourts }} Unit</p>
            <p class="text-xs text-emerald-600 mt-1">Okupansi Bulan Ini: {{ $utilizationRate }}%</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Reservasi</p>
            <p class="text-2xl font-extrabold text-[#112d4e] mt-1">{{ $totalBookings }}</p>
            <p class="text-xs text-slate-500 mt-1">Hari ini: {{ $todayBookings }} • Berhasil: {{ $confirmedBookings }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Menunggu Proses</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $waitingApproval }} Persetujuan • {{ $waitingVerification }} Verifikasi</p>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="text-xs text-[#112d4e] font-semibold hover:underline mt-1 inline-block">Proses Reservasi &rarr;</a>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Pendapatan</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Pembayaran terverifikasi lunas</p>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] text-sm mb-4">Grafik Booking Bulanan</h2>
            <canvas id="bookingsChart" height="200"></canvas>
        </div>
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] text-sm mb-4">Grafik Pendapatan (Rp)</h2>
            <canvas id="revenueChart" height="200"></canvas>
        </div>
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] text-sm mb-4">Olahraga Terpopuler</h2>
            <canvas id="sportsChart" height="200"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] text-sm mb-4">Penggunaan Lapangan (Jam Terpesan)</h2>
            <canvas id="courtUsageChart" height="160"></canvas>
        </div>
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-extrabold text-[#112d4e] text-sm mb-4">Statistik per Lokasi GOR</h2>
            <canvas id="gorStatsChart" height="160"></canvas>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-extrabold text-[#112d4e]">Booking Terbaru</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3">Kode</th>
                        <th class="py-3">Pemesan</th>
                        <th class="py-3">GOR & Lapangan</th>
                        <th class="py-3">Jadwal</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentBookings as $b)
                        <tr>
                            <td class="py-3 font-bold text-[#112d4e]">
                                <a href="{{ route('booking.show', $b->booking_code) }}" class="hover:underline">{{ $b->booking_code }}</a>
                            </td>
                            <td class="py-3">{{ $b->customer_name }}</td>
                            <td class="py-3 text-xs">{{ $b->gor->name }}<br><span class="text-slate-500">{{ $b->details->first()?->court?->name }}</span></td>
                            <td class="py-3 text-xs">{{ $b->booking_date->format('d M Y') }} ({{ substr($b->start_time, 0, 5) }}-{{ substr($b->end_time, 0, 5) }})</td>
                            <td class="py-3 font-bold">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                            <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-slate-400">Belum ada booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const months = @json($months);
    const bookingsData = @json($monthlyBookingsData);
    const revenueData = @json($monthlyRevenueData);
    const sportsLabels = @json($popularSports->pluck('name'));
    const sportsTotals = @json($popularSports->pluck('total'));

    new Chart(document.getElementById('bookingsChart'), {
        type: 'bar',
        data: { labels: months, datasets: [{ label: 'Jumlah Booking', data: bookingsData, backgroundColor: '#112d4e', borderRadius: 6 }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: { labels: months, datasets: [{ label: 'Pendapatan', data: revenueData, borderColor: '#059669', backgroundColor: 'rgba(5,150,105,0.1)', fill: true, tension: 0.3 }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('courtUsageChart'), {
        type: 'bar',
        data: { labels: @json($courtUsage->pluck('name')), datasets: [{ label: 'Jam terpesan', data: @json($courtUsage->pluck('total')), backgroundColor: '#059669', borderRadius: 6 }] },
        options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
    });

    const gorStats = @json($gorStats);
    new Chart(document.getElementById('gorStatsChart'), {
        type: 'bar',
        data: {
            labels: gorStats.map(g => g.name),
            datasets: [
                { label: 'Booking', data: gorStats.map(g => g.bookings), backgroundColor: '#112d4e', borderRadius: 6 }
            ]
        },
        options: { responsive: true }
    });

    new Chart(document.getElementById('sportsChart'), {
        type: 'doughnut',
        data: {
            labels: sportsLabels.length ? sportsLabels : ['Belum ada data'],
            datasets: [{ data: sportsTotals.length ? sportsTotals : [1], backgroundColor: ['#112d4e', '#059669', '#0284c7', '#d97706', '#64748b'] }]
        },
        options: { responsive: true }
    });
});
</script>
@endpush
