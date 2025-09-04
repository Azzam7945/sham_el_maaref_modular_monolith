<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\StudentYearRecordFactory;
use Modules\Users\App\Models\Student;

class StudentYearRecord extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'academic_year_id',
        'classroom_id',
        'section_id',
        'status',
        'enrollment_date',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
    ];


    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
    
    protected static function newFactory(): StudentYearRecordFactory
    {
        //return StudentYearRecordFactory::new();
    }
}
