<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('type', 80);
            $table->string('plate_number', 20)->nullable()->unique();
            $table->unsignedTinyInteger('capacity');
            $table->decimal('price_per_day', 12, 2);
            $table->string('transmission', 40)->default('Manual');
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('vehicles'); }
};
