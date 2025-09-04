<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\StudentPointLogFactory;
use Modules\Users\App\Models\Student;

class StudentPointLog extends Model
{
    use HasFactory;


    protected $fillable = [
        'student_id',
        'academic_year_id',
        'academic_term_id',
        'point_value',
        'source_type',
        'source_id',
        'reason',
    ];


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

}
