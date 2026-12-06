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
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected BookingService $bookingService,
        protected PaymentService $paymentService
    ) {}

    public function create(Request $request): View
    {
        $gors = Gor::active()->get();
        $categories = SportCategory::active()->get();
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

        $result = $this->availabilityService->getSlotsForCourtAndDate($court, $date);

        return response()->json($result);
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
        $booking = Booking::with([
            'gor',
            'details.court.sportCategory',
            'details.timeSlot',
            'payments',
            'latestPayment',
        ])->where('booking_code', $bookingCode)->firstOrFail();

        $bankInfo = [
            'bank_name' => Setting::getValue('bank_name', 'Bank BJB'),
            'account_number' => Setting::getValue('bank_account_number', '0012345678900'),
            'account_holder' => Setting::getValue('bank_account_holder', 'DISPARPORA KAB. KARAWANG'),
        ];

        $midtransEnabled = (bool) Setting::getValue('midtrans_enabled', false)
            && ! empty(config('services.midtrans.server_key'));

        return view('booking.show', compact('booking', 'bankInfo', 'midtransEnabled'));
    }

    public function submitPayment(StorePaymentProofRequest $request, string $bookingCode): RedirectResponse
    {
        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();

        if (! in_array($booking->status, [Booking::STATUS_PENDING], true)) {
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
        $booking = Booking::with([
            'gor',
            'details.court.sportCategory',
            'details.timeSlot',
            'latestPayment',
        ])->where('booking_code', $bookingCode)->firstOrFail();

        $pdf = Pdf::loadView('pdf.invoice', compact('booking'));

        return $pdf->download("Invoice-{$booking->booking_code}.pdf");
    }

    public function downloadTicket(string $bookingCode): Response
    {
        $booking = Booking::with([
            'gor',
            'details.court.sportCategory',
            'details.timeSlot',
            'latestPayment',
        ])->where('booking_code', $bookingCode)->firstOrFail();

        $pdf = Pdf::loadView('pdf.ticket', compact('booking'));

        return $pdf->download("Tiket-{$booking->booking_code}.pdf");
    }
}
