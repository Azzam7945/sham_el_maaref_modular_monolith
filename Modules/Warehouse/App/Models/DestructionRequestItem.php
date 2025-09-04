<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\DestructionRequestItemFactory;

class DestructionRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'destruction_request_id',
        'item_id',
        'variation_option_id',
        'quantity',
       // 'reason',
    ];

    public function destructionRequest()
    {
        return $this->belongsTo(DestructionRequest::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function variationOption()
    {
        return $this->belongsTo(VariationOption::class);
    }
}
