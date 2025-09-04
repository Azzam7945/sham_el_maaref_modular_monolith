<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\JobExperienceFactory;

class JobExperience extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'position',
        'workplace',
        'duration',
        'work_phone',
        'leave_date',
        'leave_reason',
    ];

    public function application()
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }
}
