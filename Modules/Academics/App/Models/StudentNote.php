<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\StudentNoteFactory;
use Modules\Users\App\Models\Employee;
use Modules\Users\App\Models\Student;

class StudentNote extends Model
{
    use HasFactory;

    protected $table = 'student_notes';

    protected $fillable = [
        'student_id',
        'employee_id',
        'academic_year_id',
        'academic_term_id',
        'subject_id',
        'date',
        'type',
        'content'

    ];

    protected $dates = [
        'date',
        'created_at',
        'updated_at',
    ];



    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function academicTerm()
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    public function subject()      { return $this->belongsTo(Subject::class); }

}
