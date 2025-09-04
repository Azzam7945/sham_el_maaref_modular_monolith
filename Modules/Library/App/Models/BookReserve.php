<?php

namespace Modules\Library\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Core\App\Models\Status;
use Modules\Library\Database\factories\BookReserveFactory;

use Modules\Users\App\Models\User;

class BookReserve extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
     
        'book_id',
        'user_id',
        'status_id',
        'return_date',
        'confirm_date',
        'actual_return_date'
    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
    
    
}
