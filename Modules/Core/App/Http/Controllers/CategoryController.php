<?php

namespace Modules\Core\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\baseApiResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Core\App\Http\Resources\CategoryResource;
use Modules\Core\App\Models\Category;
use Modules\Core\App\Services\CategoryService;

class CategoryController extends Controller
{
    use baseApiResponse;

    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }


    public function allCategory()
    {
        $categories = $this->categoryService->getAll();
        return $this->successResponse(__('data retrieved successfully'), CategoryResource::collection($categories));
    }

    public function addCategory(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|file|mimes:jpg,jpeg,png,svg|max:2048',
            'type' => 'nullable|string|in:warehouse,library',

        ]);

        if ($request->hasFile('icon')) {
            $validated['icon'] = $request->file('icon');
        }
        try{
        $category = $this->categoryService->store($validated);
        return $this->successResponse(__('Category created successfully'), new CategoryResource($category));
    }catch (\Exception $e) {
        return $this->errorResponse(
            $e->getMessage()
        );
    }
}


    public function getCatById($id)
    {
        $category = $this->categoryService->getCategoryById($id);
        return $this->successResponse(__('success'), new CategoryResource($category));
    }


    public function updateCat(Request $request,Category $category)
    {
       $validated= $request->validate([
            'title' => 'sometimes|string|max:255',
            'icon' => 'sometimes|image|mimes:jpg,jpeg,png,svg|max:2048',        ]);
try{
        $updated = $this->categoryService->update($category, $validated);

        if (!$updated) {
            return $this->errorResponse(__('Failed to update category'), 400);
        }

        return $this->successResponse(__('Category updated successfully'),new CategoryResource($updated));
    }catch (\Exception $e) {
        return $this->errorResponse(
            $e->getMessage()
        );
    }
}


    public function deleteCat(Category $category)
    {

        try{
        $deleted = $this->categoryService->delete($category);

        return $this->successResponse(__('Category deleted successfully'));
    }catch (\Exception $e) {
        return $this->errorResponse(
            $e->getMessage()
        );
    }
}

}

