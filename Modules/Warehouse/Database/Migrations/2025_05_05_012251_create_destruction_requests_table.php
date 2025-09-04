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
        Schema::create('destruction_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade'); // أمين المستودع
            //$table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null'); // المدير
            $table->enum('status', ['pending', 'approved', 'destroyed'])->default('pending');
            //$table->timestamp('approved_at')->nullable();
           // $table->timestamp('destroyed_at')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destruction_requests');
    }
};
