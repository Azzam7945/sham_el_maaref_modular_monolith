<?php

namespace Modules\Examinations\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Examinations\Database\factories\MarkTypeFactory;

class MarkType extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'weight',
        'is_exam',
        // 'point_value', // إذا رجعت تستخدمها بالمستقبل
    ];

    /**
     * Cast attributes to native types.
     */
    protected $casts = [
        'weight' => 'decimal:2',
        'is_exam' => 'boolean',
    ];


    
    protected static function newFactory(): MarkTypeFactory
    {
        //return MarkTypeFactory::new();
    }
}
