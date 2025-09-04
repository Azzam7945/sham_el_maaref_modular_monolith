<?php

namespace Modules\Transport\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Transport\Database\factories\TransportStudentsFactory;
use Modules\Users\App\Models\Student;
use Modules\Academics\App\Models\AcademicYear;

class TransportStudents extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'vehicle_id',
        'academic_year_id',
        'start_date',
        'end_date'
    
    ];
    

    public function student()
    {
        return $this->belongsTo(Student::class);
    }


    public function vehicle()
    {
        return $this->belongsTo(Vehicles::class, 'vehicle_id');
    }

        public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
