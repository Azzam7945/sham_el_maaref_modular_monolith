<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\JobApplicationFactory;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_vacancy_id',
        'user_id',
        'status',
        'first_name',
        'last_name',
        'father_name',
        'mother_name',
        'email',
        'place_of_birth',
        'date_of_birth',
        'nationality',
        'national_id',
        'gender',
        'marital_status',
        'spouse_name',
        'spouse_job',
        'children_count',
        'address',
        'phone',
        'mobile',
        'excel',
        'word',
        'powerpoint',
        'english',
        'french',
        'other_languages',
        'training_courses',
        'hobbies',
        'skills',
        'last_salary',
        'expected_salary',
        'job_source',
        'desired_position',
        'can_work_under_pressure',
        'has_other_job',
    ];

    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function qualifications()
    {
        return $this->hasMany(JobQualification::class);
    }

    public function experiences()
    {
        return $this->hasMany(JobExperience::class);
    }

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
