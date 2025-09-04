<?php

namespace Modules\Warehouse\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Users\App\Models\User;
use Modules\Warehouse\App\Models\Issue;
use Modules\Warehouse\App\Models\IssueItem;
use Modules\Warehouse\App\Models\IssueRequest;
use Modules\Warehouse\App\Models\IssueRequestItem;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\ItemStorageAllocation;
use Modules\Warehouse\App\Models\ManualIssue;
use Modules\Warehouse\App\Models\StockTransaction;
use Modules\Warehouse\App\Models\VariationOption;

class IssueRequestService
{
    public function createIssueRequest(User $user, array $items, ?string $purpose = null): Issue
    {
        return DB::transaction(function () use ($user, $items, $purpose) {

            foreach ($items as $item) {
                $itemModel = Item::findOrFail($item['item_id']);

                if (isset($item['variation_option_id'])) {
                    $option = VariationOption::where('id', $item['variation_option_id'])
                        ->whereHas('itemVariation', function ($query) use ($item) {
                            $query->where('item_id', $item['item_id']);
                        })->first();

                    if (!$option) {
                        throw ValidationException::withMessages([
                            'variation_option_id' => 'تنويعة غير صالحة للصنف.'
                        ]);
                    }

                    if ($option->total_stored - $option->total_issued < $item['requested_quantity']) {
                        throw ValidationException::withMessages([
                            'quantity' => 'الكمية المطلوبة غير متوفرة للتنويعة.'
                        ]);
                    }
                } else {
                    if ($itemModel->total_stored - $itemModel->total_issued < $item['requested_quantity']) {
                        throw ValidationException::withMessages([
                            'quantity' => 'الكمية المطلوبة غير متوفرة للصنف.'
                        ]);
                    }
                }
            }

            $emloyee = $user->employee;

            if (!$emloyee  && !$user->hasRole('admin')) {
                throw ValidationException::withMessages([
                    'user' => 'المستخدم الحالي لا يملك صلاحية كـموظف لإرسال طلب صرف.'
                ]);
            }
            $issue = Issue::create([
                'issue_type'   => 'request',
                'recipient_type' => \Modules\Users\App\Models\User::class,
                'recipient_id'   => $user->id,
                'purpose' => $purpose,
                'status' => 'pending'
            ]);

            foreach ($items as $item) {
                IssueItem::create([
                    'issue_id' => $issue->id,
                    'item_id' => $item['item_id'],
                    'variation_option_id' => $item['variation_option_id'] ?? null,
                    'requested_quantity' => $item['requested_quantity'],
                ]);
            }

            return $issue->loadMorph('recipient', [
                \Modules\Users\App\Models\User::class => ['employee'],
            ]);
        });
    }

    public function reviewIssueRequest(Issue $request, string $action, User $reviewer): Issue
    {
        if ($request->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'لا يمكن مراجعة طلب ليس قيد الانتظار.'
            ]);
        }

        if (!in_array($action, ['approved', 'rejected'])) {
            throw ValidationException::withMessages([
                'action' => 'الإجراء غير صالح. يجب أن يكون approved أو rejected.'
            ]);
        }

        $request->update([
            'status' => $action,
            'approved_by' => $reviewer->id,
        ]);

        return $request;
    }


    public function issueApprovedRequest(Issue $request, User $issuer, array $storageLocations): Issue
    {
        if (!in_array($request->status, ['pending', 'not_issued', 'partially_issued'])) {
            throw ValidationException::withMessages([
                'status' => 'لا يمكن صرف طلب غير معلق.'
            ]);
        }

        DB::transaction(function () use ($request, $issuer, $storageLocations) {
            foreach ($request->items()->with(['item', 'variationOption'])->get() as $itemRow) {
                $item = $itemRow->item;
                $variationOption = $itemRow->variationOption;
                $requestedQty = $itemRow->requested_quantity;

                $locations = $storageLocations[$itemRow->id] ?? null;

                if (!$locations || !is_array($locations)) {
                    throw ValidationException::withMessages([
                        'storage_location' => "لم يتم تحديد مواقع التخزين للصنف {$item->name}."
                    ]);
                }

                $totalIssuedForThisItem = 0;

                foreach ($locations as $locationData) {
                    $roomId = $locationData['room_id'];
                    $shelfId = $locationData['shelf_id'];
                    $locationId = $locationData['location_id'];
                    $qtyToIssue = $locationData['quantity'];

                    // اجلب كل التوزيعات التي تملك كمية > 0 لهذا العنصر في نفس الموقع
                    $allocationQuery = ItemStorageAllocation::query()
                    ->where('item_id', $item->id)
                    ->where('storage_room_id', $roomId)
                    ->where('quantity', '>', 0);

                if (is_null($shelfId)) {
                    $allocationQuery->whereNull('storage_shelf_id');
                } else {
                    $allocationQuery->where('storage_shelf_id', $shelfId);
                }

                if (is_null($locationId)) {
                    $allocationQuery->whereNull('storage_location_id');
                } else {
                    $allocationQuery->where('storage_location_id', $locationId);
                }

                    if ($variationOption) {
                        $allocationQuery->where('variation_option_id', $variationOption->id);
                    }

                    $allocations = $allocationQuery->orderBy('id')->get();

                    if ($allocations->sum('quantity') < $qtyToIssue) {
                        throw ValidationException::withMessages([
                            'quantity' => "الكمية غير متوفرة في الموقع المحدد للصنف {$item->name}."
                        ]);
                    }

                    $remainingQty = $qtyToIssue;

                    foreach ($allocations as $alloc) {
                        $deduct = min($alloc->quantity, $remainingQty);

                        $alloc->decrement('quantity', $deduct);
                        $remainingQty -= $deduct;
                        $totalIssuedForThisItem += $deduct;


                        if ($remainingQty <= 0) {
                            break;
                        }
                    }
                }

                StockTransaction::create([
                    'item_id' => $item->id,
                    'type' => 'issue',
                    'quantity' => $totalIssuedForThisItem,
                    'source_id' => $request->id
                ]);



                // $itemRow->update(['issued_quantity' => $totalIssuedForThisItem]);
                $itemRow->increment('issued_quantity', $totalIssuedForThisItem);
                $item->increment('total_issued', $totalIssuedForThisItem);
                if ($variationOption) {
                    $variationOption->increment('total_issued', $totalIssuedForThisItem);
                }
            }

            $refreshedItems = $request->items()->get();

            $isFullyIssued = $refreshedItems->every(function ($itemRow) {
                return $itemRow->issued_quantity >= $itemRow->requested_quantity;
            });

            $request->update([
                'status' => $isFullyIssued ? 'issued' : 'partially_issued',
                'issued_by' => $issuer->id,
                'issued_at' => now(),
            ]);
        });

        return $request->fresh(['items.item', 'items.variationOption']);
    }




    public function issueItemsManually(User $issuer, array $recipient, array $itemsData): Issue
    {
        return DB::transaction(function () use ($issuer, $recipient, $itemsData) {
            $recipientTypeMap = [
                'student' => \Modules\Users\App\Models\Student::class,
                'admin' => \Modules\Users\App\Models\User::class,
            ];

            $resolvedRecipientType = $recipientTypeMap[$recipient['type']] ?? null;

            if (!$resolvedRecipientType) {
                throw ValidationException::withMessages([
                    'recipient.type' => 'نوع المستلم غير صالح.'
                ]);
            }

            $issue = Issue::create([
                'issue_type'      => 'manual',
                'status'          => 'not_issued',
                'issued_by' => $issuer->id,
                'recipient_type' => $resolvedRecipientType,
                'recipient_id' => $recipient['id'],
                'issued_at' => now(),
            ]);

            foreach ($itemsData as $data) {
                $item = Item::findOrFail($data['item_id']);
                $variationOptionId  = $data['variation_option_id'] ?? null;
                $qty = $data['quantity'];

                if ($variationOptionId) {
                    $option = VariationOption::where('id', $variationOptionId)
                        ->whereHas('itemVariation', function ($query) use ($item) {
                            $query->where('item_id', $item->id);
                        })->first();

                    if (!$option) {
                        throw ValidationException::withMessages([
                            'variation_option_id' => "تنويعة غير صالحة للصنف {$item->name}."
                        ]);
                    }

                    if ($option->total_stored - $option->total_issued < $qty) {
                        throw ValidationException::withMessages([
                            'quantity' => "الكمية المطلوبة غير متوفرة للتنويعة ({$option->value}) من الصنف {$item->name}."
                        ]);
                    }
                } else {
                    if ($item->total_stored - $item->total_issued < $qty) {
                        throw ValidationException::withMessages([
                            'quantity' => "الكمية المطلوبة غير متوفرة للصنف {$item->name}."
                        ]);
                    }
                }

                $issue->items()->create([
                    'item_id' => $item->id,
                    'variation_option_id' => $variationOptionId,
                    'requested_quantity' => $qty,
                    'issued_quantity' => 0,
                ]);

                // StockTransaction::create([
                //     'item_id' => $item->id,
                //     'type' => 'issue',
                //     'quantity' => $qty,
                //     'source_id' => $issue->id,

                // ]);
            }

            return $issue->load('items.item', 'items.variationOption');
        });
    }

    //     public function issueItem(IssueItem $issueItem, int $quantity, array $locationData): void
    // {
    // تحقق أن الكمية المتبقية تكفي
    // خصم الكمية من الموقع المحدد
    // تحديث distributed_quantity
    // إنشاء سجل StockTransaction
    // }

    public function issueItem(IssueItem $issueItem, int $totalQuantity, array $locations): Issue
    {

        DB::transaction(function () use ($issueItem, $totalQuantity, $locations, &$issue) {
            $remainingQty = $issueItem->requested_quantity - $issueItem->issued_quantity;

            if ($totalQuantity > $remainingQty) {
                throw ValidationException::withMessages([
                    'quantity' => 'الكمية المطلوبة تتجاوز الكمية المتبقية للصرف.'
                ]);
            }

            $distributedTotal = 0;


            foreach ($locations as $location) {
                $qtyToIssue = $location['quantity'] ?? 0;

    if ($qtyToIssue <= 0) continue;


    $allocationQuery = ItemStorageAllocation::query()
    ->where('item_id', $issueItem->item_id)
    ->where('storage_room_id', $location['room_id']);

if (is_null($location['shelf_id'])) {
    $allocationQuery->whereNull('storage_shelf_id');
} else {
    $allocationQuery->where('storage_shelf_id', $location['shelf_id']);
}

if (is_null($location['location_id'])) {
    $allocationQuery->whereNull('storage_location_id');
} else {
    $allocationQuery->where('storage_location_id', $location['location_id']);
}

                if ($issueItem->variation_option_id) {
                    $allocationQuery->where('variation_option_id', $issueItem->variation_option_id);
                }

                $allocations = $allocationQuery->where('quantity', '>', 0)->orderBy('id')->get();

                //'quantity' => 'الكمية غير متوفرة في الموقع المحدد: الغرفة ' . $location['room_id']

                $availableQty = $allocations->sum('quantity');


                if (!$allocationQuery || $availableQty < $qtyToIssue) {
                    throw ValidationException::withMessages([
                        'quantity' => 'الكمية غير متوفرة في الموقع المحدد.'
                    ]);
                }

                // خصم الكمية من الموقع
                $remainingQty = $qtyToIssue;

                foreach ($allocations as $allocation) {
                    $deduct = min($allocation->quantity, $remainingQty);
                    $allocation->decrement('quantity', $deduct);
                    $distributedTotal += $deduct;
                    $remainingQty -= $deduct;

                    if ($remainingQty <= 0) {
                        break;
                    }
                }
            }

            if ($distributedTotal != $totalQuantity) {
                throw ValidationException::withMessages([
                    'distribution_mismatch' => 'مجموع الكميات الموزعة لا يطابق الكمية المحددة للتوزيع.'
                ]);
            }
            // تحديث الكمية المصروفة
            $issueItem->increment('issued_quantity', $distributedTotal);

            // تحديث إجمالي الكميات المصروفة
            $issueItem->item->increment('total_issued', $distributedTotal);

            if ($issueItem->variation_option_id) {
                VariationOption::findOrFail($issueItem->variation_option_id)->increment('total_issued', $distributedTotal);
            }

            // تسجيل الحركة في المخزون
            StockTransaction::create([
                'item_id' => $issueItem->item_id,
                //  'variation_option_id' => $issueItem->variation_option_id,
                'type' => 'issue',
                'quantity' => $totalQuantity,
                'source_id' => $issueItem->issue_id,
            ]);

            $issue = $issueItem->issue()->firstOrFail();
            $issue->load(['items.item', 'items.variationOption']);


            $allIssued = $issue->items->every(
                fn($item) =>
                $item->requested_quantity == $item->issued_quantity
            );

            $someIssued = $issue->items->some(
                fn($item) =>
                $item->issued_quantity > 0
            );

            $newStatus = 'not_issued';

            if ($allIssued) {
                $newStatus = 'issued';
            } elseif ($someIssued) {
                $newStatus = 'partially_issued';
            }

            $issue->update(['status' => $newStatus]);
        });

        return $issueItem->issue()->with(['items.item', 'items.variationOption'])->firstOrFail();
    }



    public function getIssuesReceivedBy(string $type, int $id)
    {
        $classMap = [
            'student' => \Modules\Users\App\Models\Student::class,
            'admin' => \Modules\Users\App\Models\User::class,
        ];

        $recipientClass = $classMap[$type] ?? null;

        if (!$recipientClass) {
            return response()->json(['message' => 'نوع غير معروف'], 400);
        }

        return Issue::with(['items.item', 'issuer'])
            ->where('recipient_type', $recipientClass)
            ->where('recipient_id', $id)
            ->latest()
            ->get();
    }

    public function getAllIssuedOperations(?string $status = null): \Illuminate\Support\Collection
    {
        $query = Issue::with([
            'items.item',
            'items.variationOption',
            'recipient'
        ])->orderByDesc('issued_at');

        if ($status) {
            $query->where('status', $status);
        } else {
            $query->whereIn('status', ['not_issued', 'partially_issued', 'issued']);
        }

        return $query->get();
    }


    // public function getAllIssuedTransactions()
    // {
    //     return StockTransaction::with([
    //             'item',
    //             'item.variations',
    //             'source' => function ($query) {
    //                 $query->with([
    //                     'issuer', // لـ ManualIssue
    //                     'items.item', 'items.variationOption', // لـ IssueRequest
    //                 ]);
    //             }
    //         ])
    //         ->where('type', 'issue')
    //         ->latest()
    //         ->get();
    // }

    public function getIssueRequests(?string $status = null)
    {
        $query = Issue::with([
            'recipient',
            'approver',
            // 'items.item:id,name',
            // 'items.variationOption:id,value',
        ])
            ->where('issue_type', 'request'); // فقط طلبات الصرف

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->get();
    }


    public function getIssueRequestById($id)
    {
        return Issue::with([
            'recipient',
            'approver',
            'items.item:id,name',
            'items.variationOption:id,value'
        ])->find($id);
    }

    public function getIssuedById(int $id): Issue
    {
        return Issue::with(['recipient', 'items.item', 'items.variationOption'])
            // ->where('status', 'issued')
            ->findOrFail($id);
    }
}




    //     public function issueApprovedRequest(IssueRequest $request, User $issuer): IssueRequest
    //     {
    //         if ($request->status !== 'approved') {
    //             throw ValidationException::withMessages([
    //                 'status' => 'لا يمكن صرف طلب غير معتمد.'
    //             ]);
    //         }

    //         DB::transaction(function () use ($request, $issuer) {
    //             foreach ($request->items as $itemRow) {
    //                 $item = $itemRow->item;
    //                 $variationOption = $itemRow->variationOption;

    //                 $availableQuantity = $variationOption
    //                     ? $variationOption->total_stored - $variationOption->total_issued
    //                     : $item->total_stored - $item->total_issued;

    //                 if ($availableQuantity < $itemRow->requested_quantity) {
    //                     throw ValidationException::withMessages([
    //                         'quantity' => "الكمية غير متوفرة للصنف {$item->name}"
    //                     ]);
    //                 }

    //                 // تحديث الكميات المصروفة
    //                 $itemRow->update([
    //                     'issued_quantity' => $itemRow->requested_quantity,
    //                 ]);

    //                 $item->increment('total_issued', $itemRow->requested_quantity);

    //                 if ($variationOption) {
    //                     $variationOption->increment('total_issued', $itemRow->requested_quantity);
    //                 }

    //                 // إنشاء سجل حركة المستودع
    //                 StockTransaction::create([
    //                     'item_id' => $item->id,
    //                     'type' => 'issue',
    //                     'quantity' => $itemRow->requested_quantity,
    //                     'source_id' => $request->id,
    //                 ]);
    //             }

    //             // تحديث حالة الطلب
    //             $request->update([
    //                 'status' => 'issued'
    //             ]);
    //         });

    //         return $request->fresh(['items.item', 'items.variationOption']);
    //     }



    //     public function issueItemsManually(User $issuer, array $recipient, array $itemsData): ManualIssue
    // {
    //     return DB::transaction(function () use ($issuer, $recipient, $itemsData) {

    //         $recipientTypeMap = [
    //             'student' => \Modules\Users\App\Models\Student::class,
    //             'admin' => \Modules\Users\App\Models\Admin::class,
    //         ];

    //         $resolvedRecipientType = $recipientTypeMap[$recipient['type']] ?? null;

    //         if (!$resolvedRecipientType) {
    //             throw ValidationException::withMessages([
    //                 'recipient.type' => 'نوع المستلم غير صالح. يجب أن يكون "student" أو "admin".'
    //             ]);
    //         }


    //         $manualIssue = ManualIssue::create([
    //             'issued_by' => $issuer->id,
    //             'recipient_type' => $recipient['type'],
    //             'recipient_id' => $recipient['id'],
    //             'issued_at' => now(),
    //         ]);

    //         foreach ($itemsData as $data) {
    //             $item = Item::findOrFail($data['item_id']);
    //             $quantity = $data['quantity'];
    //             $variationOptionId = $data['variation_option_id'] ?? null;

    //             $variationOption = $variationOptionId
    //                 ? VariationOption::findOrFail($variationOptionId)
    //                 : null;

    //             // تحقق من الكمية المتوفرة
    //             $available = $variationOption
    //                 ? $variationOption->total_stored - $variationOption->total_issued
    //                 : $item->total_stored - $item->total_issued;

    //             if ($available < $quantity) {
    //                 throw ValidationException::withMessages([
    //                     'quantity' => "الكمية غير متوفرة للصنف {$item->name}"
    //                 ]);
    //             }

    //             // تحديث الكميات
    //             $item->increment('total_issued', $quantity);

    //             if ($variationOption) {
    //                 $variationOption->increment('total_issued', $quantity);
    //             }

    //             // إضافة تفاصيل الصرف
    //             $manualIssue->items()->create([
    //                 'item_id' => $item->id,
    //                 'variation_option_id' => $variationOptionId,
    //                 'quantity' => $quantity,
    //             ]);

    //             // سجل في stock_transactions
    //             StockTransaction::create([
    //                 'item_id' => $item->id,
    //                 'type' => 'issue',
    //                 'quantity' => $quantity,
    //                 'source_id' => $manualIssue->id,
    //             ]);
    //         }

    //         return $manualIssue->load('items.item', 'items.variationOption');
    //     });
    // }


    // public function issueApprovedRequest(Issue $request, User $issuer, array $storageLocations): Issue
    // {
    //     if ($request->status !== 'pending') {
    //         throw ValidationException::withMessages([
    //             'status' => 'لا يمكن صرف طلب غيرم معلق.'
    //         ]);
    //     }

    //     DB::transaction(function () use ($request, $issuer, $storageLocations) {
    //         foreach ($request->items as $itemRow) {
    //             $item = $itemRow->item;
    //             $variationOption = $itemRow->variationOption;
    //             $requestedQty = $itemRow->requested_quantity;

    //             $locations = $storageLocations[$itemRow->id] ?? null;

    //             if (!$locations || !is_array($locations)) {
    //                 throw ValidationException::withMessages([
    //                     'storage_location' => "لم يتم تحديد مواقع التخزين للصنف {$item->name}."
    //                 ]);
    //             }

    //             $totalAllocated = 0;

    //             foreach ($locations as $locationData) {
    //                 $roomId = $locationData['room_id'];
    //                 $shelfId = $locationData['shelf_id'];
    //                 $locationId = $locationData['location_id'];
    //                 $qtyToIssue = $locationData['quantity'];

    //                 $allocationQuery = ItemStorageAllocation::where('item_id', $item->id)
    //                     ->where('storage_room_id', $roomId)
    //                     ->where('storage_shelf_id', $shelfId)
    //                     ->where('storage_location_id', $locationId);

    //                 if ($variationOption) {
    //                     $allocationQuery->where('variation_option_id', $variationOption->id);
    //                 }

    //                 $allocation = $allocationQuery->first();

    //                 if (!$allocation || $allocation->quantity < $qtyToIssue) {
    //                     throw ValidationException::withMessages([
    //                         'quantity' => "الكمية غير متوفرة في الموقع المحدد للصنف {$item->name}."
    //                     ]);
    //                 }

    //                 $allocation->decrement('quantity', $qtyToIssue);
    //                 $totalAllocated += $qtyToIssue;

    //                 // سجل حركة
    //                 StockTransaction::create([
    //                     'item_id' => $item->id,
    //                     'type' => 'issue',
    //                     'quantity' => $qtyToIssue,
    //                     'source_id' => $request->id
    //                 ]);
    //             }

    //             // تحديث الكميات
    //             $itemRow->update(['issued_quantity' => $requestedQty]);
    //             $item->increment('total_issued', $requestedQty);
    //             if ($variationOption) $variationOption->increment('total_issued', $requestedQty);
    //         }

    //         $request->update([
    //             'status' => 'issued',
    //             'issued_by' => $issuer->id,
    //             'issued_at' => now(),
    //         ]);
    //     });

    //     return $request->fresh(['items.item', 'items.variationOption']);
    // }