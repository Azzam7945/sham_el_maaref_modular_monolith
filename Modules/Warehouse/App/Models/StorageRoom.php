<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\StorageRoomFactory;

class StorageRoom extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name'];

    public function shelves()
    {
        return $this->hasMany(StorageShelf::class);
    }

    public function itemAllocations()
    {
        return $this->hasMany(ItemStorageAllocation::class);
    }
}
