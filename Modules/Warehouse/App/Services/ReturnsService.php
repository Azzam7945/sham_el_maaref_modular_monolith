<?php

namespace Modules\Warehouse\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Users\App\Models\User;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\ItemStorageAllocation;
use Modules\Warehouse\App\Models\ReturnRequest;
use Modules\Warehouse\App\Models\ReturnRequestItem;
use Modules\Warehouse\App\Models\StockTransaction;
use Modules\Warehouse\App\Models\VariationOption;

class ReturnsService
{

    public function createReturnRequest(User $user, array $items, ?string $reason = null): ReturnRequest
    {
        return DB::transaction(function () use ($user, $items, $reason) {
            $returnRequest = ReturnRequest::create([
                'returned_by' => $user->id,
                'reason' => $reason,
            ]);

            foreach ($items as $item) {
                $itemModel = Item::findOrFail($item['item_id']);

                $returnedQty = $item['returned_quantity'];

                $variationOptionId = $item['variation_option_id'] ?? null;

                if ($variationOptionId) {
                    $option = VariationOption::where('id', $variationOptionId)
                        ->whereHas('itemVariation', fn($q) => $q->where('item_id', $item['item_id']))
                        ->first();


                    if (!$option) {
                        throw ValidationException::withMessages([
                            'variation_option_id' => 'تنويعة غير صالحة للصنف.'
                        ]);
                    }

                    // $option->decrement('total_issued', $item['returned_quantity']);
                }

                // $itemModel->decrement('total_issued', $returnedQty);

                // تحقق من الموقع المخزني الذي سيتم الإرجاع إليه
                /* $storage = ItemStorageAllocation::where('item_id', $item['item_id'])
                    ->where('variation_option_id', $variationOptionId)
                    ->where('storage_room_id', $item['storage_room_id'] ?? null)
                    ->where('storage_shelf_id', $item['storage_shelf_id'] ?? null)
                    ->where('storage_location_id', $item['storage_location_id'] ?? null)
                    ->first();

                if (!$storage) {
                    throw ValidationException::withMessages([
                        'storage_location' => 'الموقع المحدد لا يحتوي على نفس الصنف أو التنويعة.'
                    ]);
                }

                $storage->increment('quantity', $returnedQty);
            */


                // تسجيل العنصر المرتجع
                ReturnRequestItem::create([
                    'return_request_id' => $returnRequest->id,
                    'item_id' => $item['item_id'],
                    'variation_option_id' => $item['variation_option_id'] ?? null,
                    'returned_quantity' => $item['returned_quantity'],
                ]);

                StockTransaction::create([
                    'item_id' => $item['item_id'],
                    'type' => 'return',
                    'quantity' => $item['returned_quantity'],
                    'source_id' => $returnRequest->id,
                ]);
            }

            return $returnRequest->load(['items.item', 'items.variationOption', 'storekeeper']);
        });
    }


    // public function distributeReturnedItem(int $returnRequestItemId, array $storageTargets, int $quantityToDistribute): void
    // {
    //     DB::transaction(function () use ($returnRequestItemId, $storageTargets, $quantityToDistribute) {
    //         $returnItem = ReturnRequestItem::with(['item', 'variationOption'])->findOrFail($returnRequestItemId);

    //         $itemId = $returnItem->item_id;
    //         $variationOptionId = $returnItem->variation_option_id;
    //         $availableQty = $returnItem->returned_quantity - $returnItem->distributed_quantity;

    //         if ($quantityToDistribute > $availableQty) {
    //             throw ValidationException::withMessages([
    //                 'quantity' => 'الكمية المطلوب توزيعها تتجاوز الكمية المرتجعة المتاحة.',
    //             ]);
    //         }

    //         $distributedTotal = 0;

    //         foreach ($storageTargets as $target) {
    //             $targetQty = $target['quantity'] ?? 0;
    //             if ($targetQty <= 0) continue;

    //         $storage = ItemStorageAllocation::where('item_id', $itemId)
    //             ->where(function ($q) use ($variationOptionId) {
    //                 if ($variationOptionId) {
    //                     $q->where('variation_option_id', $variationOptionId);
    //                 } else {
    //                     $q->whereNull('variation_option_id');
    //                 }
    //             })
    //             ->when(array_key_exists('storage_shelf_id', $target), function ($q) use ($target) {
    //                 if (is_null($target['storage_shelf_id'])) {
    //                     $q->whereNull('storage_shelf_id');
    //                 } else {
    //                     $q->where('storage_shelf_id', $target['storage_shelf_id']);
    //                 }
    //             })
    //             ->when(array_key_exists('storage_location_id', $target), function ($q) use ($target) {
    //                 if (is_null($target['storage_location_id'])) {
    //                     $q->whereNull('storage_location_id');
    //                 } else {
    //                     $q->where('storage_location_id', $target['storage_location_id']);
    //                 }
    //             })
    //             ->first();

    //             if (!$storage) {
    //                 throw ValidationException::withMessages([
    //                     'storage_location' => 'الموقع المحدد لا يتطابق مع خصائص الصنف أو التنويعة.',
    //                 ]);
    //             }

    //             $storage->increment('quantity', $targetQty);
    //             $distributedTotal += $targetQty;
    //         }

    //         if ($distributedTotal != $quantityToDistribute) {
    //             throw ValidationException::withMessages([
    //                 'distribution_mismatch' => 'مجموع الكميات الموزعة لا يطابق الكمية المحددة للتوزيع.',
    //             ]);
    //         }

    //         $returnItem->increment('distributed_quantity', $distributedTotal);
    //     });
    // }


    public function distributeReturnedItem(int $returnRequestItemId, array $storageTargets, int $quantityToDistribute): void
    {
        DB::transaction(function () use ($returnRequestItemId, $storageTargets, $quantityToDistribute) {
            $returnItem = ReturnRequestItem::with(['item', 'variationOption'])->findOrFail($returnRequestItemId);

            $itemId = $returnItem->item_id;
            $variationOptionId = $returnItem->variation_option_id;
            $availableQty = $returnItem->returned_quantity - $returnItem->distributed_quantity;

            if ($quantityToDistribute > $availableQty) {
                throw ValidationException::withMessages([
                    'quantity' => 'الكمية المطلوب توزيعها تتجاوز الكمية المرتجعة المتاحة.',
                ]);
            }

            $distributedTotal = 0;

            foreach ($storageTargets as $target) {
                $targetQty = $target['quantity'] ?? 0;
                if ($targetQty <= 0) continue;

                $storage = ItemStorageAllocation::where('item_id', $itemId)
                    ->where(function ($q) use ($variationOptionId) {
                        if ($variationOptionId) {
                            $q->where('variation_option_id', $variationOptionId);
                        } else {
                            $q->whereNull('variation_option_id');
                        }
                    })
                    ->when(array_key_exists('storage_shelf_id', $target), function ($q) use ($target) {
                        if (is_null($target['storage_shelf_id'])) {
                            $q->whereNull('storage_shelf_id');
                        } else {
                            $q->where('storage_shelf_id', $target['storage_shelf_id']);
                        }
                    })
                    ->when(array_key_exists('storage_location_id', $target), function ($q) use ($target) {
                        if (is_null($target['storage_location_id'])) {
                            $q->whereNull('storage_location_id');
                        } else {
                            $q->where('storage_location_id', $target['storage_location_id']);
                        }
                    })
                    ->where('storage_room_id', $target['storage_room_id'])
                    ->first();

                if (!$storage) {
                    // throw ValidationException::withMessages([
                    //     'storage_location' => 'الموقع المحدد لا يتطابق مع خصائص الصنف أو التنويعة.',
                    // ]);

                    $storage = ItemStorageAllocation::create([
                        'item_id' => $itemId,
                        'variation_option_id' => $variationOptionId,
                        'storage_room_id' => $target['storage_room_id'],
                        'storage_shelf_id' => $target['storage_shelf_id'] ?? null,
                        'storage_location_id' => $target['storage_location_id'] ?? null,
                        'quantity' => 0,
                    ]);
                }

                $storage->increment('quantity', $targetQty);
                $distributedTotal += $targetQty;

                $returnItem->item->increment('total_stored', $targetQty);

                if ($variationOptionId) {
                    $returnItem->variationOption->increment('total_stored', $targetQty);
                }
            }

            if ($distributedTotal > $quantityToDistribute) {
                throw ValidationException::withMessages([
                    'distribution_mismatch' => 'مجموع الكميات الموزعة لا يطابق الكمية المحددة للتوزيع.',
                ]);
            }

            $returnItem->increment('distributed_quantity', $distributedTotal);
        });
    }

    public function getAllReturns(): \Illuminate\Support\Collection
    {
        return ReturnRequest::with([
            'storekeeper',

        ])
            ->latest()
            ->get();
    }


    public function getReturnDetails($id)
    {
        return ReturnRequest::with(['storekeeper', 'items.item', 'items.variationOption'])->findOrFail($id);
    }
}
