<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });

        Schema::create('comfort_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('rank')->unique();
        });

        Schema::create('position_allowed_categories', function (Blueprint $table) {
            $table->foreignId('position_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('comfort_categories')->cascadeOnDelete();
            $table->primary(['position_id', 'category_id']);
        });

        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->foreignId('comfort_category_id')->constrained('comfort_categories')->restrictOnDelete();
            $table->unique(['brand', 'model']);
        });

        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone')->nullable();
        });

        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('model_id')->constrained('car_models')->restrictOnDelete();
            $table->string('plate_number')->unique();
            $table->string('vin')->unique()->nullable();
            $table->foreignId('driver_id')->unique()->constrained('drivers')->restrictOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('car_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->timestampTz('start_at');
            $table->timestampTz('end_at');
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled', 'finished'])->default('pending');
            $table->text('purpose')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_bookings');
        Schema::dropIfExists('cars');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('car_models');
        Schema::dropIfExists('position_allowed_categories');
        Schema::dropIfExists('comfort_categories');
        Schema::dropIfExists('positions');
    }
};
