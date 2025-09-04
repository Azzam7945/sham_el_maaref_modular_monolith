<?php

namespace Modules\Academics\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\Database\factories\HolidayFactory;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'name',
        'academic_year_id',
        'academic_term_id',
        // 'type',
        // 'academic_year_id'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function academicTerm()
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    protected static function newFactory(): HolidayFactory
    {
        //return HolidayFactory::new();
    }
}
