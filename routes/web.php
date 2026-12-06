<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GorController as AdminGorController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SportCategoryController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Webhook\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

// Public Portal
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/daftar-gor', [PublicController::class, 'gors'])->name('public.gors');
Route::get('/daftar-gor/{gor:slug}', [PublicController::class, 'gorDetail'])->name('public.gors.show');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('public.facilities');
Route::get('/kalender', [PublicController::class, 'calendar'])->name('public.calendar');
Route::get('/api/calendar-events', [PublicController::class, 'calendarEvents'])->name('api.calendar.events');
Route::get('/informasi', [PublicController::class, 'announcements'])->name('public.announcements');

// Booking Flow (Public & Authenticated)
Route::get('/api/booking/courts', [BookingController::class, 'getCourts'])->name('api.booking.courts');
Route::get('/api/booking/slots', [BookingController::class, 'getAvailableSlots'])->name('api.booking.slots');
Route::get('/verifikasi/{bookingCode}', [BookingController::class, 'verify'])->name('booking.verify');

// Booking wajib login: setiap reservasi terikat ke akun & hanya dapat diakses pemiliknya/petugas GOR terkait.
Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->middleware('throttle:15,1')->name('booking.store');
    Route::get('/booking/{bookingCode}', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{bookingCode}/payment', [BookingController::class, 'submitPayment'])->name('booking.payment');
    Route::get('/booking/{bookingCode}/invoice-pdf', [BookingController::class, 'downloadInvoice'])->name('booking.invoice.pdf');
    Route::get('/booking/{bookingCode}/ticket-pdf', [BookingController::class, 'downloadTicket'])->name('booking.ticket.pdf');
});

// Midtrans Webhook
Route::post('/webhook/midtrans', [MidtransWebhookController::class, 'handle'])->name('webhook.midtrans');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/lupa-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pelanggan Dashboard
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');
    Route::get('/booking', [PelangganDashboardController::class, 'bookings'])->name('bookings');
    Route::get('/pembayaran', [PelangganDashboardController::class, 'payments'])->name('payments');
    Route::post('/booking/{booking}/cancel', [PelangganDashboardController::class, 'cancelBooking'])->name('bookings.cancel');
    Route::post('/booking/{booking}/review', [PelangganDashboardController::class, 'submitReview'])->name('bookings.review');
    Route::get('/profil', [PelangganDashboardController::class, 'profile'])->name('profile');
    Route::put('/profil', [PelangganDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [PelangganDashboardController::class, 'updatePassword'])->name('password.change');
});

// Petugas Dashboard
Route::middleware(['auth', 'role:petugas,admin_gor,super_admin'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    Route::post('/booking/{booking}/check-in', [PetugasDashboardController::class, 'checkIn'])->name('checkin');
    Route::post('/booking/{booking}/complete', [PetugasDashboardController::class, 'complete'])->name('complete');
});

// Admin GOR Dashboard redirect alias
Route::middleware(['auth', 'role:admin_gor'])->get('/admin-gor/dashboard', [AdminDashboardController::class, 'index'])->name('admin-gor.dashboard');

// Super Admin & Admin GOR Shared Management Area
Route::middleware(['auth', 'role:super_admin,admin_gor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // GOR & Schedules
    Route::get('/gor', [AdminGorController::class, 'index'])->name('gor.index');
    Route::get('/gor/{gor}/edit', [AdminGorController::class, 'edit'])->name('gor.edit');
    Route::put('/gor/{gor}', [AdminGorController::class, 'update'])->name('gor.update');
    Route::get('/jadwal-operasional', [AdminGorController::class, 'schedules'])->name('schedules.index');
    Route::put('/gor/{gor}/operating-hours', [AdminGorController::class, 'updateOperatingHours'])->name('gor.operating-hours');
    Route::post('/gor/{gor}/time-slots', [AdminGorController::class, 'storeTimeSlot'])->name('gor.time-slots.store');
    Route::post('/time-slots/{timeSlot}/toggle', [AdminGorController::class, 'toggleTimeSlot'])->name('time-slots.toggle');

    // Courts & Pricing
    Route::delete('/courts/images/{image}', [CourtController::class, 'destroyImage'])->name('courts.images.destroy');
    Route::resource('courts', CourtController::class)->except(['show']);
    Route::get('/tarif', [CourtController::class, 'pricingIndex'])->name('pricing.index');
    Route::post('/tarif', [CourtController::class, 'storePricingRule'])->name('pricing.store');
    Route::delete('/tarif/{pricingRule}', [CourtController::class, 'deletePricingRule'])->name('pricing.destroy');

    // Bookings & Payments
    Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/approve', [BookingManagementController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [BookingManagementController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/cancel', [BookingManagementController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/pembayaran', [BookingManagementController::class, 'payments'])->name('payments.index');
    Route::post('/pembayaran/{payment}/verify', [BookingManagementController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/pembayaran/{payment}/reject', [BookingManagementController::class, 'rejectPayment'])->name('payments.reject');
    Route::post('/refund/{refund}/process', [BookingManagementController::class, 'processRefund'])->name('refunds.process');

    // Maintenance
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance', [MaintenanceController::class, 'store'])->name('maintenance.store');
    Route::delete('/maintenance/{maintenance}', [MaintenanceController::class, 'destroy'])->name('maintenance.destroy');

    // Reports & Export
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/laporan/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Super Admin Only Routes
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/gor/create', [AdminGorController::class, 'create'])->name('gor.create');
        Route::post('/gor', [AdminGorController::class, 'store'])->name('gor.store');
        Route::delete('/gor/{gor}', [AdminGorController::class, 'destroy'])->name('gor.destroy');

        Route::get('/kategori-olahraga', [SportCategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori-olahraga', [SportCategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori-olahraga/{category}', [SportCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori-olahraga/{category}', [SportCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/pengguna', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserManagementController::class, 'store'])->name('users.store');
        Route::post('/pengguna/{user}/toggle', [UserManagementController::class, 'toggleActive'])->name('users.toggle');

        Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/log-aktivitas', [SettingController::class, 'activityLogs'])->name('activity-logs.index');
    });
});
