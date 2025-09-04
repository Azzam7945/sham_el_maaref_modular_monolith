<?php

namespace Modules\Examinations\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Subject;
use Modules\Examinations\Database\factories\StudentMarkFactory;
use Modules\Users\App\Models\Student;

class StudentMark extends Model
{
    use HasFactory;
    protected $table = 'student_marks';

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'academic_term_id',
        'subject_id',
        'mark_type_id',
        'mark_value',
        'date',
        'note_type_id',
    ];

    protected $casts = [
        'date' => 'date',
        'mark_value' => 'decimal:2',
    ];

    // العلاقات

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function markType(): BelongsTo
    {
        return $this->belongsTo(MarkType::class);
    }

   
}
