<?php

namespace Modules\Warehouse\App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Finance\App\Models\PurchaseInvoice;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\ItemStorageAllocation;
use Modules\Warehouse\App\Models\StorageLocation;
use Modules\Warehouse\App\Models\StorageRoom;
use Modules\Warehouse\App\Models\StorageShelf;
use Modules\Warehouse\App\Models\VariationOption;

class ItemDistributionService
{

    public function distributeItem(
        Item $item,
        int $quantity,
        int $storageRoomId,
        ?int $storageShelfId = null,
        ?int $storageLocationId = null,
        int $purchaseInvoiceId,
        ?int $variationOptionId = null

    ): ItemStorageAllocation {
        $purchaseInvoice = PurchaseInvoice::with('items')->findOrFail($purchaseInvoiceId);

        $invoiceItemQuery = $purchaseInvoice->items()
            ->where('items.id', $item->id);

        if ($variationOptionId) {
            $invoiceItemQuery->wherePivot('variation_option_id', $variationOptionId);
        }

        $invoiceItem = $invoiceItemQuery->first();

        if (! $invoiceItem) {
            throw new \Exception("This item (and its variation if specified) does not exist in the specified purchase invoice.");
        }

        $availableToAllocate = $this->getRemainingQtyForItemInInvoice($item, $purchaseInvoiceId, $variationOptionId);

        if ($availableToAllocate <= 0) {
            throw new \Exception("لا توجد كمية متبقية لتوزيع هذا العنصر ({$item->name}).");
        }


        if ($quantity > $availableToAllocate) {
            throw new \Exception("The quantity required to allocate the item ({$item->name}) is greater than the quantity remaining to allocate, as the remaining quantity is ({$availableToAllocate}).");
        }

        // تحقق من المواقع
        $storageRoom = StorageRoom::findOrFail($storageRoomId);

        if ($storageShelfId) {
            StorageShelf::findOrFail($storageShelfId);
        }

        if ($storageLocationId) {
            StorageLocation::findOrFail($storageLocationId);
        }


        $existingAllocation = ItemStorageAllocation::where('item_id', $item->id)
            ->where('storage_room_id', $storageRoomId)
            ->when($storageShelfId, fn($q) => $q->where('storage_shelf_id', $storageShelfId))
            ->when($storageLocationId, fn($q) => $q->where('storage_location_id', $storageLocationId))
            ->when($variationOptionId, fn($q) => $q->where('variation_option_id', $variationOptionId))
            ->where('quantity', '>', 0)
            ->first();

        if ($existingAllocation) {
            // إذا كان موجوداً، قم بزيادة الكمية بدلاً من إنشاء سجل جديد
            $existingAllocation->quantity += $quantity;
            $existingAllocation->purchase_invoice_id = $purchaseInvoiceId;
            $existingAllocation->save();

            return $existingAllocation;
        }

        return ItemStorageAllocation::create([
            'item_id' => $item->id,
            'purchase_invoice_id' => $purchaseInvoiceId,
            'variation_option_id' => $variationOptionId,
            'storage_room_id' =>  $storageRoom->id,
            'storage_shelf_id' => $storageShelfId ?? null,
            'storage_location_id' => $storageLocationId ?? null,
            'quantity' => $quantity,
        ]);
    }


    public function getRemainingQtyForItemInInvoice(Item $item, int $purchaseInvoiceId, ?int $variationOptionId = null): int
    {
        $invoiceItemQuery  = DB::table('invoice_items') // جدول pivot
            ->where('purchase_invoice_id', $purchaseInvoiceId)
            ->where('item_id', $item->id);

        if ($variationOptionId) {
            $invoiceItemQuery->where('variation_option_id', $variationOptionId);
        }

        $invoiceItem = $invoiceItemQuery->first();

        if (!$invoiceItem) {
            throw new \Exception("الصنف غير مرتبط بهذه الفاتورة.");
        }

        $allocatedQuery = ItemStorageAllocation::where('item_id', $item->id)
            ->where('purchase_invoice_id', $purchaseInvoiceId);

        if ($variationOptionId) {
            $allocatedQuery->where('variation_option_id', $variationOptionId);
        }

        $alreadyAllocated = $allocatedQuery->sum('quantity');

        return $invoiceItem->quantity - $alreadyAllocated;
    }


    public function distributeItemsInMultipleLocations(Item $item, Collection $allocations, int $invoiceId): Collection
    {
        $distributedAllocations = collect();

        foreach ($allocations as $allocation) {
            $distributedAllocations->push(
                $this->distributeItem(
                    $item,
                    $allocation['quantity'],
                    $allocation['storage_room_id'],
                    $allocation['storage_shelf_id'] ?? null,
                    $allocation['storage_location_id'] ?? null,
                    $invoiceId,
                    $allocation['variation_option_id'] ?? null

                )
            );
        }

        return $distributedAllocations;
    }


    public function updateItemDistribution(ItemStorageAllocation $allocation, array $data): ItemStorageAllocation
    {
        $allocation->update($data);
        return $allocation;
    }

    public function deleteItemDistribution(ItemStorageAllocation $allocation): void
    {
        if ($allocation->quantity > 0) {
            $allocation->delete();
        }
    }


    // public function getDistributionStatus(PurchaseInvoice $invoice): string
    // {
    //     $notDistributed = true;
    //     $partiallyDistributed = false;

    //     foreach ($invoice->items as $item) {
    //         $expectedQty = $item->pivot->quantity;

    //         $allocatedQty = ItemStorageAllocation::where('item_id', $item->id)
    //             ->where('purchase_invoice_id', $invoice->id)
    //             ->sum('quantity');

    //         if ($allocatedQty === 0) continue;

    //         $notDistributed = false;

    //         if ($allocatedQty < $expectedQty) {
    //             $partiallyDistributed = true;
    //         }
    //     }

    //     if ($notDistributed) return 'not_distributed';
    //     return $partiallyDistributed ? 'partially_distributed' : 'fully_distributed';
    // }

    public function getUnallocatedItems(PurchaseInvoice $invoice): Collection
    {
        $invoiceItems = DB::table('invoice_items')
            ->where('purchase_invoice_id', $invoice->id)
            ->get();

        return $invoiceItems->map(function ($invItem) {
            $item = Item::find($invItem->item_id);
            $variationOption = $invItem->variation_option_id
                ? VariationOption::with('itemVariation')->find($invItem->variation_option_id)
                : null;

            $allocatedQty = ItemStorageAllocation::where('item_id', $invItem->item_id)
                ->when($invItem->variation_option_id, function ($query) use ($invItem) {
                    $query->where('variation_option_id', $invItem->variation_option_id);
                })
                ->where('purchase_invoice_id', $invItem->purchase_invoice_id)
                ->sum('quantity');

            $remainingQty = $invItem->quantity - $allocatedQty;
            $percentageAllocated = $invItem->quantity > 0
                ? round(($allocatedQty / $invItem->quantity) * 100, 2)
                : 0;

            return [
                'item_id' => $item->id,
                'item_name' => $item->name,
                'variation_option_id' => $variationOption?->id,
                'variation_name' => $variationOption?->itemVariation?->name,
                'option_name' => $variationOption?->name,
                'expected_quantity' => $invItem->quantity,
                'allocated_quantity' => $allocatedQty,
                'remaining_quantity' => $remainingQty,
                'percentage_allocated' => $percentageAllocated . '%',
            ];
        }) //->filter(fn($item) => $item['remaining_quantity'] > 0)
            ->values();
    }
}





// public function getUnallocatedItems(PurchaseInvoice $invoice): Collection
//     {
//         $invoice->load('items');
//         return $invoice->items->map(function ($item) use ($invoice) {
//             $expectedQty = $item->pivot->quantity;

//             $allocatedQty = ItemStorageAllocation::where('item_id', $item->id)
//                 ->where('purchase_invoice_id', $invoice->id)
//                 ->sum('quantity');

//                 $remainingQty = $expectedQty - $allocatedQty;
//                 $percentageAllocated = $expectedQty > 0
//                     ? round(($allocatedQty / $expectedQty) * 100, 2)
//                     : 0;

//                 return [
//                     'item_id' => $item->id,
//                     'item_name' => $item->name,
//                     'expected_quantity' => $expectedQty,
//                     'allocated_quantity' => $allocatedQty,
//                     'remaining_quantity' => $remainingQty,
//                     'percentage_allocated' => $percentageAllocated . '%',
//                 ];
//             })->filter(fn($item) => $item['remaining_quantity'] > 0)->values();

//         }
