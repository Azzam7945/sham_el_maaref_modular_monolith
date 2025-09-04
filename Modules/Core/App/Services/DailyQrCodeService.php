<?php

namespace Modules\Core\App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Modules\Core\App\Models\DailyQrCode;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Modules\Core\App\Models\Status;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DailyQrCodeService
{


    public function findById(int $id): ?DailyQrCode
    {
        $dailyQrCode = DailyQrCode::with('status')->find($id);

        return $dailyQrCode;
    }




    public function generatePdf()
    {


        $existingQrCode = DailyQrCode::whereDate('date', now()->toDateString())->first();

        if ($existingQrCode) {
            // إذا موجود بالفعل، امنع الإنشاء وارمي استثناء أو أعد رسالة مناسبة
            abort(400, 'QR code has already been generated for today.');
        }
        $unifiedCode = 'attendance-' . uniqid();


        $qrCode = QrCode::size(300)->generate(url("api/submit-attendance/?code=$unifiedCode"));


        $qrBase64 = base64_encode($qrCode);


        $dailyQrCode = DailyQrCode::create([
            'code' => htmlspecialchars($unifiedCode), // عدّل اسم العمود إذا كنت تستخدم قاعدة بيانات جديدة
            'date' => now()->toDateString(),
            'valid_until' => Carbon::now()->addHours(24),
            'status_id' => Status::where('title', 'approved')->first()->id,
        ]);

        $html = '
            <html>
                <body style="text-align: center; margin-top: 100px;">
                    <h2>Daily Check-In and Check-Out QR Code</h2>
                    <h2>مرحبا</h2>
                    <div>
                        <p><strong>Scan to Check-In or Check-Out:</strong></p>
                         <img src="data:image/png;base64,' . $qrBase64 . '" alt="Unified QR Code" style="width:300px; height:300px;" />

                    </div>
                </body>
            </html>
        ';

        $pdf = Pdf::loadHTML($html);

        return $pdf->download('daily-checkin-checkout-qr-codes.pdf', ['Content-Type' => 'application/pdf']);
    }
}
