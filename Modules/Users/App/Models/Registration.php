<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Classroom;
use Modules\Core\App\Models\Status;
use Modules\Finance\App\Models\Invoice;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Transport\App\Models\TransportRoute;
use Modules\Users\Database\factories\RegisterFactory;

class Registration extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [

        'parent_id',
        'classroom_id',
        'student_id',
        'academic_year_id',
        'first_name',
        'last_name',
        'status',
        'terms_agreed',
        'previous_school',
        'gender',
        'grade_9_score',
        'father_name',
        'father_job',
        'mother_name',
        'mother_job',
        'condition',
        'religion',
        'address',
        'father_mobile',
        'mother_mobile',
        'telephone',
        'national_id',
        'transportation',
        'educational_follow_up',
        'fees_responsible',
        'initial_payment_status',
        'documents_status',
        'is_existing_student',
        'admin_notes',
        'user_id',
        'transport_route_id'
    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }


    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }


    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function invoices()
    {
        return $this->hasMany(StudentInvoice::class, 'registration_request_id');
    }


    public function registrationPeriod()
    {
        return $this->belongsTo(RegistrationPeriod::class);
    }


    public function transportRoute()
    {
        return $this->belongsTo(TransportRoute::class);
    }


    // protected static function newFactory(): RegisterFactory
    // {
    //     return RegisterFactory::new();
    // }
}
