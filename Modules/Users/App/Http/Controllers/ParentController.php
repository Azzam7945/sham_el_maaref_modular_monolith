<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Http\Resources\ChildResource;
use Modules\Users\App\Services\ParentService;

class ParentController extends Controller
{
    protected $parentService;

    public function __construct(ParentService $parentService)
    {
        $this->parentService = $parentService;
    }

    public function getMyChildren()
    {
        try {
            $children = $this->parentService->getParentChildren();

            return $this->successResponse('The children were successfully returned.',ChildResource::collection($children));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }
}
