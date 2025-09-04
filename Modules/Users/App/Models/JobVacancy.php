<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\JobVacancyFactory;

class JobVacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'published_at',
        'required_age',
        'required_degree',
        'required_experience_years',
        'description',
        'status',
    ];


    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

}
