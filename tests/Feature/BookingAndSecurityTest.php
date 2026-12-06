<?php

namespace Tests\Feature;

use App\Mail\BookingNotificationMail;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Court;
use App\Models\Gor;
use App\Models\MaintenanceSchedule;
use App\Models\Payment;
use App\Models\Role;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\BookingService;
use App\Services\NotificationService;
use App\Services\PaymentService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_only_three_roles_exist(): void
    {
        $roleNames = Role::orderBy('name')->pluck('name')->all();
        $this->assertEquals(['admin', 'super_admin', 'user'], $roleNames);
    }

    public function test_public_and_guest_booking_pages_render_without_login(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Booking Lapangan Olahraga Kini Lebih Mudah');
        $this->get('/daftar-gor')->assertStatus(200);
        $this->get('/fasilitas')->assertStatus(200);
        $this->get('/kalender')->assertStatus(200);
        $this->get('/booking')->assertStatus(200)->assertSee('Tanpa Wajib Akun');
        $this->get('/cek-pesanan')->assertStatus(200);
        $this->get('/lupa-password')->assertStatus(200);
        $this->get('/login')->assertStatus(200)->assertSee('Lupa kata sandi?');
    }

    public function test_guest_can_book_without_account_and_receives_onscreen_receipt_barcode_email_and_whatsapp(): void
    {
        Mail::fake();

        $gor = Gor::where('code', 'GOR-02')->firstOrFail();
        $court = Court::where('code', 'PNT-TN-01')->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->orderBy('start_time')->firstOrFail();
        $date = now()->addDays(2)->toDateString();

        $response = $this->withSession(['_token' => 'guest-csrf'])
            ->post(route('booking.store'), [
                '_token' => 'guest-csrf',
                'gor_id' => $gor->id,
                'court_id' => $court->id,
                'booking_date' => $date,
                'time_slot_ids' => [$slot->id],
                'customer_name' => 'Tamu Tanpa Akun',
                'customer_whatsapp' => '081299887766',
                'customer_email' => 'tamu@example.com',
                'activity_type' => 'Olahraga Pagi',
                'participant_count' => 2,
                'payment_method' => 'bank_transfer',
            ]);

        $booking = Booking::where('customer_email', 'tamu@example.com')->firstOrFail();
        $this->assertNull($booking->user_id);
        $this->assertNotEmpty($booking->access_token);

        // Redirects directly to the on-screen Struk & Barcode page
        $response->assertRedirect($booking->receiptUrl());

        $receiptPage = $this->get($booking->receiptUrl());
        $receiptPage->assertStatus(200)
            ->assertSee($booking->booking_code)
            ->assertSee('Struk Pesanan & Barcode Siap Digunakan')
            ->assertSee('data:image/png;base64,');

        // Guest can download Struk PDF & E-Tiket PDF via token
        $this->get(route('booking.invoice.pdf', ['bookingCode' => $booking->booking_code, 'token' => $booking->access_token]))
            ->assertStatus(200);
        $this->get(route('booking.ticket.pdf', ['bookingCode' => $booking->booking_code, 'token' => $booking->access_token]))
            ->assertStatus(200);

        // Email with PDF receipt & QR was sent to guest email
        Mail::assertSent(BookingNotificationMail::class, function (BookingNotificationMail $mail) use ($booking) {
            return $mail->hasTo('tamu@example.com')
                && $mail->booking->id === $booking->id
                && count($mail->attachments()) === 1;
        });

        // WhatsApp receipt formatter contains booking code & receipt link
        $waText = app(NotificationService::class)->formatWhatsAppReceipt($booking, 'Booking Berhasil Dibuat', 'Pesanan dibuat.');
        $this->assertStringContainsString($booking->booking_code, $waText);
        $this->assertStringContainsString($booking->access_token, $waText);
    }

    public function test_guest_can_lookup_receipt_via_track_form_and_strangers_are_blocked(): void
    {
        $court = Court::where('code', 'PNT-TN-02')->firstOrFail();
        $slot = TimeSlot::where('gor_id', $court->gor_id)->orderBy('start_time')->firstOrFail();
        $booking = app(BookingService::class)->createBooking(
            $this->bookingPayload($court, $slot, now()->addDays(3)->toDateString())
        );

        // Fresh unauthenticated visitor without token or session is blocked from guessing code
        $this->get(route('booking.show', $booking->booking_code))->assertStatus(403);

        // Wrong phone/email on /cek-pesanan fails
        $this->withSession(['_token' => 'trk'])
            ->post(route('booking.track.search'), [
                '_token' => 'trk',
                'booking_code' => $booking->booking_code,
                'contact' => '089999999999',
            ])
            ->assertSessionHasErrors('booking_code');

        // Matching WhatsApp redirects to the full receipt with token
        $this->withSession(['_token' => 'trk'])
            ->post(route('booking.track.search'), [
                '_token' => 'trk',
                'booking_code' => $booking->booking_code,
                'contact' => '081200000000',
            ])
            ->assertRedirect($booking->receiptUrl());
    }

    public function test_prevents_double_booking_on_same_court_date_and_slot(): void
    {
        $bookingService = app(BookingService::class);
        $gor = Gor::firstOrFail();
        $court = Court::where('gor_id', $gor->id)->where('status', 'active')->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $date = now()->addDays(2)->toDateString();

        $booking1 = $bookingService->createBooking($this->bookingPayload($court, $slot, $date));
        $this->assertStringStartsWith('SRG-', $booking1->booking_code);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('baru saja dipesan oleh pengguna lain');

        $bookingService->createBooking($this->bookingPayload($court, $slot, $date));
    }

    public function test_maintenance_schedule_blocks_booking(): void
    {
        $bookingService = app(BookingService::class);
        $gor = Gor::firstOrFail();
        $court = Court::where('gor_id', $gor->id)->where('status', 'active')->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $date = now()->addDays(3)->toDateString();

        MaintenanceSchedule::create([
            'court_id' => $court->id,
            'maintenance_date' => $date,
            'start_time' => $slot->start_time,
            'end_time' => $slot->end_time,
            'reason_type' => 'perawatan',
            'description' => 'Perawatan rutin',
            'is_active' => true,
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('diblokir karena jadwal maintenance');

        $bookingService->createBooking($this->bookingPayload($court, $slot, $date));
    }

    public function test_expired_unpaid_booking_releases_slot(): void
    {
        $bookingService = app(BookingService::class);
        $gor = Gor::firstOrFail();
        $court = Court::where('gor_id', $gor->id)->where('status', 'active')->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $date = now()->addDays(4)->toDateString();

        $booking = $bookingService->createBooking($this->bookingPayload($court, $slot, $date));
        $booking->update(['payment_deadline' => now()->subMinutes(5)]);

        $expiredCount = $bookingService->expireUnpaidBookings();
        $this->assertEquals(1, $expiredCount);
        $this->assertEquals(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertEquals(BookingDetail::SLOT_RELEASED, $booking->details()->first()->slot_status);

        $newBooking = $bookingService->createBooking($this->bookingPayload($court, $slot, $date));
        $this->assertEquals(Booking::STATUS_PENDING, $newBooking->status);
    }

    public function test_three_role_isolation_and_gor_scope_security(): void
    {
        $regularUser = User::where('email', 'user@example.com')->firstOrFail();
        $admin1 = User::where('email', 'admin1@disparpora-karawang.go.id')->firstOrFail();
        $gor3 = Gor::where('code', 'GOR-03')->firstOrFail();

        // Role user cannot access admin dashboard
        $this->actingAs($regularUser)->get('/admin/dashboard')->assertStatus(403);

        // Admin assigned to GOR-01 cannot edit GOR-03
        $this->actingAs($admin1)->get("/admin/gor/{$gor3->id}/edit")->assertStatus(403);

        // Admin cannot access Superadmin-only settings
        $this->actingAs($admin1)->get('/admin/pengaturan')->assertStatus(403);
    }

    public function test_payment_verification_and_admin_checkin_flow(): void
    {
        $bookingService = app(BookingService::class);
        $paymentService = app(PaymentService::class);

        $gor = Gor::where('code', 'GOR-01')->firstOrFail();
        $court = Court::where('gor_id', $gor->id)->where('status', 'active')->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $admin1 = User::where('email', 'admin1@disparpora-karawang.go.id')->firstOrFail();

        $booking = $bookingService->createBooking($this->bookingPayload($court, $slot, now()->addDay()->toDateString()));

        $payment = $booking->latestPayment;
        $paymentService->verifyPayment($payment, $admin1);

        $this->assertEquals(Payment::STATUS_PAID, $payment->fresh()->status);
        $this->assertEquals(Booking::STATUS_CONFIRMED, $booking->fresh()->status);

        // Admin checks in customer
        $this->actingAs($admin1)
            ->withSession(['_token' => 'test-token'])
            ->post(route('admin.bookings.checkin', $booking), ['_token' => 'test-token'])
            ->assertRedirect();

        $this->assertEquals(Booking::STATUS_CHECKED_IN, $booking->fresh()->status);

        // Admin can download Invoice PDF with QR Code
        $this->actingAs($admin1)->get(route('booking.invoice.pdf', $booking->booking_code))->assertStatus(200);
    }

    public function test_non_contiguous_slots_are_rejected(): void
    {
        $court = Court::where('code', 'PNT-TN-01')->firstOrFail();
        $slots = TimeSlot::where('gor_id', $court->gor_id)->orderBy('start_time')->take(3)->get();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('harus berurutan');

        app(BookingService::class)->createBooking(
            $this->bookingPayload($court, [$slots[0], $slots[2]], now()->addDays(5)->toDateString())
        );
    }

    public function test_three_tennis_courts_and_admin_approval_flow(): void
    {
        $this->assertEquals(3, Court::where('code', 'like', 'PNT-TN-%')->where('status', 'active')->count());
        $this->assertEquals(0, Court::where('code', 'like', 'ADR-BD-%')->where('status', 'active')->count());
        $this->assertEquals(0, Court::where('code', 'like', 'ADR-FT-%')->where('status', 'active')->count());

        $service = app(BookingService::class);
        $admin2 = User::where('email', 'admin2@disparpora-karawang.go.id')->firstOrFail();
        $court = Court::where('code', 'PNT-TN-01')->firstOrFail();
        $slots = TimeSlot::where('gor_id', $court->gor_id)->orderBy('start_time')->take(2)->get();
        $date = now()->addDays(7)->toDateString();

        $approved = $service->createBooking($this->bookingPayload($court, $slots[0], $date));
        $service->approveBooking($approved, $admin2);
        $this->assertEquals(Booking::STATUS_CONFIRMED, $approved->fresh()->status);

        $rejected = $service->createBooking($this->bookingPayload($court, $slots[1], $date));
        $service->rejectBooking($rejected, 'Jadwal bentrok kegiatan dinas', $admin2);
        $this->assertEquals(Booking::STATUS_REJECTED, $rejected->fresh()->status);
        $this->assertEquals(BookingDetail::SLOT_RELEASED, $rejected->details()->first()->slot_status);
    }

    protected function bookingPayload(Court $court, TimeSlot|array $slots, string $date): array
    {
        $slots = $slots instanceof TimeSlot ? [$slots] : $slots;

        return [
            'gor_id' => $court->gor_id,
            'court_id' => $court->id,
            'booking_date' => $date,
            'time_slot_ids' => collect($slots)->pluck('id')->all(),
            'customer_name' => 'Pemesan Uji',
            'customer_whatsapp' => '081200000000',
            'customer_email' => 'uji@example.com',
            'activity_type' => 'Latihan',
            'participant_count' => 4,
            'payment_method' => 'bank_transfer',
        ];
    }
}
