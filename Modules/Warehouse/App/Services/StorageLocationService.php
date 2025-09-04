<?php

namespace Modules\Warehouse\App\Services;

use Modules\Warehouse\App\Models\StorageLocation;
use Modules\Warehouse\App\Models\StorageShelf;

class StorageLocationService
{

    public function getAllByShelf(StorageShelf $shelf): \Illuminate\Support\Collection
    {
        return $shelf->locations;

    }

    public function create(StorageShelf $shelf): StorageLocation
    {
        $nextLocationNumber = $shelf->locations()->count() + 1;
        $generatedCode = 'LOC-' . str_pad($nextLocationNumber, 2, '0', STR_PAD_LEFT);

        return $shelf->locations()->create([
            'code' => $generatedCode,
        ]);
    }


    public function update(StorageLocation $location, array $data): StorageLocation
    {
        $location->update([
            'code' => $data['code'],
        ]);

        return $location;
    }


    public function delete(StorageLocation $location): void
    {
        $location->delete();
    }


    public function findById(int $id): StorageLocation
    {
        return StorageLocation::findOrFail($id);
    }


}