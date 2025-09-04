<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Core\App\Models\Category;
use Modules\Finance\App\Models\PurchaseInvoice;
use Modules\Warehouse\Database\factories\ItemFactory;

class Item extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'category_id',
        'name',
        'total_stored',
        'total_issued'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function purchaseInvoices()
    {
        return $this->belongsToMany(PurchaseInvoice::class, 'invoice_items')
            ->withPivot('quantity', 'unit_price','item_variation_id','variation_option_id')
            ->withTimestamps();
    }

    public function allocations()
    {
        return $this->hasMany(ItemStorageAllocation::class);
    }

    public function variations()
    {
        return $this->hasMany(ItemVariation::class);
    }

    public function purchaseRequestItems()
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }


    protected static function newFactory(): ItemFactory
    {
        //return ItemFactory::new();
    }
}
