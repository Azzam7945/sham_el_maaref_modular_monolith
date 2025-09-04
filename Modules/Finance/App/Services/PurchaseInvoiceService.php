<?php

namespace Modules\Finance\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\Core\App\Models\Status;
use Modules\Finance\App\Models\PurchaseInvoice;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\PurchaseRequest;
use Modules\Warehouse\App\Models\StockTransaction;
use Modules\Warehouse\App\Models\VariationOption;

class PurchaseInvoiceService
{
    public function store(array $data): PurchaseInvoice
    {
        return DB::transaction(function () use ($data) {



            if (isset($data['purchase_request_id'])) {
                $purchaseRequest = PurchaseRequest::find($data['purchase_request_id']);
                if (!$purchaseRequest) {
                    throw new \Exception('طلب الشراء غير موجود.');
                }

                // إذا كانت الحالة ليست مقبولة، ارجع خطأ
                if ($purchaseRequest->status?->name !== 'accepted') {
                    throw new \Exception('لا يمكن إنشاء فاتورة شراء لطلب غير مقبول.');
                }
            }


            $year = now()->year;
            $prefix = 'PUR';
            $count = PurchaseInvoice::whereYear('created_at', $year)->count() + 1;
            $invoiceNumber = sprintf('%s-%d-%04d', $prefix, $year, $count);

            if (isset($data['attachment'])) {
                $path = $data['attachment']->store('invoices');
                $data['attachment'] = $path;
            }

            $totalAmount = 0;
            foreach ($data['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }


            $invoice = PurchaseInvoice::create([
                'invoice_number' => $invoiceNumber,
                'supplier_name' => $data['supplier_name'],
                'purchase_date' => $data['purchase_date'],
                'total_amount' => $totalAmount,
                'attachment' => $data['attachment'] ?? null,
                'status' => 'pending',
                'purchase_request_id' => $data['purchase_request_id'] ?? null,
            ]);

            // ربط الأصناف
            foreach ($data['items'] as $item) {
                $invoice->items()->attach($item['item_id'], [
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'item_variation_id' => $item['item_variation_id'] ?? null,
                    'variation_option_id' => $item['variation_option_id'] ?? null,
                ]);
            }

            return $invoice->load(['purchaseRequest']);
        });
    }


    public function reviewPurchaseInvoice(int $invoiceId, string $action, ?string $reason = null): PurchaseInvoice
    {

        return DB::transaction(function () use (
            $invoiceId,
            $action,
            $reason
        ) {

            Log::info('Start transaction');

            $invoice = PurchaseInvoice::findOrFail($invoiceId);
            // $statuses = Status::whereIn('title', ['pending', 'confirmed', 'rejected'])->get()->keyBy('title');
            Log::info('Invoice retrieved', [
                'invoice_id' => $invoice->id,
                'status' => $invoice->status,
                'items_count' => $invoice->invoiceItems->count(),
            ]);

            if ($invoice->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Only pending invoices can be reviwed.'
                ]);
            }

            $statusTitle = match ($action) {
                'confirm' => 'confirmed',
                'reject' => 'rejected',
                default => throw new \Exception('الإجراء غير صالح.')
            };

            $invoice->status = $statusTitle;

            if ($action === 'confirm') {
                foreach ($invoice->invoiceItems as $invoiceItem) {
                    Log::info('Processing invoice item', [
                        'item_id' => $invoiceItem->item_id,
                        'variation_option_id' => $invoiceItem->variation_option_id,
                    ]);

                    if ($invoiceItem->item) {

                        if ($invoiceItem->variation_option_id) {

                            $variationOption = VariationOption::with('itemVariation.item')->find($invoiceItem->variation_option_id);
                            if (!$variationOption) {
                                Log::warning('Variation option not found', ['id' => $invoiceItem->variation_option_id]);
                            } elseif (!$variationOption->itemVariation) {
                                Log::warning('Variation not found for option', ['id' => $variationOption->id]);
                            } elseif (!$variationOption->itemVariation->item) {
                                Log::warning('Item not found for variation', ['variation_id' => $variationOption->variation->id]);
                            } else {
                                Log::info('Before increment', [
                                    'variation_option_id' => $variationOption->id,
                                    'old_total_stored' => $variationOption->total_stored,
                                    'quantity' => $invoiceItem->quantity,
                                ]);

                                $variationOption->increment('total_stored', $invoiceItem->quantity);

                                $variationOption->refresh(); // تأكد من تحديث القيمة
                                Log::info('After increment', [
                                    'new_total_stored' => $variationOption->total_stored,
                                ]);
                                // تحديث الكمية الكلية للصنف الأساسي بجمع كميات كل الخيارات
                                $item = $variationOption->itemVariation->item;
                                $this->updateItemTotalStored($item);
                            }
                        } else {
                            $invoiceItem->item->increment('total_stored', $invoiceItem->quantity);
                        }

                        StockTransaction::create([
                            'item_id' => $invoiceItem->item_id,
                            'type' => 'purchase',
                            'quantity' => $invoiceItem->quantity,
                            'source_id' => $invoice->id,
                            'transaction_date' => now(),
                        ]);
                    }
                }
            } elseif ($action === 'reject') {

                $invoice->rejection_reason = $reason;
            }

            $invoice->save();

            Log::info('End transaction');

            return $invoice->fresh(['items']);
        });
    }


    protected function updateItemTotalStored(Item $item): void
    {
        $total = $item->variations()
            ->with('options')
            ->get()
            ->pluck('options')
            ->flatten()
            ->sum('total_stored');

        $item->update(['total_stored' => $total]);
    }


    public function getFilteredInvoices(array $filters)
    {
        $query = PurchaseInvoice::with(['items', 'purchaseRequest']);
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['supplier_name'])) {
            $query->where('supplier_name', 'like', '%' . $filters['supplier_name'] . '%');
        }
        if (!empty($filters['purchase_date'])) {
            $query->whereDate('purchase_date', $filters['purchase_date']);
        }
        if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
            $query->whereBetween('purchase_date', [$filters['date_from'], $filters['date_to']]);
        }

        $invoices = $query->latest()->get();

        $totalInvoices = PurchaseInvoice::count();
        $pendingInvoices = PurchaseInvoice::where('status', 'pending')->count();

        return [
            'invoices' => $invoices,
            'total_invoices' => $totalInvoices,
            'pending_invoices' => $pendingInvoices,
        ];
    }


    public function show(int $id): PurchaseInvoice
    {
        return PurchaseInvoice::with([
            'items'/*.itemVariation.variationOption'*/,
            'purchaseRequest.requester',
        ])->findOrFail($id);
    }


    public function getAllSuppliers(): array
    {
        return PurchaseInvoice::select('supplier_name')
            ->distinct()
            ->orderBy('supplier_name')
            ->pluck('supplier_name')
            ->toArray();
    }


    public function findByInvoiceNumber(string $invoiceNumber)
    {
        $invoice = PurchaseInvoice::with(['items', 'purchaseRequest'])
            ->where('invoice_number', $invoiceNumber)
            ->first();


        $totalInvoices = PurchaseInvoice::count();
        $pendingInvoices = PurchaseInvoice::where('status', 'pending')->count();

        return [
            'invoice' => $invoice,
            'total_invoices' => $totalInvoices,
            'pending_invoices' => $pendingInvoices,
        ];
    }
}
