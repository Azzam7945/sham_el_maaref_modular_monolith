<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Finance\App\Models\PurchaseInvoice;
use Modules\Warehouse\Database\factories\InvoiceItemFactory;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $table = 'invoice_items';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'purchase_invoice_id',
        'item_id',
        'quantity',
        'unit_price'
    ];

    public function invoice()
    {
        return $this->belongsTo(PurchaseInvoice::class, 'purchase_invoice_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function itemVariation()
{
    return $this->belongsTo(ItemVariation::class);
}

public function variationOption()
{
    return $this->belongsTo(VariationOption::class);
}

    protected static function newFactory(): InvoiceItemFactory
    {
        //return InvoiceItemFactory::new();
    }
}
