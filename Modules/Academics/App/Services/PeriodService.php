<?php

namespace Modules\Academics\App\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Period;

use function PHPUnit\Framework\throwException;

class PeriodService
{


    public function addPeriods(array $periodsData): array
    {
        $created = [];

        foreach ($periodsData as $data) {
            $data['is_active'] = $data['is_active'] ?? true;

            if (strtotime($data['end_time']) <= strtotime($data['start_time'])) {
                throw new \Exception("End time must be after start time for period: {$data['start_time']} - {$data['end_time']}");
            }

            $created[] = Period::create([
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'is_active' => $data['is_active'],
            ]);
        }

        return $created;
    }

    public function updatePeriod(int $id, array $data): Period
    {
        $period = Period::findOrFail($id);

        $period->update($data);

        return $period;
    }

    public function getAllPeriods()
    {
        return Period::orderBy('start_time')->get();
    }

    public function getActivePeriods()
    {
        return Period::where('is_active', true)
            ->orderBy('start_time')
            ->get();
    }


    public function deletePeriod(int $id): void
    {
        $period = Period::findOrFail($id);

        if ($period->classrooms()->count() > 0) {

            throw new \Exception("هذه الحصة مرتبطة بصف");
        }


        $period->delete();
    }


    public function toggleActiveStatus(int $id): Period
    {
        $period = Period::findOrFail($id);
        $period->update(['is_active' => !$period->is_active]);
        return $period;
    }
}
