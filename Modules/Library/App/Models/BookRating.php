<?php

namespace Modules\Library\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Library\Database\factories\BookRatingFactory;
use Modules\Users\App\Models\User;
use Modules\Library\App\Models\Book;

class BookRating extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'book_id',
        'Comment',
        'rate'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function book()
    {
        return $this->belongsTo(Book::class);
    }



    // protected static function newFactory(): BookRatingFactory
    // {
    //     //return BookRatingFactory::new();
    // }
}
