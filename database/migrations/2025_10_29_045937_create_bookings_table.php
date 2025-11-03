<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // links to users
            $table->string('school_name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->date('dob')->nullable();
            $table->string('phone')->nullable();
            $table->string('license_code')->nullable();
            $table->string('lesson_type')->nullable();
            $table->string('vehicle_type')->nullable();
            $table->string('lesson_package')->nullable();
            $table->string('transmission')->nullable();
            $table->string('motor_type')->nullable();
            $table->string('lesson_date')->nullable();
            $table->string('lesson_time')->nullable();
            $table->string('duration')->nullable();
            $table->string('location')->nullable();
            $table->string('mode_of_lesson')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('status')->default('Upcoming');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
}