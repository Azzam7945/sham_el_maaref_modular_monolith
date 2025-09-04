<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Users\App\Models\User;
use Modules\Warehouse\Database\factories\IssueRequestFactory;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'issue_type',
        'requested_by',
        'approved_by',
        'status',
        'purpose',
        'issued_by',
        'recipient_type',
        'recipient_id',
        'issued_at'

    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function recipient(): MorphTo
    {
        return $this->morphTo();
    }

    public function items()
    {
        return $this->hasMany(IssueItem::class);
    }

    protected function casts(): array
{
    return [
        'issued_at' => 'datetime',
    ];
}

}
