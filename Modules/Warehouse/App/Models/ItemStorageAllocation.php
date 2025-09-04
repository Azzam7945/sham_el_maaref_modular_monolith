<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\ItemStorageAllocationFactory;

class ItemStorageAllocation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'item_id',
        'variation_option_id',
        'storage_room_id',
        'storage_shelf_id',
        'storage_location_id',
        'quantity',
        'purchase_invoice_id'
    ];


    public function room()
    {
        return $this->belongsTo(StorageRoom::class, 'storage_room_id');
    }


    public function shelf()
    {
        return $this->belongsTo(StorageShelf::class, 'storage_shelf_id');
    }


    public function location()
    {
        return $this->belongsTo(StorageLocation::class, 'storage_location_id');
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
