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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('screen_id')->constrained();
            $table->string('art_path');
            $table->unsignedInteger('art_width');
            $table->unsignedInteger('art_height');
            $table->decimal('daily_price', 8, 2);
            $table->unsignedInteger('days');
            $table->decimal('total_price', 10, 2);
            $table->timestamps();

            $table->unique(['campaign_id', 'screen_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
