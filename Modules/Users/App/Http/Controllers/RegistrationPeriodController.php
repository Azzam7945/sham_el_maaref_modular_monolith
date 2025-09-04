<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Http\Resources\RegistrationPeriodResource;
use Modules\Users\App\Services\RegistrationPeriodService;

class RegistrationPeriodController extends Controller
{
    protected RegistrationPeriodService $registrationPeriodService;

    public function __construct(RegistrationPeriodService $registrationPeriodService)
    {
        $this->registrationPeriodService = $registrationPeriodService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        $period = $this->registrationPeriodService->create($validated);

        return $this->successResponse('Registration period created successfully', new RegistrationPeriodResource($period));
    }


    public function index()
    {
        $periods = $this->registrationPeriodService->getAll();

        return $this->successResponse('Registration periods have been successfully fetched.', RegistrationPeriodResource::collection($periods));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        $updatedPeriod = $this->registrationPeriodService->update($id, $validated);

        return $this->successResponse('Registration period has been successfully updated.', new RegistrationPeriodResource($updatedPeriod));
    }

    public function show(int $id)
    {
        $period = $this->registrationPeriodService->getById($id);

        return $this->successResponse('Registration period fetched successfully.', new RegistrationPeriodResource($period));
    }

    public function destroy(int $id)
    {
        $this->registrationPeriodService->delete($id);

        return $this->successResponse('Registration period deleted successfully.');
    }
    public function toggleStatus(int $id)
    {
        $period = $this->registrationPeriodService->toggleStatus($id);

        return $this->successResponse('Registration period status toggled successfully.', new RegistrationPeriodResource($period));
    }


}
