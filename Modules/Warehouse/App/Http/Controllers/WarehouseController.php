<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Services\WarehouseService;

class WarehouseController extends Controller
{
    protected WarehouseService $warehouseService;

    public function __construct(WarehouseService $warehouseService)
    {
        $this->warehouseService = $warehouseService;
    }


    public function homeStats()
    {
        // $categoryId = $request->input('category_id');

        // if (!$categoryId) {
        //     return $this->errorResponse('Category ID is required');
        // }

        $stats = $this->warehouseService->getHomePageStats();

        return $this->successResponse('General statistics are return',$stats);
    }

    public function getItemStatsByCategory(int $categoryId){

        $itemStats = $this->warehouseService->getItemStatsByCategory($categoryId);

        return $this->successResponse('Items stats are return',$itemStats);

    }



}
