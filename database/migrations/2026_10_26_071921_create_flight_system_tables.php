<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('city');
            $table->string('name');
            $table->string('terminal')->nullable();
            $table->string('timezone')->default('WIB');
            $table->timestamps();
        });

        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->string('flight_number')->index();
            $table->string('airline');
            $table->string('airline_class');
            $table->string('aircraft');
            $table->foreignId('origin_id')->constrained('airports')->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained('airports')->cascadeOnDelete();
            $table->string('depart_time');
            $table->string('arrive_time');
            $table->string('duration');
            $table->string('flight_type')->default('Langsung');
            $table->string('cabin_class')->default('Ekonomi');
            $table->integer('base_price');
            $table->integer('tax_price')->default(0);
            $table->integer('total_price')->default(0);
            $table->string('baggage')->default('20 kg');
            $table->string('cabin_baggage')->default('7 kg');
            $table->json('facilities')->nullable();
            $table->integer('seats_left')->default(150);
            $table->string('badge')->nullable();
            $table->string('badge_color')->nullable();
            $table->string('time_category')->default('pagi');
            $table->string('status')->default('SCHEDULED');
            $table->string('gate')->nullable();
            $table->string('terminal')->nullable();
            $table->string('altitude')->nullable();
            $table->string('speed')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique()->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('flight_id')->constrained('flights')->cascadeOnDelete();
            $table->date('travel_date');
            $table->string('trip_type')->default('oneway');
            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('contact_phone');
            $table->integer('total_passengers')->default(1);
            $table->string('cabin_class')->default('Ekonomi');
            $table->integer('base_amount');
            $table->integer('tax_amount')->default(0);
            $table->integer('discount_amount')->default(0);
            $table->integer('final_amount');
            $table->string('voucher_code')->nullable();
            $table->string('payment_method');
            $table->string('payment_status')->default('PENDING');
            $table->dateTime('payment_time')->nullable();
            $table->string('booking_status')->default('CONFIRMED');
            $table->timestamps();
        });

        Schema::create('passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('title')->default('Tuan');
            $table->string('full_name');
            $table->string('identity_type')->default('KTP');
            $table->string('identity_number')->nullable();
            $table->string('seat_number');
            $table->string('eticket_number')->unique();
            $table->boolean('is_checked_in')->default(false);
            $table->dateTime('checked_in_at')->nullable();
            $table->string('boarding_pass_code')->nullable();
            $table->timestamps();
        });

        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flight_id')->constrained('flights')->cascadeOnDelete();
            $table->date('travel_date');
            $table->string('seat_number');
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('passenger_id')->nullable()->constrained('passengers')->cascadeOnDelete();
            $table->boolean('is_occupied')->default(true);
            $table->timestamps();

            $table->unique(['flight_id', 'travel_date', 'seat_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
        Schema::dropIfExists('passengers');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('flights');
        Schema::dropIfExists('airports');
    }
};
