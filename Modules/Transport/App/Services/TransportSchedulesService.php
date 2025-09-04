<?php

namespace Modules\Transport\App\Services;

use Modules\Transport\App\Models\TransportSchedules;

class TransportSchedulesService
{
    public function all()
    {
        return TransportSchedules::all();
    }

    public function find($id)
    {
        return TransportSchedules::findOrFail($id);
    }

    public function create(array $data)
    {
        return TransportSchedules::create($data);
    }

    public function update($id, array $data)
    {
        $schedule = TransportSchedules::findOrFail($id);
        $schedule->update($data);
        return $schedule;
    }

    public function delete($id)
    {
        $schedule = TransportSchedules::findOrFail($id);
        $schedule->delete();
        return true;
    }
}
