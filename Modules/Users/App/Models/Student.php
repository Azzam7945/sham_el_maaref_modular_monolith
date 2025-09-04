<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\StudentPointLog;
use Modules\Academics\App\Models\StudentYearRecord;
use Modules\Core\App\Models\Status;
use Modules\Finance\App\Models\Invoice;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Transport\App\Models\TransportStudents;
use Modules\Users\Database\factories\StudentFactory;

class Student extends Model
{

    use HasFactory;


    protected $fillable = ['user_id', 'parent_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(ParentModel::class, 'parent_id');
    }


    public function invoices()
    {
        return $this->hasMany(StudentInvoice::class);
    }

    public function yearRecords()
    {
        return $this->hasMany(StudentYearRecord::class);
    }


    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function getFullNameAttribute(): ?string
    {
        return $this->user?->first_name . ' ' . $this->user?->last_name;
    }

    public function transportStudents()
    {
        return $this->hasmany(TransportStudents::class);
    }

    // داخل Student.php
    public function pointLogs()
    {
        return $this->hasMany(StudentPointLog::class);
    }

    protected static function newFactory(): StudentFactory
    {
        //return StudentFactory::new();
    }
}
