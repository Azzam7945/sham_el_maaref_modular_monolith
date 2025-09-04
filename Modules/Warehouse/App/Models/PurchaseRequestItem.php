<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\PurchaseRequestItemFactory;

class PurchaseRequestItem extends Model
{
    use HasFactory;


    protected $fillable = [
        'purchase_request_id',
        'item_id',
        'item_variation_id',
        'quantity'
    ];


    public function request()
    {
        return $this->belongsTo(PurchaseRequest::class, 'purchase_request_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function variation()
    {
        return $this->belongsTo(ItemVariation::class, 'item_variation_id');
    }

    public function variationOptions()
{
    return $this->belongsToMany(VariationOption::class, 'purchase_request_item_variation_option');
}

}
