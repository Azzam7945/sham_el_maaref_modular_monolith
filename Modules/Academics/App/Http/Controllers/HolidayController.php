<?php

namespace Modules\Academics\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academics\App\Http\Resources\HolidayResource;
use Modules\Academics\App\Services\HolidayService;

class HolidayController extends Controller
{

    protected $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            '*.date' => 'required|date|distinct|unique:holidays,date',
            '*.name' => 'required|string|max:255',
            // '*.type' => 'nullable|in:official,custom',
        ]);

        $holidays = $this->holidayService->store($data);

        return $this->successResponse('Holidays created successfully.',HolidayResource::collection($holidays));
    }


    public function index()
    {
        $holidays = $this->holidayService->all();

        return $this->successResponse('',HolidayResource::collection($holidays));
    }


    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'date' => 'required|date|unique:holidays,date,' . $id,
            'name' => 'required|string|max:255',
            // 'type' => 'required|in:official,custom',
        ]);

        $holiday = $this->holidayService->update($id, $data);

        return $this->successResponse(
            'Holiday updated successfully.',new HolidayResource($holiday));
    }

    public function destroy($id)
    {
        $this->holidayService->delete($id);

        return $this->successResponse('Holiday deleted successfully.');
    }
}
