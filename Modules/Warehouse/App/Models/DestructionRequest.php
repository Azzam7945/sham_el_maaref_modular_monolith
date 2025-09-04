<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\App\Models\User;
use Modules\Warehouse\Database\factories\DestructionRequestFactory;

class DestructionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requested_by',
        //'approved_by',
        'status',
        //'approved_at',
        //'destroyed_at',
        'reason',
    ];

   // protected $dates = ['approved_at', 'destroyed_at'];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    // public function approver()
    // {
    //     return $this->belongsTo(\Modules\Users\App\Models\User::class, 'approved_by');
    // }

    public function items()
    {
        return $this->hasMany(DestructionRequestItem::class);
    }
}
