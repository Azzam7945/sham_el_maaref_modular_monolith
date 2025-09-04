<?php

namespace Modules\Warehouse\App\Services;

use Carbon\Carbon;
use Modules\Core\App\Models\Category;
use Modules\Finance\App\Models\PurchaseInvoice;
use Modules\Warehouse\App\Models\DestructionRequest;
use Modules\Warehouse\App\Models\Issue;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\PurchaseRequest;
use Modules\Warehouse\App\Models\ReturnRequest;
use Modules\Warehouse\App\Models\StockTransaction;

class WarehouseService
{
    public function getHomePageStats(): array
    {
        $now = Carbon::now();
        $stats = [
          'categories_count'=>Category::where('type', 'warehouse')->count(),
            'items_count' => Item::count(),
            'pending_purchase_requests_count' => PurchaseRequest::whereHas('status', function ($query) {
                $query->where('title', 'pending');
            })->count(),
            'purchase_invoices_this_month' => PurchaseInvoice::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'issues_today' => Issue::whereDate('created_at', now()->toDateString())
                ->where('status', 'issued')
                ->count(),
            'return_requests_today' => ReturnRequest::whereDate('created_at', $now->toDateString())->count(),
            'destruction_requests_this_month' => DestructionRequest::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'total_purchase_cost_this_month' => PurchaseInvoice::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->sum('total_amount'),

            'all_categories' => Category::where('type', 'warehouse')->get(['id', 'title']),

        ];

        // if ($categoryId) {
        //     $category = Category::find($categoryId);

        //     if ($category) {
        //         $stats['category'] = [
        //             'id' => $category->id,
        //             'title' => $category->title,
        //             'type' => $category->type,
        //         ];
        //         $stats['category_items_stats'] = $this->getItemStatsByCategory($category->id);
        //     } else {
        //         $stats['category'] = null;
        //         $stats['category_items_stats'] = [];
        //     }
        // }

        $stats['warehouse_recent_activities'] = $this->getWarehouseActivitiesFromStockTransactions();

        return $stats;
    }




    public function getItemStatsByCategory(int $categoryId)
    {
        $items = Item::where('category_id', $categoryId)->get();

        return $items->map(function ($item) {
            return [
                'item_id' => $item->id,
                'name' => $item->name,
                'total_stored' => $item->total_stored,
                'total_issued' => $item->total_issued,
                'remaining' => $item->total_stored - $item->total_issued,
            ];
        });
    }

    private function getWarehouseActivitiesFromStockTransactions($limit = 10)
    {
        return StockTransaction::with('item:id,name') // لو أردت اسم الصنف مثلاً
            ->orderByDesc('transaction_date')
            ->take($limit)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'item_id' => $t->item_id,
                'item_name' => $t->item->name ?? null,
                'type' => $t->type,
                'quantity' => $t->quantity,
                'transaction_date' => Carbon::parse($t->transaction_date)->format('Y-m-d'),
                'source_id' => $t->source_id,
            ]);
    }
}
