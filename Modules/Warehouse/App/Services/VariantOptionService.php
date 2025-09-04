<?php

namespace Modules\Warehouse\App\Services;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\ItemVariation;
use Modules\Warehouse\App\Models\VariationOption;

class VariantOptionService
{
    public function create(int $itemId, string $name, array $options = []): ItemVariation
{
    $item = Item::findOrFail($itemId);

    return DB::transaction(function () use ($item, $name, $options) {
        $variation = $item->variations()->create([
            'name' => $name,
        ]);

        foreach ($options as $value) {
            $variation->options()->create([
                'value' => $value,
                'total_stored' => 0,
                'total_issued' => 0,
            ]);
        }

        return $variation->load('options');
    });
}


public function update(int $variationId, string $name, array $options = []): ItemVariation
{
    $variation = ItemVariation::with('options')->findOrFail($variationId);

    return DB::transaction(function () use ($variation, $name, $options) {
        $variation->update(['name' => $name]);

        foreach ($options as $option) {
            if (isset($option['id'])) {
                $existingOption = $variation->options()->find($option['id']);
                if ($existingOption) {
                    $existingOption->update(['value' => $option['value']]);
                }
            }
        }

        return $variation->load('options');
    });
}


public function delete(int $variationId): bool
{
    try {

    $variation = ItemVariation::findOrFail($variationId);
    return $variation->delete();
} catch (ModelNotFoundException $e) {

    throw new \Exception('This item was not found.');
} catch (QueryException $e) {
    if ($e->getCode() === '23000') {
        throw new \Exception('This item cannot be deleted because it is linked to other records.');
    }

    throw new \Exception('An error occurred while attempting to delete.');
}
}

public function addOptions(int $variationId, array $values): array
{
    $variation = ItemVariation::findOrFail($variationId);
    $createdOptions = [];

    foreach ($values as $value) {
        $createdOptions[] = $variation->options()->create([
            'value' => $value,
            'total_stored' => 0,
            'total_issued' => 0,
        ]);
    }

    return $createdOptions;
}


public function updateOption(int $optionId, string $value): VariationOption
{
    $option = VariationOption::findOrFail($optionId);
    $option->update(['value' => $value]);

    return $option;
}


public function deleteOption(int $optionId)
{
    try{
    $option = VariationOption::findOrFail($optionId);
    return $option->delete();
}catch (ModelNotFoundException $e) {
    throw new \Exception('This option was not found.');
} catch (QueryException $e) {
    if ($e->getCode() === '23000') {
        throw new \Exception('This option cannot be deleted because it is linked to other records.');
    }
    throw new \Exception('An error occurred while attempting to delete.');
}
}


public function getItemVariations($itemId)
{
    return ItemVariation::where('item_id', $itemId)->with('options')->get();
}

public function getVariationOptions($variationId)
{
    $variation = ItemVariation::with('options')->findOrFail($variationId);
    return $variation->options;
}


}