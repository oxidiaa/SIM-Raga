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
use App\Services\NotificationService;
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
        protected QrCodeService $qrCodeService,
        protected NotificationService $notificationService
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

            // Simpan kode booking di session agar pemesan tanpa akun langsung dapat mengakses struknya.
            $guestCodes = (array) $request->session()->get('guest_bookings', []);
            if (! in_array($booking->booking_code, $guestCodes, true)) {
                $guestCodes[] = $booking->booking_code;
                $request->session()->put('guest_bookings', $guestCodes);
            }

            return redirect()
                ->to($booking->receiptUrl())
                ->with('just_booked', true)
                ->with('success', "Pesanan berhasil dibuat! Struk & barcode telah ditampilkan di layar serta dikirim ke Email ({$booking->customer_email}) dan WhatsApp ({$booking->customer_whatsapp}).");
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['booking' => $e->getMessage()]);
        }
    }

    public function show(Request $request, string $bookingCode): View
    {
        $booking = $this->findAuthorizedBooking($request, $bookingCode);

        $bankInfo = [
            'bank_name' => Setting::getValue('bank_name', 'Bank BJB'),
            'account_number' => Setting::getValue('bank_account_number', '0012345678900'),
            'account_holder' => Setting::getValue('bank_account_holder', 'DISPARPORA KAB. KARAWANG'),
        ];

        $midtransEnabled = (bool) Setting::getValue('midtrans_enabled', false)
            && ! empty(config('services.midtrans.server_key'));

        $qr = $this->qrCodeService->forBooking($booking->booking_code);

        $waShareText = $this->notificationService->formatWhatsAppReceipt(
            $booking,
            'Struk Reservasi SIM-RAGA',
            'Simpan tautan struk & barcode pesanan Anda berikut ini:'
        );
        $cleanPhone = preg_replace('/[^0-9]/', '', $booking->customer_whatsapp);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }
        $waSelfUrl = 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode($waShareText);

        return view('booking.show', compact('booking', 'bankInfo', 'midtransEnabled', 'qr', 'waSelfUrl'));
    }

    public function submitPayment(StorePaymentProofRequest $request, string $bookingCode): RedirectResponse
    {
        $booking = $this->findAuthorizedBooking($request, $bookingCode);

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

        return redirect()
            ->to($booking->receiptUrl())
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim dan menunggu verifikasi Admin.');
    }

    public function downloadInvoice(Request $request, string $bookingCode): Response
    {
        $booking = $this->findAuthorizedBooking($request, $bookingCode);
        $qr = $this->qrCodeService->forBooking($booking->booking_code);

        return Pdf::loadView('pdf.invoice', compact('booking', 'qr'))
            ->download("Struk-Invoice-{$booking->booking_code}.pdf");
    }

    public function downloadTicket(Request $request, string $bookingCode): Response
    {
        $booking = $this->findAuthorizedBooking($request, $bookingCode);
        $qr = $this->qrCodeService->forBooking($booking->booking_code);

        return Pdf::loadView('pdf.ticket', compact('booking', 'qr'))
            ->download("E-Tiket-{$booking->booking_code}.pdf");
    }

    /**
     * Cek Pesanan untuk pengguna tanpa akun menggunakan Kode Booking + Email/WhatsApp.
     */
    public function trackForm(): View
    {
        return view('booking.track');
    }

    public function trackSearch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'booking_code' => ['required', 'string', 'max:40'],
            'contact' => ['required', 'string', 'max:150'],
        ]);

        $booking = Booking::where('booking_code', trim($data['booking_code']))->first();
        $contact = strtolower(trim($data['contact']));
        $normalizedInputPhone = preg_replace('/[^0-9]/', '', $contact);
        $normalizedBookingPhone = $booking ? preg_replace('/[^0-9]/', '', $booking->customer_whatsapp) : '';

        $matchesEmail = $booking && strtolower($booking->customer_email) === $contact;
        $matchesPhone = $booking && $normalizedInputPhone !== '' && (
            $normalizedBookingPhone === $normalizedInputPhone
            || ltrim($normalizedBookingPhone, '0') === ltrim($normalizedInputPhone, '0')
            || preg_replace('/^62/', '', $normalizedBookingPhone) === preg_replace('/^62/', '', $normalizedInputPhone)
        );

        if (! $booking || (! $matchesEmail && ! $matchesPhone)) {
            return back()
                ->withInput()
                ->withErrors(['booking_code' => 'Data pesanan tidak ditemukan atau Email/Nomor WhatsApp tidak sesuai.']);
        }

        $guestCodes = (array) $request->session()->get('guest_bookings', []);
        if (! in_array($booking->booking_code, $guestCodes, true)) {
            $guestCodes[] = $booking->booking_code;
            $request->session()->put('guest_bookings', $guestCodes);
        }

        return redirect()->to($booking->receiptUrl());
    }

    /**
     * Halaman verifikasi publik (hasil scan QR). Hanya menampilkan data minimal tanpa data pribadi lengkap.
     */
    public function verify(string $bookingCode): View
    {
        $booking = Booking::with(['gor', 'details.court'])->where('booking_code', $bookingCode)->first();

        return view('booking.verify', [
            'booking' => $booking,
            'maskedName' => $booking ? Str::mask($booking->customer_name, '*', 2) : null,
        ]);
    }

    protected function findAuthorizedBooking(Request $request, string $bookingCode): Booking
    {
        $booking = Booking::with([
            'gor',
            'details.court.sportCategory',
            'details.timeSlot',
            'payments',
            'latestPayment',
        ])->where('booking_code', $bookingCode)->firstOrFail();

        $user = $request->user();

        if ($user && ($user->isSuperAdmin() || ($user->isAdmin() && in_array($booking->gor_id, $user->assignedGorIds(), true)))) {
            return $booking;
        }

        if ($user && $booking->user_id !== null && $booking->user_id === $user->id) {
            return $booking;
        }

        $providedToken = (string) ($request->query('token') ?: $request->input('token', ''));
        if ($providedToken !== '' && $booking->access_token && hash_equals($booking->access_token, $providedToken)) {
            $guestCodes = (array) $request->session()->get('guest_bookings', []);
            if (! in_array($booking->booking_code, $guestCodes, true)) {
                $guestCodes[] = $booking->booking_code;
                $request->session()->put('guest_bookings', $guestCodes);
            }

            return $booking;
        }

        $guestCodes = (array) $request->session()->get('guest_bookings', []);
        if (in_array($booking->booking_code, $guestCodes, true)) {
            return $booking;
        }

        abort(403, 'Untuk melihat struk pesanan ini, silakan gunakan tautan dari Email/WhatsApp atau masukkan Kode Booking beserta Email/WhatsApp di menu Cek Pesanan.');
    }
}
