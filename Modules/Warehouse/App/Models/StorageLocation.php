<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\StorageLocationFactory;

class StorageLocation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'storage_shelf_id',
        'code',
    ];

    public function shelf()
    {
        return $this->belongsTo(StorageShelf::class, 'storage_shelf_id');
    }

    public function itemAllocations()
    {
        return $this->hasMany(ItemStorageAllocation::class);
    }

}
