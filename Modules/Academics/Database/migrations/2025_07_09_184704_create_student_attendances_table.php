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
 Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('teaching_session_id')->nullable()->constrained()->cascadeOnDelete();

            $table->date('date');
            $table->unsignedTinyInteger('day');
            $table->foreignId('period_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('session', ['morning', 'evening'])->default('morning');

            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');

            $table->enum('status', ['absent', 'excused']);
            $table->text('note')->nullable();
            $table->morphs('recorded_by');

            $table->unique(['student_id', 'date', 'period_id', 'subject_id'], 'unique_attendance_record');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_attendances');
    }
};