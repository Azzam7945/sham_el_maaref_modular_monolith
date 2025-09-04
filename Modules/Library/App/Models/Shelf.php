<?php

namespace Modules\Library\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Library\Database\factories\ShelfFactory;

class Shelf extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [

        'label',
        'cabinet_id'

    ];
    
    
    
    public function books()
{
    return $this->hasMany(Book::class);
}

public function cabinet()
{
    return $this->belongsTo(Cabinet::class);
}
    
    
    
    
    
    // protected static function newFactory(): ShelfFactory
    // {
    //     //return ShelfFactory::new();
    // }



}
