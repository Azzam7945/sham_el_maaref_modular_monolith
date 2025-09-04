<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\JobQualificationFactory;

class JobQualification extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'job_application_id',
        'degree',
        'specialization',
        'institution',
        'obtained_at',
    ];

    public function application()
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }
}
