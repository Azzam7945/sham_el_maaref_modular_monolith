<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_daily_qr_codes_table.php
public function up()
{
    Schema::create('daily_qr_codes', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();

        $table->date('date');
        $table->dateTime('valid_until');
        $table->foreignId('status_id')->constrained()->cascadeOnDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_qr_codes');
    }
};
