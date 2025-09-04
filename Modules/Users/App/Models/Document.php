<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\DocumentFactory;

class Document extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'registration_id',
        'student_id',
        'document_type',
        'file_path',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    protected static function newFactory(): DocumentFactory
    {
        //return DocumentFactory::new();
    }
}
