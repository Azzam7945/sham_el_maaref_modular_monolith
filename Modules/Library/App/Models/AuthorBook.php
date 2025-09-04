<?php

namespace Modules\Library\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Library\Database\factories\AuthorBookFactory;

class AuthorBook extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'author_id',
        'book_id'
];
    
public function book()
{
    return $this->belongsTo(Book::class);
}


public function author()
{
    return $this->belongsTo(Author::class);
}



    // protected static function newFactory(): AuthorBookFactory
    // {
    //     //return AuthorBookFactory::new();
    // }
}
