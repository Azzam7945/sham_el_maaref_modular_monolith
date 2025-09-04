<?php

namespace Modules\Warehouse\App\Services;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Core\App\Models\Category;
use Modules\Warehouse\App\Models\Item;
use Modules\Warehouse\App\Models\StockTransaction;

// class ItemService
// {

//     public function getAll(): Collection
//     {
//         $user = auth()->user();

//         if ($user->hasRole('admin')) {
//             return Item::with('category', 'variations.options')->get();
//         }
//         $type = $this->resolveItemTypeForUser();

//         return Item::whereHas('category', fn($q) => $q->where('type', $type))->get()->fresh('variations.options');
//     }

//     public function store(array $itemsData): array
//     {
//         $createdItems = [];

//         DB::transaction(function () use ($itemsData, &$createdItems) {
//             foreach ($itemsData as $data) {
//                 $category = Category::findOrFail($data['category_id']);
//                 $this->authorizeCategory($category);

//                 $item = Item::create([
//                     'category_id' => $category->id,
//                     'name' => $data['name'],
//                     'total_stored' => 0,
//                     'total_issued' => 0,
//                 ]);

//                 $createdItems[] = $item;
//             }
//         });

//         return $createdItems;
//     }


//     public function update(int $itemId, array $data): Item
//     {
//         $item = Item::findOrFail($itemId);

//         $this->authorizeItem($item);

//         $category = Category::findOrFail($data['category_id']);
//         $this->authorizeCategory($category);

//         DB::transaction(function () use ($item, $data) {
//             $item->update(array_filter([
//                 'name' => $data['name'] ?? null,
//                 'category_id' => $data['category_id'] ?? null,
//             ]));
//         });


//         return $item;
//     }


//     public function delete(int $itemId): void
//     {
//         $item = Item::findOrFail($itemId);

//         $this->authorizeItem($item);

//         if ($item->purchaseRequestItems()->exists()) {
//             throw new \Exception("The item cannot be deleted because it is associated with purchase requests.");
//         }

//         DB::transaction(function () use ($item) {
//             $item->variations()->delete();

//             $item->delete();
//         });
//     }

//     public function getItemById(int $id): Item
//     {
//         $item = Item::with(['category', 'variations.options'])->findOrFail($id);
//         $this->authorizeItem($item);

//         return $item;
//     }

//     public function getItemStorageAllocations(int $itemId)
//     {
//         $item = Item::findOrFail($itemId);

//         $allocations = $item->allocations()
//             ->with(['room', 'shelf', 'location', 'variationOption.itemVariation'])
//             ->get();


//         // $grouped = $allocations->groupBy(function ($allocation) {
//         //     return $allocation->room_id . '-' . $allocation->shelf_id . '-' . $allocation->location_id;
//         // });

//         // // إعادة تشكيل المجموعات
//         // $mergedAllocations = $grouped->map(function ($group) {
//         //     $first = $group->first();
//         //     $first->quantity = $group->sum('quantity');
//         //     return $first;
//         // })->values();

//         return $allocations;
//     }

//     public function getItemsForCategory(int $categoryId): Collection
//     {
//         $category = Category::findOrFail($categoryId);

//         $this->authorizeCategory($category);

//         return Item::with('variations.options')
//             ->where('category_id', $categoryId)->get();
//     }

//     private function resolveItemTypeForUser(): string
//     {
//         $user = auth()->user();

//         return match (true) {
//             $user->hasRole('warehouse_admin') => 'warehouse',
//             $user->hasRole('librarian') => 'library',
//             default => throw new AuthorizationException('غير مصرح لك بالوصول إلى الأصناف.'),
//         };
//     }

//     private function authorizeItem(Item $item): void
//     {

//         $user = auth()->user();

//         if ($user->hasRole('admin')) {
//             return;
//         }


//         $type = $this->resolveItemTypeForUser();

//         if ($item->category->type !== $type) {
//             throw new AuthorizationException('غير مصرح لك بالتعامل مع هذا الصنف.');
//         }
//     }

//     private function authorizeCategory(Category $category): void
//     {

//         $user = auth()->user();

//         if ($user->hasRole('admin')) {
//             return;
//         }

//         $type = $this->resolveItemTypeForUser();

//         if ($category->type !== $type) {
//             throw new AuthorizationException('غير مصرح لك بالتعامل مع هذا التصنيف.');
//         }
//     }

//     public function getItemTransactions(int $itemId)
//     {
//         return StockTransaction::where('item_id', $itemId)
//             ->orderByDesc('transaction_date')
//             ->get();
//     }
// }


class ItemService
{
    public function getAll(): Collection
    {
        return Item::with('category', 'variations.options')->get();
    }

    public function store(array $itemsData): array
    {
        $createdItems = [];

        DB::transaction(function () use ($itemsData, &$createdItems) {
            foreach ($itemsData as $data) {
                $category = Category::findOrFail($data['category_id']);

                $item = Item::create([
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'total_stored' => 0,
                    'total_issued' => 0,
                ]);

                $createdItems[] = $item;
            }
        });

        return $createdItems;
    }

    public function update(int $itemId, array $data): Item
    {
        $item = Item::findOrFail($itemId);
        $category = Category::findOrFail($data['category_id']);

        DB::transaction(function () use ($item, $data) {
            $item->update(array_filter([
                'name' => $data['name'] ?? null,
                'category_id' => $data['category_id'] ?? null,
            ]));
        });

        return $item;
    }

    public function delete(int $itemId): void
    {
        $item = Item::findOrFail($itemId);

        if ($item->purchaseRequestItems()->exists()) {
            throw new \Exception("The item cannot be deleted because it is associated with purchase requests.");
        }

        DB::transaction(function () use ($item) {
            $item->variations()->delete();
            $item->delete();
        });
    }

    public function getItemById(int $id): Item
    {
        return Item::with(['category', 'variations.options'])->findOrFail($id);
    }

    public function getItemStorageAllocations(int $itemId)
    {
        $item = Item::findOrFail($itemId);

        return $item->allocations()
            ->with(['room', 'shelf', 'location', 'variationOption.itemVariation'])
            ->get();
    }

    public function getItemsForCategory(int $categoryId): Collection
    {
        Category::findOrFail($categoryId);

        return Item::with('variations.options')
            ->where('category_id', $categoryId)->get();
    }

    public function getItemTransactions(int $itemId)
    {
        return StockTransaction::where('item_id', $itemId)
            ->orderByDesc('transaction_date')
            ->get();
    }
}
