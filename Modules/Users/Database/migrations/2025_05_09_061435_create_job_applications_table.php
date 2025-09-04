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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

            // بيانات شخصية
            $table->string('first_name');
            $table->string('last_name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('email');
            $table->string('place_of_birth');
            $table->string('date_of_birth');
            $table->string('nationality');
            $table->string('national_id');
            $table->enum('gender', ['male', 'female']);
            $table->enum('marital_status', ['single', 'married', 'divorced']);
            $table->string('spouse_name')->nullable();
            $table->string('spouse_job')->nullable();
            $table->unsignedTinyInteger('children_count')->default(0);
            $table->text('address');
            $table->string('phone')->nullable();
            $table->string('mobile');

            // مهارات الحاسوب
            $table->enum('excel', ['Poor', 'Good', 'Very Good']);
            $table->enum('word', ['Poor', 'Good', 'Very Good']);
            $table->enum('powerpoint', ['Poor', 'Good', 'Very Good']);

            // اللغات
            $table->enum('english', ['Poor', 'Good', 'Very Good']);
            $table->enum('french', ['Poor', 'Good', 'Very Good']);
            $table->string('other_languages')->nullable();

            // بيانات عامة
            $table->text('training_courses')->nullable();
            $table->text('hobbies')->nullable();
            $table->text('skills')->nullable();
            $table->decimal('last_salary', 10, 2)->nullable();
            $table->decimal('expected_salary', 10, 2)->nullable();
            $table->string('job_source'); // فيسبوك - رسالة - صديق - غير ذلك
            $table->string('desired_position');
            $table->boolean('can_work_under_pressure');
            $table->boolean('has_other_job');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
