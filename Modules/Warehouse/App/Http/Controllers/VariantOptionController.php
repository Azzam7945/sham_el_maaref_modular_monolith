<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Resources\ItemVariationResource;
use Modules\Warehouse\App\Http\Resources\VariationOptionResource;
use Modules\Warehouse\App\Services\VariantOptionService;

class VariantOptionController extends Controller
{
    protected VariantOptionService $variantService;

    public function __construct(VariantOptionService $variantService)
    {
        $this->variantService = $variantService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'name' => 'required|string|max:255',
            'options' => 'nullable|array',
            'options.*' => 'string|max:255',
        ]);

        $variation = $this->variantService->create($validated['item_id'], $validated['name'], $validated['options'] ?? []);

        return $this->successResponse( 'Variation created successfully',new ItemVariationResource($variation));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'options' => 'nullable|array',
            'options.*.id' => 'required|integer|exists:variation_options,id',
            'options.*.value' => 'required|string|max:255',
        ]);

        $variation = $this->variantService->update($id, $validated['name'], $validated['options'] ?? []);

        return $this->successResponse([
            'message' => 'Variation updated successfully',new ItemVariationResource($variation)
        ]);
    }


    public function destroy(int $id)
{

    try{
    $deleted = $this->variantService->delete($id);

    if ($deleted) {
        return $this->successResponse(
            'Variation deleted successfully');
    }

    return $this->errorResponse('Failed to delete variation');
}catch (\Exception $e) {
    return $this->errorResponse(
        $e->getMessage()
    );
}
}


public function storeOption(Request $request, int $variationId)
{
    $validated = $request->validate([
        'value' => 'required|array',  // تأكد أن 'values' هي مصفوفة
        'value.*' => 'required|string|max:255',

    ]);

    $options = $this->variantService->addOptions($variationId, $validated['value']);

    return $this->successResponse(
       'Option added successfully',VariationOptionResource::collection($options)
    );
}

public function updateOption(Request $request, int $optionId)
{
    $validated = $request->validate([
        'value' => 'required|string|max:255',
    ]);

    $option = $this->variantService->updateOption($optionId, $validated['value']);

    return $this->successResponse(
        'Option updated successfully', new VariationOptionResource($option)
    );
}

public function deleteOption(int $optionId)
{try{
    $this->variantService->deleteOption($optionId);

    return $this->successResponse(
        'Option deleted successfully',
    );
}catch (\Exception $e) {
    return $this->errorResponse(
        $e->getMessage()
    );
}

}


public function showVariations($itemId)
{
    $variations = $this->variantService->getItemVariations($itemId);

    return $this->successResponse(
      'Variation returned successfully',
   ItemVariationResource::collection($variations)
    );
}

public function getVariationOptions($variationId)
{
    $options =  $this->variantService->getVariationOptions($variationId);
    return $this->successResponse(
        'options returned successfully',
        VariationOptionResource::collection($options)
      );}


}


