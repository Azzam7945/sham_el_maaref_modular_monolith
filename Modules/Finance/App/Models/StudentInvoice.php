<?php

namespace Modules\Finance\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Finance\Database\factories\StudentInvoiceFactory;
use Modules\Users\App\Models\Registration;
use Modules\Users\App\Models\Student;

class StudentInvoice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'installment_id',
        'registration_request_id',
        'invoice_number',
        'amount',
        'is_paid',
        'paid_at',
        'description',
        'type',
        'payment_method',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function installment()
    {
        return $this->belongsTo(Installment::class);
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class, 'registration_request_id');
    }

    public function getStudentNameAttribute(): ?string
    {
        return $this->student?->full_name;
    }
}
