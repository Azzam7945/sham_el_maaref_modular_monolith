<?php

namespace Modules\Core\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Library\App\Models\Book;
use Modules\Library\Database\factories\CategoryFactory;
use Modules\Warehouse\App\Models\Item;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['title','type','icon'];



    public function books()
    {
        return $this->hasMany(Book::class);
    }


    public function items()
    {
        return $this->hasMany(Item::class);
    }

}
