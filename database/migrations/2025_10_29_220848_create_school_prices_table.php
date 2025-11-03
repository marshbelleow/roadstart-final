<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('school_prices', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->unique();
            
            // Theoretical
            $table->integer('theoretical_car')->nullable();
            $table->integer('theoretical_motorcycle')->nullable();

            // Practical - Car
            $table->integer('car_beginner')->nullable();
            $table->integer('car_intermediate')->nullable();
            $table->integer('car_advanced')->nullable();
            $table->integer('car_defensive')->nullable();
            $table->integer('car_per_hour')->nullable();

            // Practical - Motorcycle
            $table->integer('motor_beginner')->nullable();
            $table->integer('motor_intermediate')->nullable();
            $table->integer('motor_advanced')->nullable();
            $table->integer('motor_defensive')->nullable();
            $table->integer('motor_per_hour')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('school_prices');
    }
};

