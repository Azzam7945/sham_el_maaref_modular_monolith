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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->foreignId('transport_route_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            //$table->string('grade'); // Grade
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed', 'cancelled'])->default('pending');
            $table->boolean('terms_agreed')->default(false);
            $table->string('previous_school'); // Previous school
            $table->enum('gender', ['male', 'female']); // Gender
            $table->integer('grade_9_score')->nullable(); // Grade 9 score (if available)
            $table->string('father_name'); // Father's name
            $table->string('father_job'); // Father's occupation
            $table->string('mother_name'); // Mother's name
            $table->string('mother_job');
            $table->enum('condition', ['old', 'new']); // Status (Old/New)
            $table->enum('religion', ['islam', 'christianity']); // Religion
            $table->string('address');
            $table->string('father_mobile'); // Father's mobile number
            $table->string('mother_mobile'); // Mother's mobile number
            $table->string('telephone')->nullable(); // Landline phone number
            $table->string('national_id');
            $table->enum('transportation', ['with', 'without']); // Transportation (With/Without)
            $table->enum('educational_follow_up', ['father', 'mother']); // Educational follow-up (Father/Mother)
            $table->enum('fees_responsible', ['father', 'mother']); // Responsible for tuition fees (Father/Mother)
            $table->enum('initial_payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->enum('documents_status', ['uploaded', 'required', 'not_required', 'rejected', 'completed'])->default('not_required');

            $table->boolean('is_existing_student')->default(false);
            $table->text('admin_notes')->nullable();
            // $table->timestamp('registration_verified_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
