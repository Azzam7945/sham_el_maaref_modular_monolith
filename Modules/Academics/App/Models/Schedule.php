<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Academics\Database\factories\ScheduleFactory;
use Modules\Users\App\Models\Employee;

class Schedule extends Model
{
    use HasFactory;


    protected $fillable = [
        'employee_id',
        'classroom_id',
        'section_id',
        'day',
        'period_id',
        'subject_id',
        'academic_year_id',
        'academic_term_id',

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

    // public function day()
    // {

    //     return $this->belongsTo(Day::class);
    // }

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


    public function teachingSession()
    {
        return $this->hasOne(TeachingSession::class, 'period_id', 'period_id')
            ->whereColumn('teaching_sessions.classroom_id', 'classroom_id')
            ->whereColumn('teaching_sessions.section_id', 'section_id')
            ->whereColumn('teaching_sessions.subject_id', 'subject_id')
            ->whereColumn('teaching_sessions.academic_year_id', 'academic_year_id')
            ->whereColumn('teaching_sessions.academic_term_id', 'academic_term_id');
    }



    public function getDayNameAttribute(): string
    {
        return [
            'Saturday',
            'Sunday',
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday'
        ][$this->day];
    }

    // protected static function newFactory(): ScheduleFactory
    // {
    //     return ScheduleFactory::new();
    // }
}
