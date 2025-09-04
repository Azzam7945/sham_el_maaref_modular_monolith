<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Academics\Database\factories\StudentAttendanceFactory;
use Modules\Users\App\Models\Student;

class StudentAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teaching_session_id',
        'date',
        'day',
        'period_id',
        'subject_id',
        'session',
        'academic_year_id',
        'academic_term_id',
        'status',
        'note',
        'type',
        'recorded_by_id',
        'recorded_by_type',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function academicTerm()
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    public function recordedBy(): MorphTo
    {
        return $this->morphTo();
    }

    public function teachingSession()
{
    return $this->belongsTo(TeachingSession::class);
}

    protected static function newFactory(): StudentAttendanceFactory
    {
        // return StudentAttendanceFactory::new();
    }
}
