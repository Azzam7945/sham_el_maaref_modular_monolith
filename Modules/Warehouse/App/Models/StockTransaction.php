<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\StockTransactionFactory;

class StockTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'item_id',
        'type',
        'quantity',
        'source_id',
        'transaction_date'

    ];


    public function item()
{
    return $this->belongsTo(Item::class);
}

    protected static function newFactory(): StockTransactionFactory
    {
        //return StockTransactionFactory::new();
    }
}
