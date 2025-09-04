<?php

namespace Modules\Core\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Core\App\Http\Requests\DailyQrCodeRequest;
use Modules\Core\App\Http\Resources\DailyQrCodeResource;
use Modules\Core\App\Services\DailyQrCodeService;
use Modules\Core\App\Services\DailyQrCodePdfService;

class DailyQrCodeController extends Controller
{
    public function __construct(
        protected DailyQrCodeService $dailyQrCodeService
    ) {}


    public function downloadPdf()
    {
    try{
        $pdfContent = $this->dailyQrCodeService->generatePdf();

        return $pdfContent;
    }catch (\Exception $e) {
        return $this->errorResponse(
            $e->getMessage()
        );
    }

    }
}
