<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Services\DepartmentService;

class DepartmentController extends Controller
{
    protected DepartmentService $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    public function index()
    {
        $departments = $this->departmentService->getAll();
        return $this->successResponse('Departments retrieved successfully', $departments);
    }

    public function show($id)
    {
        $department = $this->departmentService->findById($id);
        return response()->json(['data' => $department]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = $this->departmentService->create($validated);
        return response()->json(['message' => 'تم إنشاء القسم بنجاح.', 'data' => $department], 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = $this->departmentService->update($id, $validated);
        return response()->json(['message' => 'تم تحديث القسم بنجاح.', 'data' => $department]);
    }

    public function destroy($id)
    {
        try {
            $this->departmentService->delete($id);
            return response()->json(['message' => 'تم حذف القسم بنجاح.']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
