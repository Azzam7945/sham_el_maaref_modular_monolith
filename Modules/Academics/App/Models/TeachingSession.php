<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\TeachingSessionFactory;
use Modules\Users\App\Models\Employee;

class TeachingSession extends Model
{
    use HasFactory;


    protected $fillable = [
        'employee_id',
        'classroom_id',
        'section_id',
        'subject_id',
        'period_id',
        'day',
        'date',
        'lesson_title',
        'signed_at',
        'academic_year_id',
        'academic_term_id',
        'reason',
        'is_started',
    ];

    protected $casts = [
        'date' => 'date',
        'signed_at' => 'datetime',
        'is_started' => 'boolean',
    ];


    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function academicTerm()
    {
        return $this->belongsTo(AcademicTerm::class);
    }
    // TeachingSession.php
// TeachingSession.php
public function absentees()
{
    return $this->hasMany(StudentAttendance::class, 'teaching_session_id')
        ->where('status', 'absent')
        ->with('student.user');
}






public function scopeWithAbsentees($query)
{
    return $query->with(['absentees.student.user']);
}


}
