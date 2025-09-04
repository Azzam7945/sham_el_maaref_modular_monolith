<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\App\Models\User;
use Modules\Warehouse\Database\factories\ReturnRequestFactory;

class ReturnRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'returned_by',
        'reason',
    ];

    // المستخدم الذي قام بعملية الإرجاع (أمين المستودع)
    public function storekeeper()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    // الأصناف المرتجعة في هذا الطلب
    public function items()
    {
        return $this->hasMany(ReturnRequestItem::class);
    }
}
