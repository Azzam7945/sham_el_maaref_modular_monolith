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
       Schema::create('transport_schedules', function (Blueprint $table) {
    $table->id();
    $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
    $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
    $table->unsignedTinyInteger('day')
        ->comment('0=Saturday, 1=Sunday, 2=Monday, 3=Tuesday, 4=Wednesday, 5=Thursday, 6=Friday');
    $table->time('morning_departure_time')->nullable();
    $table->time('afternoon_departure_time')->nullable();
    $table->timestamps();

    // ✅ اسم مخصص للمفتاح
    $table->unique(
        ['vehicle_id', 'academic_year_id', 'day'],
        'ts_vehicle_academic_day_unique'
    );
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_schedules');
    }
};
