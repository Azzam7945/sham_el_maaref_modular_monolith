<?php


namespace Modules\Transport\App\Http\Controllers;

use App\Traits\baseApiResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Transport\App\Http\Requests\TransportRouteRequest;
use Modules\Transport\App\Http\Requests\TransportRouteUpdateRequest;
use Modules\Transport\App\Http\Resources\TransportRouteResource;
use Modules\Transport\App\Services\TransportRouteService;

class TransportRouteController extends Controller
{

    use baseApiResponse;


    protected $service;

    public function __construct(TransportRouteService $service)
    {
        $this->service = $service;
    }

    public function allRoutes(Request $request)
    {
        $filters = $request->only(['academic_year_id']);
        $routes = $this->service->all($filters);

        return TransportRouteResource::collection($routes);
    }


    public function showRoute($id)
    {
        $route = $this->service->find($id);
        return new TransportRouteResource($route);
    }

    public function createRoute(TransportRouteRequest $request)
    {
        $route = $this->service->create($request->validated());
        return new TransportRouteResource($route);
    }

    public function updateRoute(TransportRouteUpdateRequest $request, $id)
    {
        $route = $this->service->update($id, $request->validated());
        return new TransportRouteResource($route);
    }

    public function deactivate($id)
    {
        try {
            $route = $this->service->toggleActive($id);
            return $this->successResponse('تم تغيير حالة الخط بنجاح.', new TransportRouteResource($route));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }


    public function getRoutesByStatus($status)
    {
        $status = filter_var($status, FILTER_VALIDATE_BOOLEAN);
        $routes = $this->service->getByStatus($status);
        return TransportRouteResource::collection($routes);
    }
}
