<?php

namespace Modules\Users\App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Communication\App\Models\Appointment;
use Modules\Communication\App\Models\AppointmentReservation;
use Modules\Communication\App\Models\UserFcmToken;
use Modules\Finance\App\Models\Invoice;
use Modules\Finance\App\Models\StudentInvoice;
use Modules\Users\Database\factories\UserFactory;
use Modules\Warehouse\App\Models\Issue;
use Modules\Warehouse\App\Models\IssueRequest;
use Modules\Warehouse\App\Models\ManualIssue;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable  implements MustVerifyEmail
{
    use HasFactory, HasRoles, HasApiTokens, Notifiable;



    protected $guard_name = 'web'; // تأكد من وجود هذا السطر

    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'phone',
        'image',
        'is_active',
        'birthday',
        'device_token',
        'email_verified_at',
        'password',
    ];

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function parent()
    {
        return $this->hasOne(ParentModel::class);
    }

    public function registeration()
    {
        return $this->hasMany(Registration::class, 'user_id');
    }

    public function invoices()
    {
        return $this->hasMany(StudentInvoice::class);
    }



    public function appointmentReservations()
    {
        return $this->hasMany(AppointmentReservation::class, 'parent_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }



    public function bookReserves()
    {
        return $this->hasMany(\Modules\Library\App\Models\BookReserve::class);
    }


    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function issueRequests()
    {
        return $this->hasMany(Issue::class, 'requested_by');
    }

    public function approvedIssueRequests()
    {
        return $this->hasMany(Issue::class, 'approved_by');
    }

    public function manualIssues()
    {
        return $this->hasMany(Issue::class, 'issued_by');
    }


    public function jobApplication()
    {
        return $this->hasOne(JobApplication::class);
    }

    public function fcmTokens()
    {
        return $this->hasMany(UserFcmToken::class);
    }


    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
