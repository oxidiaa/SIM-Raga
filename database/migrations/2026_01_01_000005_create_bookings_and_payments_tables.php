<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->ulid('uuid')->unique();
            $table->string('booking_code', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('gor_id')->constrained('gor')->restrictOnDelete();
            $table->string('customer_name');
            $table->string('customer_whatsapp', 30);
            $table->string('customer_email');
            $table->string('activity_type', 120);
            $table->unsignedInteger('participant_count')->default(2);
            $table->text('notes')->nullable();
            $table->date('booking_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('duration_hours');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('extra_fee_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('status', 30)->default('pending')->index(); // pending, confirmed, checked_in, completed, cancelled, expired
            $table->timestamp('payment_deadline')->nullable()->index();
            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['gor_id', 'booking_date', 'status']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('court_id')->constrained('courts')->restrictOnDelete();
            $table->foreignId('time_slot_id')->constrained('time_slots')->restrictOnDelete();
            $table->date('slot_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('price', 12, 2);
            $table->string('slot_status', 30)->default('locked'); // locked, confirmed, released
            $table->timestamps();

            $table->index(['court_id', 'slot_date', 'time_slot_id', 'slot_status'], 'idx_booking_slot_lookup');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->ulid('uuid')->unique();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('payment_method', 40); // bank_transfer, qris, cash_on_site, midtrans
            $table->string('payment_channel', 60)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('status', 30)->default('unpaid')->index(); // unpaid, pending, paid, failed, expired, refunded
            $table->string('proof_file')->nullable();
            $table->string('midtrans_order_id', 80)->nullable()->index();
            $table->string('midtrans_snap_token')->nullable();
            $table->json('gateway_payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('status', 30)->default('requested'); // requested, approved, rejected, processed
            $table->text('reason');
            $table->string('bank_account_info')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('booking_details');
        Schema::dropIfExists('bookings');
    }
};
