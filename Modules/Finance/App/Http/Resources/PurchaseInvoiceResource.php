<?php

namespace Modules\Finance\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Warehouse\App\Models\ItemStorageAllocation;

class PurchaseInvoiceResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'status' => $this->status,
            'supplier_name' => $this->supplier_name,
            'purchase_date' => $this->purchase_date,
            'total_amount' => $this->total_amount,
            'distribution_status' => $this->calculateDistributionStatus(),



        ];
    }

    public function calculateDistributionStatus(): string
    {
        $fullyDistributed = true;
        $anyAllocated = false;




        foreach ($this->invoiceItems as $invoiceItem) {
            $expectedQty = $invoiceItem->quantity;

        $allocatedQty = ItemStorageAllocation::where('item_id', $invoiceItem->item_id)
        ->where('purchase_invoice_id', $this->id)
        ->when($invoiceItem->variation_option_id, function ($q) use ($invoiceItem) {
            $q->where('variation_option_id', $invoiceItem->variation_option_id);
        }, function ($q) {
            $q->whereNull('variation_option_id');
        })
        ->sum('quantity');

        if ($allocatedQty === 0) {
            $fullyDistributed = false;
            continue;
        }

        $anyAllocated = true;

        if ($allocatedQty < $expectedQty) {
            $fullyDistributed = false;
        }
    }

    if (!$anyAllocated) {
        return 'not_distributed';
    }

    return $fullyDistributed ? 'fully_distributed' : 'partially_distributed';
    }



    public function calculateDistributionPercentage(): string
    {
        $totalExpected = 0;
        $totalAllocated = 0;

        foreach ($this->items as $item) {
            $expectedQty = $item->pivot->quantity;

            $allocatedQty = ItemStorageAllocation::where('item_id', $item->id)
                ->where('purchase_invoice_id', $this->id)
                ->sum('quantity');

            $totalExpected += $expectedQty;
            $totalAllocated += $allocatedQty;
        }

        if ($totalExpected === 0) {
            return '0.00%';
        }

        $percentage = ($totalAllocated / $totalExpected) * 100;

        return number_format($percentage, 2) . '%';
    }


}


// return [
//     'id' => $this->id,
//     'invoice_number' => $this->invoice_number,
//     'status' => $this->status->title,
//     'supplier_name' => $this->supplier_name,
//     'purchase_date' => $this->purchase_date,
//     'total_amount' => $this->total_amount,
//     'items_count' => $this->items->count(),
// ];