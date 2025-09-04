<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\IssueRequestItemFactory;

class IssueItem  extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'issue_id', 'item_id', 'variation_option_id', 'requested_quantity', 'issued_quantity',
    ];

    public function issue()
    {
        return $this->belongsTo(Issue::class);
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
