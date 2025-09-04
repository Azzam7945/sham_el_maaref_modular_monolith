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
        Schema::create('book_reserves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('status_id')->constrained()->onDelete('cascade');
            $table->date('return_date')->nullable(); 
            $table->date('actual_return_date')->nullable(); 
            $table->date('confirm_date')->nullable(); 

            
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('book_reserves');
    }
};
