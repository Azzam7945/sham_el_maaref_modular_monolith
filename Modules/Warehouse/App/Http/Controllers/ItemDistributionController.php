<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Finance\App\Http\Resources\PurchaseInvoiceResource;
use Modules\Finance\App\Models\PurchaseInvoice;
use Modules\Warehouse\App\Http\Requests\DistributeItemRequest;
use Modules\Warehouse\App\Http\Resources\InvoiceUnallocatedItemsResource;
use Modules\Warehouse\App\Http\Resources\ItemStorageAllocationResource;
use Modules\Warehouse\App\Http\Resources\UnallocatedItemResource;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Services\ItemDistributionService;

class ItemDistributionController extends Controller
{

    protected ItemDistributionService $itemStorageService;

    public function __construct(ItemDistributionService $itemStorageService)
    {
        $this->itemStorageService = $itemStorageService;
    }

    public function distributeItem(DistributeItemRequest $request, Item $item)
{
    $validated = $request->validated();

    $allocations = collect($validated['allocations']);

    try{

    $distributed = $this->itemStorageService->distributeItemsInMultipleLocations(
        $item,
        $allocations,
        $validated['invoice_id']
    );

    return $this->successResponse('The items were distributed successfully',ItemStorageAllocationResource::collection($distributed)) ;
}catch (\Exception $e) {
    return $this->errorResponse(
        $e->getMessage()
    );
}
}

public function getUnallocatedItems(Request $request)
{
    $request->validate([
        'purchase_invoice_id' => 'required|exists:purchase_invoices,id',

    ]);
    $invoice = PurchaseInvoice::findOrFail($request->purchase_invoice_id);

    $unallocatedItems = $this->itemStorageService->getUnallocatedItems($invoice);

    return $this->successResponse('Undistributed items returned',[
        'invoice_number' => $invoice->invoice_number,
        'supplier_name' => $invoice->supplier_name,
        'purchase_date' => $invoice->purchase_date,
        'total_amount' => $invoice->total_amount,
        'distribution_status' => (new PurchaseInvoiceResource($invoice))->calculateDistributionStatus(),
        'distribution_percentage' => (new PurchaseInvoiceResource($invoice))->calculateDistributionPercentage(),
        'unallocated_items' => UnallocatedItemResource::collection($unallocatedItems),
    ]);


}

}
