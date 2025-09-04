<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\ReturnRequestItemFactory;

class ReturnRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_request_id',
        'item_id',
        'variation_option_id',
        'returned_quantity',
    ];

    public function returnRequest()
    {
        return $this->belongsTo(ReturnRequest::class);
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
