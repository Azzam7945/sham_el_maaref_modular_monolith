<?php

namespace Modules\Users\App\Services;

use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Users\App\Models\RegistrationPeriod;

class RegistrationPeriodService
{


    public function create(array $data): RegistrationPeriod
    {
        $overlap = RegistrationPeriod::where('academic_year_id', $data['academic_year_id'])
            ->where(function ($query) use ($data) {
                $query->whereBetween('start_date', [$data['start_date'], $data['end_date']])
                    ->orWhereBetween('end_date', [$data['start_date'], $data['end_date']])
                    ->orWhere(function ($q) use ($data) {
                        $q->where('start_date', '<=', $data['start_date'])
                            ->where('end_date', '>=', $data['end_date']);
                    });
            })
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'date' => ['هناك فترة تسجيل متداخلة مع التاريخ المحدد.']
            ]);
        }


        $academicYear = AcademicYear::findOrFail($data['academic_year_id']);

        if (
            $data['start_date'] < $academicYear->start_date ||
            $data['end_date'] > $academicYear->end_date
        ) {
            throw ValidationException::withMessages([
                'date' => ['يجب أن تقع فترة التسجيل ضمن تاريخ السنة الدراسية.']
            ]);
        }


        return RegistrationPeriod::create($data);
    }


    public function getActivePeriods()
    {
        $today = Carbon::today();

        return RegistrationPeriod::where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderBy('start_date', 'desc')
            ->get();
    }
    public function getPastPeriods()
    {
        $today = Carbon::today();

        return RegistrationPeriod::whereDate('end_date', '<', $today)
            ->orderBy('end_date', 'desc')
            ->get();
    }


    public function getAll()
    {
        return RegistrationPeriod::with('academicYear')->latest()->get();
    }

    public function update(int $id, array $data): RegistrationPeriod
    {
        $period = RegistrationPeriod::findOrFail($id);

        if (isset($data['start_date']) && isset($data['end_date'])) {

            $overlap = RegistrationPeriod::where('academic_year_id', $period->academic_year_id)
                ->where('id', '!=', $period->id)
                ->where(function ($query) use ($data) {
                    $query->whereBetween('start_date', [$data['start_date'], $data['end_date']])
                        ->orWhereBetween('end_date', [$data['start_date'], $data['end_date']])
                        ->orWhere(function ($q) use ($data) {
                            $q->where('start_date', '<=', $data['start_date'])
                                ->where('end_date', '>=', $data['end_date']);
                        });
                })
                ->exists();

            if ($overlap) {
                throw ValidationException::withMessages([
                    'date' => ['هناك فترة تسجيل متداخلة مع التاريخ المحدد.']
                ]);
            }
            $academicYear = $period->academicYear;
            if (
                $data['start_date'] < $academicYear->start_date ||
                $data['end_date'] > $academicYear->end_date
            ) {
                throw ValidationException::withMessages([
                    'date' => ['يجب أن تقع فترة التسجيل ضمن تاريخ السنة الدراسية.']
                ]);
            }
        }
        $period->update($data);

        return $period->fresh('academicYear');
    }



    public function getById(int $id): RegistrationPeriod
    {
        return RegistrationPeriod::with('academicYear')->findOrFail($id);
    }

    public function delete(int $id): void
    {
        $period = RegistrationPeriod::findOrFail($id);


        if ($period->is_active) {
            throw ValidationException::withMessages([
                'delete' => ['لا يمكن حذف فترة تسجيل مفعّلة.']
            ]);
        }

        $period->delete();
    }

    public function toggleStatus(int $id): RegistrationPeriod
    {
        $period = RegistrationPeriod::findOrFail($id);

        if ($period->is_active) {
            $period->update(['is_active' => false]);
        } else {
            RegistrationPeriod::where('academic_year_id', $period->academic_year_id)
                ->update(['is_active' => false]);

            $period->update(['is_active' => true]);
        }

        return $period;
    }
}
