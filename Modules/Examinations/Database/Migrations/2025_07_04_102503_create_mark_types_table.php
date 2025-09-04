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
        Schema::create('mark_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedDecimal('weight', 5, 2);
            $table->boolean('is_exam')->default(false);
            // $table->unsignedInteger('point_value')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mark_types');
    }
};
