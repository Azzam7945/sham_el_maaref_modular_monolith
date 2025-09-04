<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\VariationOptionFactory;

class VariationOption extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'item_variation_id',
        'value',
        'total_stored',
        'total_issued',
    ];

    public function itemVariation()
    {
        return $this->belongsTo(ItemVariation::class);
    }

    

}
