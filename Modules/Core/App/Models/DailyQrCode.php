<?php

namespace Modules\Core\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyQrCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'code',
        'valid_until',
        'status_id',
    ];

    protected $casts = [
        'date' => 'date',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
    ];


    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
