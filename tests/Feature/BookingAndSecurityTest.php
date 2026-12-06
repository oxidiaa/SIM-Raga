<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Court;
use App\Models\Gor;
use App\Models\MaintenanceSchedule;
use App\Models\Payment;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\BookingService;
use App\Services\PaymentService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Booking Lapangan Olahraga Kini Lebih Mudah');
        $this->get('/daftar-gor')->assertStatus(200);
        $this->get('/fasilitas')->assertStatus(200);
        $this->get('/kalender')->assertStatus(200);
        $this->get('/booking')->assertRedirect(route('login'));
        $this->get('/lupa-password')->assertStatus(200);
        $this->get('/login')->assertStatus(200)->assertSee('Lupa kata sandi?');
    }

    public function test_prevents_double_booking_on_same_court_date_and_slot(): void
    {
        $bookingService = app(BookingService::class);
        $gor = Gor::firstOrFail();
        $court = Court::where('gor_id', $gor->id)->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $date = now()->addDays(2)->toDateString();

        $booking1 = $bookingService->createBooking([
            'gor_id' => $gor->id,
            'court_id' => $court->id,
            'booking_date' => $date,
            'time_slot_ids' => [$slot->id],
            'customer_name' => 'Pemesan Pertama',
            'customer_whatsapp' => '081234567890',
            'customer_email' => 'satu@example.com',
            'activity_type' => 'Latihan',
            'participant_count' => 4,
            'payment_method' => 'bank_transfer',
        ]);

        $this->assertStringStartsWith('SRG-', $booking1->booking_code);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('baru saja dipesan oleh pengguna lain');

        $bookingService->createBooking([
            'gor_id' => $gor->id,
            'court_id' => $court->id,
            'booking_date' => $date,
            'time_slot_ids' => [$slot->id],
            'customer_name' => 'Pemesan Kedua',
            'customer_whatsapp' => '081234567891',
            'customer_email' => 'dua@example.com',
            'activity_type' => 'Latihan',
            'participant_count' => 4,
            'payment_method' => 'qris',
        ]);
    }

    public function test_maintenance_schedule_blocks_booking(): void
    {
        $bookingService = app(BookingService::class);
        $gor = Gor::firstOrFail();
        $court = Court::where('gor_id', $gor->id)->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $date = now()->addDays(3)->toDateString();

        MaintenanceSchedule::create([
            'court_id' => $court->id,
            'maintenance_date' => $date,
            'start_time' => $slot->start_time,
            'end_time' => $slot->end_time,
            'reason_type' => 'perawatan',
            'description' => 'Perawatan rutin lantai vinyl',
            'is_active' => true,
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('diblokir karena jadwal maintenance');

        $bookingService->createBooking([
            'gor_id' => $gor->id,
            'court_id' => $court->id,
            'booking_date' => $date,
            'time_slot_ids' => [$slot->id],
            'customer_name' => 'Pemesan Maintenance',
            'customer_whatsapp' => '081234567892',
            'customer_email' => 'tiga@example.com',
            'activity_type' => 'Latihan',
            'participant_count' => 4,
            'payment_method' => 'bank_transfer',
        ]);
    }

    public function test_expired_unpaid_booking_releases_slot(): void
    {
        $bookingService = app(BookingService::class);
        $gor = Gor::firstOrFail();
        $court = Court::where('gor_id', $gor->id)->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $date = now()->addDays(4)->toDateString();

        $booking = $bookingService->createBooking([
            'gor_id' => $gor->id,
            'court_id' => $court->id,
            'booking_date' => $date,
            'time_slot_ids' => [$slot->id],
            'customer_name' => 'Pemesan Expired',
            'customer_whatsapp' => '081234567893',
            'customer_email' => 'empat@example.com',
            'activity_type' => 'Latihan',
            'participant_count' => 4,
            'payment_method' => 'bank_transfer',
        ]);

        // Force deadline to past
        $booking->update(['payment_deadline' => now()->subMinutes(5)]);

        $expiredCount = $bookingService->expireUnpaidBookings();
        $this->assertEquals(1, $expiredCount);
        $this->assertEquals(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertEquals(BookingDetail::SLOT_RELEASED, $booking->details()->first()->slot_status);

        // Slot should now be bookable again
        $newBooking = $bookingService->createBooking([
            'gor_id' => $gor->id,
            'court_id' => $court->id,
            'booking_date' => $date,
            'time_slot_ids' => [$slot->id],
            'customer_name' => 'Pemesan Baru',
            'customer_whatsapp' => '081234567894',
            'customer_email' => 'lima@example.com',
            'activity_type' => 'Latihan',
            'participant_count' => 4,
            'payment_method' => 'cash_on_site',
        ]);

        $this->assertEquals(Booking::STATUS_PENDING, $newBooking->status);
    }

    public function test_role_and_gor_isolation_security(): void
    {
        $pelanggan = User::where('email', 'pelanggan@example.com')->firstOrFail();
        $adminGor1 = User::where('email', 'admingor1@disparpora-karawang.go.id')->firstOrFail();
        $gor3 = Gor::where('code', 'GOR-03')->firstOrFail();

        // Pelanggan cannot access admin dashboard
        $this->actingAs($pelanggan)->get('/admin/dashboard')->assertStatus(403);

        // Admin GOR Panatayudha cannot edit GOR Adiarsa
        $this->actingAs($adminGor1)->get("/admin/gor/{$gor3->id}/edit")->assertStatus(403);

        // Admin GOR 1 cannot access Super Admin settings
        $this->actingAs($adminGor1)->get('/admin/pengaturan')->assertStatus(403);
    }

    public function test_payment_verification_and_petugas_checkin_flow(): void
    {
        $bookingService = app(BookingService::class);
        $paymentService = app(PaymentService::class);

        $gor = Gor::where('code', 'GOR-01')->firstOrFail();
        $court = Court::where('gor_id', $gor->id)->firstOrFail();
        $slot = TimeSlot::where('gor_id', $gor->id)->firstOrFail();
        $adminGor1 = User::where('email', 'admingor1@disparpora-karawang.go.id')->firstOrFail();
        $petugas1 = User::where('email', 'petugas1@disparpora-karawang.go.id')->firstOrFail();

        $booking = $bookingService->createBooking([
            'gor_id' => $gor->id,
            'court_id' => $court->id,
            'booking_date' => now()->addDay()->toDateString(),
            'time_slot_ids' => [$slot->id],
            'customer_name' => 'Atlet Karawang',
            'customer_whatsapp' => '081234567899',
            'customer_email' => 'atlet@example.com',
            'activity_type' => 'Sparring',
            'participant_count' => 6,
            'payment_method' => 'bank_transfer',
        ]);

        $payment = $booking->latestPayment;
        $paymentService->verifyPayment($payment, $adminGor1);

        $this->assertEquals(Payment::STATUS_PAID, $payment->fresh()->status);
        $this->assertEquals(Booking::STATUS_CONFIRMED, $booking->fresh()->status);

        // Petugas checks in customer
        $this->actingAs($petugas1)
            ->withSession(['_token' => 'test-token'])
            ->post(route('petugas.checkin', $booking), ['_token' => 'test-token'])
            ->assertRedirect();

        $this->assertEquals(Booking::STATUS_CHECKED_IN, $booking->fresh()->status);

        // Invoice PDF (dengan QR Code) dapat diunduh petugas GOR terkait
        $this->actingAs($petugas1)->get(route('booking.invoice.pdf', $booking->booking_code))->assertStatus(200);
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

    public function test_three_tennis_courts_are_bookable_independently_and_extra_facilities_inactive(): void
    {
        $this->assertEquals(3, Court::where('code', 'like', 'PNT-TN-%')->where('status', 'active')->count());
        $this->assertEquals(0, Court::where('code', 'like', 'ADR-BD-%')->where('status', 'active')->count());
        $this->assertEquals(0, Court::where('code', 'like', 'ADR-FT-%')->where('status', 'active')->count());

        $slot = TimeSlot::where('gor_id', Gor::where('code', 'GOR-02')->value('id'))->orderBy('start_time')->firstOrFail();
        $date = now()->addDays(6)->toDateString();
        $service = app(BookingService::class);

        foreach (['PNT-TN-01', 'PNT-TN-02', 'PNT-TN-03'] as $code) {
            $court = Court::where('code', $code)->firstOrFail();
            $b = $service->createBooking($this->bookingPayload($court, $slot, $date));
            $this->assertEquals(Booking::STATUS_PENDING, $b->status);
        }
    }

    public function test_admin_can_approve_and_reject_pending_booking(): void
    {
        $service = app(BookingService::class);
        $admin = User::where('email', 'admingor1@disparpora-karawang.go.id')->firstOrFail();
        $court = Court::where('code', 'PNT-TN-01')->firstOrFail();
        $slots = TimeSlot::where('gor_id', $court->gor_id)->orderBy('start_time')->take(2)->get();
        $date = now()->addDays(7)->toDateString();

        $approved = $service->createBooking($this->bookingPayload($court, $slots[0], $date));
        $service->approveBooking($approved, $admin);
        $this->assertEquals(Booking::STATUS_CONFIRMED, $approved->fresh()->status);
        $this->assertEquals(BookingDetail::SLOT_CONFIRMED, $approved->details()->first()->slot_status);

        $rejected = $service->createBooking($this->bookingPayload($court, $slots[1], $date));
        $service->rejectBooking($rejected, 'Jadwal bentrok kegiatan dinas', $admin);
        $this->assertEquals(Booking::STATUS_REJECTED, $rejected->fresh()->status);
        $this->assertEquals(BookingDetail::SLOT_RELEASED, $rejected->details()->first()->slot_status);

        // Slot yang ditolak dapat dipesan lagi
        $again = $service->createBooking($this->bookingPayload($court, $slots[1], $date));
        $this->assertEquals(Booking::STATUS_PENDING, $again->status);
    }

    public function test_users_can_only_access_their_own_booking_and_verify_page_is_public(): void
    {
        $service = app(BookingService::class);
        $owner = User::where('email', 'pelanggan@example.com')->firstOrFail();
        $court = Court::where('code', 'PNT-TN-02')->firstOrFail();
        $slot = TimeSlot::where('gor_id', $court->gor_id)->orderBy('start_time')->firstOrFail();

        $booking = $service->createBooking($this->bookingPayload($court, $slot, now()->addDays(8)->toDateString()), $owner);

        $other = User::factory()->create([
            'role_id' => $owner->role_id,
            'email' => 'lain@example.com',
        ]);

        $this->get(route('booking.show', $booking->booking_code))->assertRedirect(route('login'));
        $this->actingAs($other)->get(route('booking.show', $booking->booking_code))->assertStatus(403);
        $this->actingAs($other)->get(route('booking.invoice.pdf', $booking->booking_code))->assertStatus(403);
        $this->actingAs($owner)->get(route('booking.show', $booking->booking_code))->assertStatus(200);

        // Halaman verifikasi QR publik tidak membuka data pribadi lengkap
        $this->app['auth']->logout();
        $this->get(route('booking.verify', $booking->booking_code))
            ->assertStatus(200)
            ->assertSee($booking->booking_code)
            ->assertDontSee('081200000000');
    }
}
