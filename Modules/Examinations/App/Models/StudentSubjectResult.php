<?php

namespace Modules\Examinations\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Subject;
use Modules\Examinations\Database\factories\StudentSubjectResultFactory;
use Modules\Users\App\Models\Student;

class StudentSubjectResult extends Model
{
    use HasFactory;


    protected $table = 'student_subject_results';

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'academic_term_id',
        'subject_id',

        'final_mark',

        'theorical_mark',
        'exam_mark',
    ];

    protected $casts = [
        'final_mark' => 'decimal:2',
        'theorical_mark'  => 'decimal:2',
        'exam_mark'         => 'decimal:2',
    ];

    // علاقات

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function academicTerm()
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
