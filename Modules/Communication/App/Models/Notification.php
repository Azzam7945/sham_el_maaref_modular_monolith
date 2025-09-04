<?php

namespace Modules\Communication\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\Database\factories\NotificationFactory;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'is_general',

    ];

    public function userNotifications()
    {
        return $this->hasMany(UserNotification::class);
    }
}
