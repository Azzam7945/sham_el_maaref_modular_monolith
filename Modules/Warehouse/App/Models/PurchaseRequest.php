<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Core\App\Models\Status;
use Modules\Users\App\Models\User;
use Modules\Warehouse\Database\factories\PurchaseRequestFactory;

class PurchaseRequest extends Model
{
    use HasFactory;


    protected $fillable = [
        'requested_by',
        'status_id',
        'reason',
        'source'
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }
}
