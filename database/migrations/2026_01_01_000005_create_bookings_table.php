<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('service_type', 30);
            $table->foreignId('tour_package_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained()->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('pickup_location')->nullable();
            $table->unsignedSmallInteger('participant_count')->default(1);
            $table->text('customer_note')->nullable();
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 14, 2);
            $table->string('status', 30)->default('pending');
            $table->timestamps();
            $table->index(['status', 'start_date']);
        });
    }

    public function down(): void { Schema::dropIfExists('bookings'); }
};
