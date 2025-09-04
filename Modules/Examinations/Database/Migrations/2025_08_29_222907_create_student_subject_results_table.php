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
        Schema::create('student_subject_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_term_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->unsignedDecimal('theorical_mark', 5, 2)->default(0); // 👈 العلامة النظرية
            $table->unsignedDecimal('exam_mark', 5, 2)->default(0);        // 👈 علامة الامتحان
            $table->unsignedDecimal('final_mark', 5, 2)->default(0);               $table->timestamps();

            $table->unique(['student_id', 'academic_year_id', 'academic_term_id', 'subject_id'], 'unique_student_subject_result');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_subject_results');
    }
};
