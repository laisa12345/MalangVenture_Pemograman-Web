<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city', 100);
            $table->string('address')->nullable();
            $table->string('category', 80)->default('Alam');
            $table->text('description');
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['city', 'category', 'is_active']);
        });
    }

    public function down(): void { Schema::dropIfExists('destinations'); }
};
