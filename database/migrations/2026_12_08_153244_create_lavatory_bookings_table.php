<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lavatory_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lavatory_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('booked_for');
            $table->timestamps();

            // stops two people booking the same slot
            $table->unique(['lavatory_id', 'booked_for']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lavatory_bookings');
    }
};
