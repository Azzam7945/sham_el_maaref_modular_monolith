<?php

namespace Modules\Library\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Core\App\Models\Category;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'number_of_books',
        'num_of_available_books',
        'book_wallpaper',
        'rate',
        'category_id',
        'publication_date',
        'shelf_id'


    ];


    public function bookReserves()
    {
        return $this->hasMany(BookReserve::class);
    }


    public function shelf()
    {
        return $this->belongsTo(Shelf::class);
    }


    public function authors()
    {
        return $this->belongsToMany(Author::class, 'author_books');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}