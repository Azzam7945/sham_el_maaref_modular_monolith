<?php

namespace Modules\Communication\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\Database\factories\AdFactory;

class Ad extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'description',
        'expire_date',
        'attachment',


    ];

    protected static function newFactory(): AdFactory
    {
        //return AdsFactory::new();
    }
}
