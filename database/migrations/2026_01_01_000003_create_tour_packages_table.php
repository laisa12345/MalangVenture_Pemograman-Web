<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->unsignedSmallInteger('duration_days')->default(1);
            $table->decimal('price_per_person', 12, 2);
            $table->unsignedSmallInteger('min_participants')->default(1);
            $table->unsignedSmallInteger('max_participants')->default(20);
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destination_tour_package', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tour_package_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('visit_order')->default(1);
            $table->timestamps();
            $table->unique(['destination_id', 'tour_package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_tour_package');
        Schema::dropIfExists('tour_packages');
    }
};
