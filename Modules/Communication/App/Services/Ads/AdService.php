<?php

namespace Modules\Communication\App\Services\Ads;

use App\Helpers\FileHelper;
use App\Traits\PaginateTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Modules\Communication\App\Models\Ad;

class AdService
{
    use PaginateTrait;

    public function createAd(array $data): Ad
    {
        if (isset($data['attachment'])) {
            $data['attachment'] = FileHelper::uploade('ads', $data['attachment']);
        }

        return Ad::create($data);
    }

    public function updateAd(int $id, array $data): Ad
    {
        $ad = Ad::findOrFail($id);
        if (isset($data['attachment'])) {
            $data['attachment'] = FileHelper::update('ads', $data['attachment'], $ad->attachment);
        }


        $ad->update($data);
        return $ad;
    }

    public function deleteAd(int $id): void
    {
        $ad = Ad::findOrFail($id);

        if ($ad->attachment) {
            FileHelper::delete($ad->attachment);
        }

        $ad->delete();
    }


    public function getAllAds(int $perPage = null)
    {

        $query = Ad::whereDate('expire_date', '>=', now())->latest();

        return $this->paginate($query, $perPage);
    }

    public function getAdById(int $id): Ad
    {
        return Ad::findOrFail($id);
    }


    public function filterAdsByMonthYear(?int $month = null, ?int $year = null, int $perPage = null)
    {
        $month = $month ?? Carbon::now()->month;
        $year  = $year ?? Carbon::now()->year;

        $query = Ad::query()
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->latest();

        return $this->paginate($query, $perPage);
    }

    public function searchAds(string $searchTerm, int $perPage = null)
{
    $query = Ad::query()
        ->where('title', 'like', '%' . $searchTerm . '%')
        ->orWhere('description', 'like', '%' . $searchTerm . '%')
        ->latest();

    return $this->paginate($query, $perPage);
}
}
