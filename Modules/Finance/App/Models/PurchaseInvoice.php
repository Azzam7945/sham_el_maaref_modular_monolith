<?php

namespace Modules\Finance\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Core\App\Models\Status;
use Modules\Finance\Database\factories\PurchaseInvoiceFactory;
use Modules\Warehouse\App\Models\InvoiceItem;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\ItemStorageAllocation;
use Modules\Warehouse\App\Models\PurchaseRequest;

class PurchaseInvoice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'invoice_number',
        'status',
        'supplier_name',
        'purchase_date',
        'total_amount',
        'attachment',
        'rejection_reason',
        'purchase_request_id',



    ];

    public function items()
    {
        return $this->belongsToMany(Item::class, 'invoice_items')
                    ->withPivot('quantity', 'unit_price','item_variation_id','variation_option_id')
                    ->withTimestamps();
    }

// public function items()
// {
//     return $this->belongsToMany(Item::class, 'item_purchase_invoice')
//                 ->withPivot('quantity');
// }

public function purchaseRequest()
{
    return $this->belongsTo(PurchaseRequest::class);
}

public function allocations()
    {
        return $this->hasMany(ItemStorageAllocation::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class, 'purchase_invoice_id');
    }


    protected static function newFactory(): PurchaseInvoiceFactory
    {
        //return PurchaseInvoiceFactory::new();
    }
}
