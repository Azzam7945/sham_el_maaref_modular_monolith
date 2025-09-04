<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\EducationalStageFactory;

class EducationalStage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name'];

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }

    protected static function newFactory(): EducationalStageFactory
    {
        //return EducationalStageFactory::new();
    }
}
