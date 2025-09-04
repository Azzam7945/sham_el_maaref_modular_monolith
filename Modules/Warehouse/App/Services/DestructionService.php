<?php

namespace Modules\Warehouse\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Users\App\Models\User;
use Modules\Warehouse\App\Models\DestructionRequest;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\StockTransaction;
use Modules\Warehouse\App\Models\VariationOption;

class DestructionService
{

    public function createDestructionRequest(User $requester, array $itemsData, ?string $notes = null): DestructionRequest
    {
        return DB::transaction(function () use ($requester, $itemsData, $notes) {
            $destructionRequest = DestructionRequest::create([
                'requested_by' => $requester->id,
                'status' => 'pending',
                'reason' => $notes,
            ]);

            foreach ($itemsData as $data) {
                $item = Item::findOrFail($data['item_id']);
                $quantity = $data['quantity'];
                $variationOptionId = $data['variation_option_id'] ?? null;
                $variationOption = $variationOptionId ? VariationOption::findOrFail($variationOptionId) : null;

                // تحقق من توفر الكمية
                $available = $variationOption
                    ? $variationOption->total_stored - $variationOption->total_issued
                    : $item->total_stored - $item->total_issued;

                if ($available < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => "الكمية غير متوفرة لإتلاف الصنف {$item->name}."
                    ]);
                }

                $destructionRequest->items()->create([
                    'item_id' => $item->id,
                    'variation_option_id' => $variationOptionId,
                    'quantity' => $quantity,
                ]);
            }

            return $destructionRequest->load('items.item', 'items.variationOption');
        });
    }

    public function approveDestructionRequest(DestructionRequest $destructionRequest, User $approver): DestructionRequest
{
    if ($destructionRequest->status !== 'pending') {
        throw ValidationException::withMessages([
            'status' => 'لا يمكن اعتماد طلب غير معلق.'
        ]);
    }

    return DB::transaction(function () use ($destructionRequest, $approver) {
        foreach ($destructionRequest->items as $itemRow) {
            $item = $itemRow->item;
            $variationOption = $itemRow->variationOption;
            $quantity = $itemRow->quantity;

            $available = $variationOption
                ? $variationOption->total_stored - $variationOption->total_issued
                : $item->total_stored - $item->total_issued;

            if ($available < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "الكمية غير كافية لإتلاف الصنف {$item->name}."
                ]);
            }

            // خصم الكمية من المخزون
            $item->decrement('total_stored', $quantity);

            if ($variationOption) {
                $variationOption->increment('total_issued', $quantity);
            }

            // تسجيل الحركة في stock_transactions
            StockTransaction::create([
                'item_id' => $item->id,
                'type' => 'destruction',
                'quantity' => $quantity,
                'source_id' => $destructionRequest->id,
            ]);
        }

        // تحديث الطلب كمعتمد
        $destructionRequest->update([
            'status' => 'approved',
           // 'approved_by' => $approver->id,
           // 'approved_at' => now(),
        ]);

        return $destructionRequest->fresh(['requester','items.item', 'items.variationOption']);
    });
}

public function getRequests(?string $status = null)
{
    $query = DestructionRequest::with([
        'requester',
    ])->latest();

    if ($status) {
        $query->where('status', $status);
    }

    return $query->get();
}



public function getDestructionRequestDetails(DestructionRequest $request): DestructionRequest
{
    return $request->load([
        'requester',
        'items.item:id,name',
        'items.variationOption:id,value'
    ]);
}


}