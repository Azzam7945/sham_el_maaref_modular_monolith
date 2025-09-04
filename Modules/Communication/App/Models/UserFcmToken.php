<?php

namespace Modules\Communication\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\Database\factories\UserFcmTokenFactory;
use Modules\Users\App\Models\User;

class UserFcmToken extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'fcm_token'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): UserFcmTokenFactory
    {
        //return UserFcmTokenFactory::new();
    }
}
