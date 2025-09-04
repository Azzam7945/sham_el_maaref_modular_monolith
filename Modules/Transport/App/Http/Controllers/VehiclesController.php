<?php



namespace Modules\Transport\App\Http\Controllers;

use App\Traits\baseApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Transport\App\Http\Requests\UpdateVehicleRequest;
use Modules\Transport\App\Services\VehiclesService;
use Modules\Transport\App\Http\Requests\VehicleRequest;
use Modules\Transport\App\Http\Resources\VehicleResource;
use Modules\Transport\App\Http\Requests\VehiclesByRoutesRequest;

class VehiclesController extends Controller
{

    use baseApiResponse;

    protected $service;

    public function __construct(VehiclesService $service)
    {
        $this->service = $service;
    }

    public function allVehcils()
    {
        $vehicles = $this->service->all();
        return VehicleResource::collection($vehicles);
    }

    public function showTheVehicle($id)
    {
        $vehicle = $this->service->find($id);
        return new VehicleResource($vehicle);
    }

    public function CreateVehicle(VehicleRequest $request)
    {
        $vehicle = $this->service->create($request->validated());
        return new VehicleResource($vehicle);
    }

    public function updateVehicle(UpdateVehicleRequest $request, $id)
    {
        $vehicle = $this->service->update($id, $request->validated());
        return new VehicleResource($vehicle);
    }


    public function toggleActive($id)
    {
        try{
    $vehicle = $this->service->toggleActive($id);
    return new VehicleResource($vehicle);
    }catch (\Exception $e) {
        return $this->errorResponse($e->getMessage());
    }
}


        public function getVehiclesByStatus($status)
{
    $status = filter_var($status, FILTER_VALIDATE_BOOLEAN);
    $vehicle = $this->service->getByStatus($status);
    return VehicleResource::collection($vehicle);
}







public function getVehiclesForRouteByStatus(VehiclesByRoutesRequest $request)
{
    $data = $request->validated();

    $vehicles = $this->service->getVehiclesByRouteAndStatus(
        $data['route_id'],
        $data['is_active']
    );

    return VehicleResource::collection($vehicles);
}


}
