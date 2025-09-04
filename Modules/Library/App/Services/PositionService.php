<?php
namespace Modules\Library\App\Services;

use Modules\Library\App\Models\Cabinet;
use Modules\Library\App\Models\Shelf;
use Illuminate\Support\Facades\DB;

class PositionService
{
    public function addCabinet(string $name): Cabinet
    {
        return Cabinet::create([
            'name' => $name,
        ]);
    }

    public function getAllCabinets()
    {
        return Cabinet::all();
    }

    public function updateCabinet(int $id, string $newName): bool
    {
        $cabinet = Cabinet::findOrFail($id);
        $cabinet->name = $newName;
        return $cabinet->save();
    }


    public function deleteCabinet(int $id): bool
    {
        $cabinet = Cabinet::findOrFail($id);
        return $cabinet->delete();
    }





    public function addShelfToCabinet(int $cabinetId, string $label): Shelf
    {
        return Shelf::create([
            'label' => $label,
            'cabinet_id' => $cabinetId,
        ])->fresh('cabinet');;
    }



    public function getShelvesInCabinet(int $cabinetId)
    {
        return Shelf::where('cabinet_id', $cabinetId)->get();
    }


    public function updateShelf(int $id, string $newLabel): bool
    {
        $shelf = Shelf::findOrFail($id);
        $shelf->label = $newLabel;
        return $shelf->save();
    }



    public function deleteShelf(int $id): bool
    {
        $shelf = Shelf::findOrFail($id);
        return $shelf->delete();
    }


}
