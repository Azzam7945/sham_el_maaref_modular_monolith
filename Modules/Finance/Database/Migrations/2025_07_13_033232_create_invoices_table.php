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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // الأب الذي دفع
            $table->foreignId('registration_id')->nullable()->constrained('registrations')->onDelete('set null');
            $table->foreignId('student_id')->nullable()->constrained('students')->onDelete('set null');
            $table->string('invoice_number')->unique();

            $table->enum('type', ['registration', 'monthly', 'activity', 'books', 'uniform', 'transport'])->default('registration');
            $table->decimal('amount', 10, 2);
            $table->string('description')->nullable();

            $table->timestamp('paid_at')->nullable(); // متى تم الدفع
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
