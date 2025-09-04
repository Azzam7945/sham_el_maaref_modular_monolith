<?php

namespace Modules\Warehouse\App\Services;

use Modules\Warehouse\App\Models\StorageRoom;

class StorageRoomService
{

    public function getAll(): \Illuminate\Support\Collection
    {
        return StorageRoom::all();
    }

    public function create(array $data): StorageRoom
    {
        return StorageRoom::create([
            'name' => $data['name'],
        ]);
    }

    public function update(StorageRoom $room, array $data): StorageRoom
    {
        $room->update([
            'name' => $data['name'],
        ]);

        return $room->load('shelves');
    }

    public function delete(StorageRoom $room): void
    {
        $room->delete();
    }

    public function findById(int $id): StorageRoom
    {
        return StorageRoom::with([
            'itemAllocations.item',
            'itemAllocations.shelf',
            'itemAllocations.location',
            'itemAllocations.variationOption.itemVariation'
        ])->findOrFail($id);
    }
}