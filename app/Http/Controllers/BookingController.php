<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\StorePaymentProofRequest;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Gor;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\SportCategory;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected BookingService $bookingService,
        protected PaymentService $paymentService,
        protected QrCodeService $qrCodeService
    ) {}

    public function create(Request $request): View
    {
        $gors = Gor::active()->orderBy('code')->get();
        $categories = SportCategory::active()
            ->whereHas('courts', fn ($q) => $q->where('status', 'active'))
            ->get();
        $selectedGorId = $request->integer('gor_id') ?: null;
        $selectedCategoryId = $request->integer('category_id') ?: null;
        $selectedCourtId = $request->integer('court_id') ?: null;

        if ($selectedCourtId && (! $selectedGorId || ! $selectedCategoryId)) {
            $court = Court::find($selectedCourtId);
            if ($court) {
                $selectedGorId = $selectedGorId ?? $court->gor_id;
                $selectedCategoryId = $selectedCategoryId ?? $court->sport_category_id;
            }
        }

        return view('booking.create', compact(
            'gors',
            'categories',
            'selectedGorId',
            'selectedCategoryId',
            'selectedCourtId'
        ));
    }

    public function getCourts(Request $request): JsonResponse
    {
        $request->validate([
            'gor_id' => ['required', 'integer', 'exists:gor,id'],
            'sport_category_id' => ['required', 'integer', 'exists:sport_categories,id'],
        ]);

        $courts = Court::active()
            ->where('gor_id', $request->integer('gor_id'))
            ->where('sport_category_id', $request->integer('sport_category_id'))
            ->get(['id', 'name', 'code', 'capacity', 'floor_type', 'base_price', 'image']);

        return response()->json(['courts' => $courts]);
    }

    public function getAvailableSlots(Request $request): JsonResponse
    {
        $request->validate([
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'date' => ['required', 'date'],
        ]);

        $court = Court::with('gor')->findOrFail($request->integer('court_id'));
        $date = Carbon::parse($request->input('date'));

        return response()->json($this->availabilityService->getSlotsForCourtAndDate($court, $date));
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        try {
            $booking = $this->bookingService->createBooking($request->validated(), Auth::user());

            return redirect()
                ->route('booking.show', $booking->booking_code)
                ->with('success', "Booking berhasil dibuat dengan kode {$booking->booking_code}. Segera selesaikan pembayaran.");
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['booking' => $e->getMessage()]);
        }
    }

    public function show(string $bookingCode): View
    {
        $booking = $this->findOwnedBooking($bookingCode);

        $bankInfo = [
            'bank_name' => Setting::getValue('bank_name', 'Bank BJB'),
            'account_number' => Setting::getValue('bank_account_number', '0012345678900'),
            'account_holder' => Setting::getValue('bank_account_holder', 'DISPARPORA KAB. KARAWANG'),
        ];

        $midtransEnabled = (bool) Setting::getValue('midtrans_enabled', false)
            && ! empty(config('services.midtrans.server_key'));

        $qr = $this->qrCodeService->forBooking($booking->booking_code);

        return view('booking.show', compact('booking', 'bankInfo', 'midtransEnabled', 'qr'));
    }

    public function submitPayment(StorePaymentProofRequest $request, string $bookingCode): RedirectResponse
    {
        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $this->authorize('view', $booking);

        // Hanya pemilik booking yang boleh mengirim pembayaran.
        abort_unless($booking->user_id === Auth::id(), 403);

        if ($booking->status !== Booking::STATUS_PENDING) {
            return back()->withErrors(['payment' => 'Status booking tidak dapat menerima pembayaran baru.']);
        }

        $payment = $booking->latestPayment ?? Payment::create([
            'invoice_number' => $this->bookingService->generateInvoiceNumber(),
            'booking_id' => $booking->id,
            'payment_method' => $request->input('payment_method'),
            'amount' => $booking->total_amount,
            'status' => Payment::STATUS_UNPAID,
        ]);

        if ($request->input('payment_method') === Payment::METHOD_MIDTRANS) {
            $token = $this->paymentService->createMidtransSnapToken($payment);
            if (! $token) {
                return back()->withErrors(['payment' => 'Konfigurasi Midtrans belum aktif atau gagal membuat transaksi.']);
            }

            return back()->with('midtrans_snap_token', $token);
        }

        $this->paymentService->submitManualProof(
            $payment,
            $request->input('payment_method'),
            $request->file('proof_file')
        );

        return back()->with('success', 'Konfirmasi pembayaran berhasil dikirim dan menunggu verifikasi petugas/admin.');
    }

    public function downloadInvoice(string $bookingCode): Response
    {
        $booking = $this->findOwnedBooking($bookingCode);
        $qr = $this->qrCodeService->forBooking($booking->booking_code);

        return Pdf::loadView('pdf.invoice', compact('booking', 'qr'))
            ->download("Invoice-{$booking->booking_code}.pdf");
    }

    public function downloadTicket(string $bookingCode): Response
    {
        $booking = $this->findOwnedBooking($bookingCode);
        $qr = $this->qrCodeService->forBooking($booking->booking_code);

        return Pdf::loadView('pdf.ticket', compact('booking', 'qr'))
            ->download("Tiket-{$booking->booking_code}.pdf");
    }

    /**
     * Halaman verifikasi publik (hasil scan QR). Hanya menampilkan data minimal tanpa data pribadi.
     */
    public function verify(string $bookingCode): View
    {
        $booking = Booking::with(['gor', 'details.court'])->where('booking_code', $bookingCode)->first();

        return view('booking.verify', [
            'booking' => $booking,
            'maskedName' => $booking ? Str::mask($booking->customer_name, '*', 2) : null,
        ]);
    }

    protected function findOwnedBooking(string $bookingCode): Booking
    {
        $booking = Booking::with([
            'gor',
            'details.court.sportCategory',
            'details.timeSlot',
            'payments',
            'latestPayment',
        ])->where('booking_code', $bookingCode)->firstOrFail();

        $this->authorize('view', $booking);

        return $booking;
    }
}
