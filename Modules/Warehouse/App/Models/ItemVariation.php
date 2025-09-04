<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Academics\App\Models\Classroom;
use Modules\Warehouse\Database\factories\ItemVariationFactory;

class ItemVariation extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'name',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function options()
    {
        return $this->hasMany(VariationOption::class);
    }
}
    // public function related()
    // {
    //     return match ($this->type) {
    //         'classroom' => $this->belongsTo(Classroom::class, 'related_id'),
    //         'job_uniform' => $this->belongsTo(Job::class, 'related_id'), // جدول الوظائف أو الأدوار
    //         default => null,
    //     };
    // }
