<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\SectionFactory;
use Modules\Users\App\Models\Student;

class Section extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'classroom_id', 'is_active'];


    protected $casts = [
        'is_active'  => 'boolean',
    ];
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function studentYearRecords()
    {
        return $this->hasMany(StudentYearRecord::class);
    }



    public function students()
    {
        return $this->hasManyThrough(
            Student::class,
            StudentYearRecord::class,
            'section_id',   // المفتاح في student_year_records الذي يشير إلى القسم
            'id',           // المفتاح الأساسي في students
            'id',           // المفتاح الأساسي في sections
            'student_id'    // المفتاح في student_year_records الذي يشير إلى الطالب
        );
    }

    // protected static function newFactory(): SectionFactory
    // {
    //     return SectionFactory::new();
    // }
}
