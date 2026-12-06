<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Review;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    public function index(): View
    {
        $user = Auth::user();
        $bookingsQuery = Booking::where('user_id', $user->id);

        $stats = [
            'pending' => (clone $bookingsQuery)->where('status', Booking::STATUS_PENDING)->count(),
            'approved' => (clone $bookingsQuery)->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN])->count(),
            'total' => (clone $bookingsQuery)->count(),
            'active' => (clone $bookingsQuery)->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN])->count(),
            'upcoming' => (clone $bookingsQuery)->whereIn('status', [Booking::STATUS_CONFIRMED])->whereDate('booking_date', '>=', today())->count(),
            'completed' => (clone $bookingsQuery)->where('status', Booking::STATUS_COMPLETED)->count(),
        ];

        $recentBookings = Booking::with(['gor', 'details.court', 'latestPayment'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $notifications = \App\Models\Notification::where('user_id', $user->id)->latest()->take(5)->get();

        return view('pelanggan.dashboard', compact('stats', 'recentBookings', 'notifications'));
    }

    public function bookings(Request $request): View
    {
        $user = Auth::user();
        $query = Booking::with(['gor', 'details.court.sportCategory', 'latestPayment', 'refunds'])
            ->where('user_id', $user->id);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('pelanggan.bookings', compact('bookings'));
    }

    public function payments(): View
    {
        $payments = Payment::with(['booking.gor'])
            ->whereHas('booking', fn ($q) => $q->where('user_id', Auth::id()))
            ->latest()
            ->paginate(10);

        return view('pelanggan.payments', compact('payments'));
    }

    public function cancelBooking(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
            'bank_account_info' => ['nullable', 'string', 'max:255'],
        ]);

        $wasPaid = $booking->latestPayment?->status === Payment::STATUS_PAID;

        $this->bookingService->cancelBooking($booking, $data['reason'], Auth::user());

        if ($wasPaid) {
            Refund::create([
                'booking_id' => $booking->id,
                'payment_id' => $booking->latestPayment->id,
                'amount' => $booking->total_amount,
                'status' => 'requested',
                'reason' => $data['reason'],
                'bank_account_info' => $data['bank_account_info'] ?? '-',
            ]);
        }

        return back()->with('success', 'Booking berhasil dibatalkan.' . ($wasPaid ? ' Pengajuan pengembalian dana telah dibuat.' : ''));
    }

    public function submitReview(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('view', $booking);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id' => Auth::id(),
                'gor_id' => $booking->gor_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
                'is_visible' => true,
            ]
        );

        return back()->with('success', 'Terima kasih atas ulasan Anda.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update(['password' => $data['password']]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }

    public function profile(): View
    {
        return view('pelanggan.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
        ];

        if (! empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
