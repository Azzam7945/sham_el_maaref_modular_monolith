<?php

namespace Modules\Warehouse\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Database\factories\StorageShelfFactory;

class StorageShelf extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['storage_room_id','code'];

    public function room()
    {
        return $this->belongsTo(StorageRoom::class, 'storage_room_id');
    }


    public function locations()
    {
        return $this->hasMany(StorageLocation::class);
    }

    /**
     * التوزيعات المرتبطة بهذا الرف.
     */
    public function itemAllocations()
    {
        return $this->hasMany(ItemStorageAllocation::class);
    }
}
