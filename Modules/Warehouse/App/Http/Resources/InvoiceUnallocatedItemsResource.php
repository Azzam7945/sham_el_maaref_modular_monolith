<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Finance\App\Http\Resources\PurchaseInvoiceResource;
use Modules\Warehouse\App\Models\ItemStorageAllocation;

class InvoiceUnallocatedItemsResource extends JsonResource
{
    public function toArray($request): array
    {

        $invoice = $this['invoice'];
        $unallocatedItems = $this['unallocated_items'];

        return [
            'id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'supplier_name' => $invoice->supplier_name,
            'purchase_date' => $invoice->purchase_date,
            'total_amount' => $invoice->total_amount,
            'distribution_status' => (new PurchaseInvoiceResource($invoice))->calculateDistributionStatus(),
            'distribution_percentage' => (new PurchaseInvoiceResource($invoice))->calculateDistributionPercentage(),
            'unallocated_items' => UnallocatedItemResource::collection($unallocatedItems),
        ];
    }
}
