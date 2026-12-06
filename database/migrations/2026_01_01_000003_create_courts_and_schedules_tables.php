<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->ulid('uuid')->unique();
            $table->foreignId('gor_id')->constrained('gor')->cascadeOnDelete();
            $table->foreignId('sport_category_id')->constrained('sport_categories')->restrictOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->unsignedInteger('capacity')->default(10);
            $table->string('floor_type', 100)->nullable();
            $table->string('status', 30)->default('active')->index(); // active, maintenance, inactive
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('base_price', 12, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['gor_id', 'sport_category_id', 'status']);
        });

        Schema::create('operating_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gor_id')->constrained('gor')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 0 = Minggu .. 6 = Sabtu
            $table->time('open_time');
            $table->time('close_time');
            $table->boolean('is_closed')->default(false);
            $table->timestamps();

            $table->unique(['gor_id', 'day_of_week']);
        });

        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gor_id')->constrained('gor')->cascadeOnDelete();
            $table->time('start_time');
            $table->time('end_time');
            $table->string('label', 50);
            $table->boolean('is_peak_hour')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['gor_id', 'start_time', 'end_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_slots');
        Schema::dropIfExists('operating_hours');
        Schema::dropIfExists('courts');
    }
};
