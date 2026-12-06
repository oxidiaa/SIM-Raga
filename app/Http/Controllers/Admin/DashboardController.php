<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Court;
use App\Models\Gor;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $gorIds = $user->assignedGorIds();

        $totalGor = $user->isSuperAdmin() ? Gor::count() : count($gorIds);
        $totalCourts = Court::whereIn('gor_id', $gorIds)->count();
        $todayBookings = Booking::whereIn('gor_id', $gorIds)->whereDate('booking_date', today())->count();
        $waitingPayment = Booking::whereIn('gor_id', $gorIds)->where('status', Booking::STATUS_PENDING)->count();
        $waitingVerification = Payment::where('status', Payment::STATUS_PENDING)
            ->whereHas('booking', fn ($q) => $q->whereIn('gor_id', $gorIds))
            ->count();
        $confirmedBookings = Booking::whereIn('gor_id', $gorIds)
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN, Booking::STATUS_COMPLETED])
            ->count();
        $totalRevenue = Payment::where('status', Payment::STATUS_PAID)
            ->whereHas('booking', fn ($q) => $q->whereIn('gor_id', $gorIds))
            ->sum('amount');

        // Utilization rate (booked slots this month vs total active court-slots this month)
        $bookedSlotsThisMonth = BookingDetail::whereMonth('slot_date', now()->month)
            ->whereYear('slot_date', now()->year)
            ->whereIn('slot_status', [BookingDetail::SLOT_CONFIRMED, BookingDetail::SLOT_LOCKED])
            ->whereHas('court', fn ($q) => $q->whereIn('gor_id', $gorIds))
            ->count();
        $possibleMonthlySlots = max(1, $totalCourts * 14 * now()->daysInMonth);
        $utilizationRate = round(($bookedSlotsThisMonth / $possibleMonthlySlots) * 100, 1);

        // Monthly chart data (last 6 months)
        $months = [];
        $monthlyBookingsData = [];
        $monthlyRevenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $months[] = $m->translatedFormat('M Y');
            $monthlyBookingsData[] = Booking::whereIn('gor_id', $gorIds)
                ->whereYear('booking_date', $m->year)
                ->whereMonth('booking_date', $m->month)
                ->count();
            $monthlyRevenueData[] = (float) Payment::where('status', Payment::STATUS_PAID)
                ->whereYear('paid_at', $m->year)
                ->whereMonth('paid_at', $m->month)
                ->whereHas('booking', fn ($q) => $q->whereIn('gor_id', $gorIds))
                ->sum('amount');
        }

        // Popular sport categories
        $popularSports = DB::table('booking_details')
            ->join('courts', 'booking_details.court_id', '=', 'courts.id')
            ->join('sport_categories', 'courts.sport_category_id', '=', 'sport_categories.id')
            ->whereIn('courts.gor_id', $gorIds)
            ->select('sport_categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('sport_categories.name')
            ->orderByDesc('total')
            ->get();

        $recentBookings = Booking::with(['gor', 'details.court', 'latestPayment'])
            ->whereIn('gor_id', $gorIds)
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalGor',
            'totalCourts',
            'todayBookings',
            'waitingPayment',
            'waitingVerification',
            'confirmedBookings',
            'totalRevenue',
            'utilizationRate',
            'months',
            'monthlyBookingsData',
            'monthlyRevenueData',
            'popularSports',
            'recentBookings'
        ));
    }
}
