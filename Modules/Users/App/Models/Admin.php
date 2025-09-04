<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\AdminFactory;

class Admin extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'department',
        'salary'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected static function newFactory(): AdminFactory
    {
        //return AdminFactory::new();
    }
}