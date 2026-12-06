<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Gor;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\ActivityLogService;
use App\Services\BookingService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected PaymentService $paymentService,
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $gorIds = Auth::user()->assignedGorIds();
        $query = Booking::with(['gor', 'details.court.sportCategory', 'latestPayment'])
            ->whereIn('gor_id', $gorIds);

        if ($request->filled('gor_id')) {
            $query->where('gor_id', $request->integer('gor_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('booking_code', 'like', "%{$s}%")
                    ->orWhere('customer_name', 'like', "%{$s}%");
            });
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();
        $gors = Gor::whereIn('id', $gorIds)->get();

        return view('admin.bookings.index', compact('bookings', 'gors'));
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);
        $booking->load(['gor', 'user', 'details.court.sportCategory', 'details.timeSlot', 'payments.verifier', 'refunds', 'approver']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking): RedirectResponse
    {
        $this->authorize('approve', $booking);

        try {
            $this->bookingService->approveBooking($booking, Auth::user());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['booking' => $e->getMessage()]);
        }

        return back()->with('success', "Booking {$booking->booking_code} disetujui.");
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('approve', $booking);
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        try {
            $this->bookingService->rejectBooking($booking, $data['reason'], Auth::user());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['booking' => $e->getMessage()]);
        }

        return back()->with('success', "Booking {$booking->booking_code} ditolak.");
    }

    public function checkIn(Booking $booking): RedirectResponse
    {
        $this->authorize('checkIn', $booking);

        if ($booking->status !== Booking::STATUS_CONFIRMED) {
            return back()->withErrors(['checkin' => 'Hanya booking berstatus Disetujui yang dapat di-check-in.']);
        }

        $booking->update([
            'status' => Booking::STATUS_CHECKED_IN,
            'checked_in_at' => now(),
            'checked_in_by' => Auth::id(),
        ]);

        $this->activityLogService->log('booking.checked_in', $booking, "Check-in booking {$booking->booking_code} oleh " . Auth::user()->name);

        return back()->with('success', "Pemesan {$booking->customer_name} ({$booking->booking_code}) berhasil check-in.");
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

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);
        $this->bookingService->cancelBooking($booking, $data['reason'], Auth::user());

        return back()->with('success', "Booking {$booking->booking_code} berhasil dibatalkan.");
    }

    public function payments(Request $request): View
    {
        $gorIds = Auth::user()->assignedGorIds();
        $query = Payment::with(['booking.gor', 'booking.details.court', 'verifier'])
            ->whereHas('booking', fn ($q) => $q->whereIn('gor_id', $gorIds));

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $payments = $query->latest()->paginate(15)->withQueryString();
        $refunds = Refund::with(['booking.gor', 'payment'])
            ->whereHas('booking', fn ($q) => $q->whereIn('gor_id', $gorIds))
            ->latest()
            ->take(20)
            ->get();

        return view('admin.payments.index', compact('payments', 'refunds'));
    }

    public function verifyPayment(Payment $payment): RedirectResponse
    {
        $this->authorize('verify', $payment);
        $this->paymentService->verifyPayment($payment, Auth::user());

        return back()->with('success', "Pembayaran {$payment->invoice_number} berhasil diverifikasi.");
    }

    public function rejectPayment(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorize('verify', $payment);
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);
        $this->paymentService->rejectPayment($payment, Auth::user(), $data['rejection_reason']);

        return back()->with('success', "Pembayaran {$payment->invoice_number} ditolak.");
    }

    public function processRefund(Request $request, Refund $refund): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected,processed'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $refund->update([
            'status' => $data['status'],
            'admin_notes' => $data['admin_notes'] ?? null,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        if ($data['status'] === 'processed' && $refund->payment) {
            $refund->payment->update(['status' => Payment::STATUS_REFUNDED]);
        }

        return back()->with('success', 'Status pengembalian dana diperbarui.');
    }
}
