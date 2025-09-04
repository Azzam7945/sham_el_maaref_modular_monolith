<?php

namespace Modules\Core\App\Services;

use App\Helpers\FileHelper;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Core\App\Models\Category;

class CategoryService
{
    public function getAll(): Collection
    {
        $type = $this->resolveCategoryTypeForUser();

        return Category::where('type', $type)->latest()->get();
    }

    public function store(array $data): Category
    {

        $type = $this->resolveCategoryTypeForUser();

        if (Category::where('title', $data['title'])->where('type', $type)->exists()) {
            throw new \Exception(__('A category with this title already exists.'));
        }

        if (isset($data['icon'])) {
            $data['icon'] = FileHelper::uploade('category_icons', $data['icon']);
        }
        return Category::create([
            'title' => $data['title'],
            'type' => $type,
            'icon' =>  $data['icon'] ?? null,
        ]);
    }

    public function update(Category $category, array $data): Category
    {
        $this->authorizeCategory($category);

        $iconPath = $category->icon;
        if (isset($data['icon'])) {
            $iconPath = FileHelper::update('category_icons', $data['icon'], $category->icon);
        }

        $category->update([
            'title' => $data['title'],
            'icon' => $iconPath,
        ]);

        return $category;
    }

    public function delete(Category $category): void
    {
        $this->authorizeCategory($category);

        if ($category->icon) {
            FileHelper::delete($category->icon);
        }

        $category->delete();
    }

    private function resolveCategoryTypeForUser(): string
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            $type = request()->get('type');


            if (!in_array($type, ['warehouse', 'library'])) {
                throw new AuthorizationException('يرجى تحديد نوع القسم (warehouse أو library) في الطلب.');
            }

            return $type;
        }

        return match (true) {
            $user->hasRole('warehouse_admin') => 'warehouse',
            $user->hasAnyRole(['librarian', 'student']) => 'library',
            default => throw new AuthorizationException('غير مصرح لك بالوصول إلى التصنيفات.'),
        };
    }

    private function authorizeCategory(Category $category): void
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return;
        }

        $type = $this->resolveCategoryTypeForUser();

        if ($category->type !== $type) {
            throw new AuthorizationException('غير مصرح لك بالتعامل مع هذا التصنيف.');
        }
    }


    public function getCategoryById(int $id): Category
    {

        //         $relations = $this->resolveRelationsForCategory();
        // $query = Category::query();

        // if (!empty($relations)) {
        //     $query->with($relations);
        // }

        // $category = $query->findOrFail($id);

        $category = Category::with($this->resolveRelationsForCategory())->findOrFail($id);

        $this->authorizeCategory($category);

        return $category;
    }

    private function resolveRelationsForCategory(): array
    {
        $user = auth()->user();

        // return match (true) {
        //     $user->hasRole(['warehouse_admin','admin']) => 'items',
        //     $user->hasRole(['librarian','admin']) => 'books',
        //     default => '',
        // };

        $relations = [];

        if ($user->hasAnyRole(['warehouse_admin', 'admin'])) {
            $relations[] = 'items';
        }

        if ($user->hasAnyRole(['librarian', 'admin'])) {
            $relations[] = 'books';
        }

        return $relations;
    }


}



