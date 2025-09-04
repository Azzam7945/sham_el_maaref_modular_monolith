<?php

namespace Modules\Warehouse\App\Services;

use Modules\Warehouse\App\Models\StorageRoom;
use Modules\Warehouse\App\Models\StorageShelf;

class StorageShelfService
{

    public function getAllByRoom(StorageRoom $room): \Illuminate\Support\Collection
    {
        return $room->shelves; // علاقة One to Many مع الرفوف
    }

    public function create(StorageRoom $room): StorageShelf
    {
        $nextShelfNumber = $room->shelves()->count() + 1;
    $generatedCode = 'SH-' . str_pad($nextShelfNumber, 2, '0', STR_PAD_LEFT);
        return $room->shelves()->create([
            'code' => $generatedCode,
        ]);
    }

    public function update(StorageShelf $shelf, array $data): StorageShelf
    {
        $shelf->update([
            'code' => $data['code'],
        ]);

        return $shelf;
    }

    public function delete(StorageShelf $shelf): void
    {
        $shelf->delete();
    }

    public function findById(int $id): StorageShelf
    {
        return StorageShelf::findOrFail($id);
    }


}