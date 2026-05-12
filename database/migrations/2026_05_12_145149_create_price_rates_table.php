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
        Schema::create('price_rates', function (Blueprint $table) {
            $table->id();
            $table->enum('field_type', ['5-a-side', '7-a-side', '11-a-side']);
            $table->enum('day_type', ['weekday', 'weekend']);
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('hourly_rate', 12, 0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_rates');
    }
};
