<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $gorIds = Auth::user()->assignedGorIds();

        $query = Booking::with(['gor', 'details.court.sportCategory', 'latestPayment'])
            ->whereIn('gor_id', $gorIds);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_whatsapp', 'like', "%{$search}%");
            });
        } else {
            $query->whereDate('booking_date', today());
        }

        $bookings = $query->orderBy('booking_date')->orderBy('start_time')->paginate(15)->withQueryString();

        $todayStats = [
            'total' => Booking::whereIn('gor_id', $gorIds)->whereDate('booking_date', today())->count(),
            'confirmed' => Booking::whereIn('gor_id', $gorIds)->whereDate('booking_date', today())->where('status', Booking::STATUS_CONFIRMED)->count(),
            'checked_in' => Booking::whereIn('gor_id', $gorIds)->whereDate('booking_date', today())->where('status', Booking::STATUS_CHECKED_IN)->count(),
            'completed' => Booking::whereIn('gor_id', $gorIds)->whereDate('booking_date', today())->where('status', Booking::STATUS_COMPLETED)->count(),
        ];

        $courts = Court::with(['gor', 'sportCategory'])
            ->whereIn('gor_id', $gorIds)
            ->get();

        return view('petugas.dashboard', compact('bookings', 'todayStats', 'courts'));
    }

    public function checkIn(Booking $booking): RedirectResponse
    {
        $this->authorize('checkIn', $booking);

        if ($booking->status !== Booking::STATUS_CONFIRMED) {
            return back()->withErrors(['checkin' => 'Hanya booking berstatus Dikonfirmasi yang dapat di-check-in.']);
        }

        $booking->update([
            'status' => Booking::STATUS_CHECKED_IN,
            'checked_in_at' => now(),
            'checked_in_by' => Auth::id(),
        ]);

        $this->activityLogService->log('booking.checked_in', $booking, "Check-in booking {$booking->booking_code} oleh " . Auth::user()->name);

        return back()->with('success', "Pelanggan {$booking->customer_name} ({$booking->booking_code}) berhasil check-in.");
    }

    public function complete(Booking $booking): RedirectResponse
    {
        $this->authorize('checkIn', $booking);

        if ($booking->status !== Booking::STATUS_CHECKED_IN) {
            return back()->withErrors(['complete' => 'Booking harus berstatus Checked-In sebelum diselesaikan.']);
        }

        $booking->update(['status' => Booking::STATUS_COMPLETED]);
        $this->activityLogService->log('booking.completed', $booking, "Booking {$booking->booking_code} selesai.");

        return back()->with('success', "Booking {$booking->booking_code} ditandai selesai.");
    }
}
