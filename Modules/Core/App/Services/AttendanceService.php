<?php

namespace Modules\Core\App\Services;

use Carbon\Carbon;
use Modules\Core\App\Models\DailyQrCode;
use Modules\Core\App\Models\Attendance;

class AttendanceService
{


    // داخل AttendanceService

// public function handleCheckIn(string $code)
// {
//     $dailyQrCode = DailyQrCode::where('check_in_code', $code)->first();

//     if (!$dailyQrCode) {
//         return ['success' => false, 'message' => __('Invalid check-in code.')];
//     }

//     if (now()->greaterThan($dailyQrCode->valid_until)) {
//         return ['success' => false, 'message' => __('QR code has expired.')];
//     }

//     $user = auth()->user(); // أو حسب طريقة تسجيل الدخول عندك

//     $attendance = Attendance::firstOrCreate(
//         [
//             'user_id' => $user->id,
//             'date' => today(),
//         ]
//     );

//     if ($attendance->check_in_time) {
//         return ['success' => false, 'message' => __('You have already checked in.')];
//     }

//     $attendance->update([
//         'check_in_time' => now(),
//         'is_present' => true,
//     ]);

//     return ['success' => true];
// }

// public function handleCheckOut(string $code)
// {
//     $dailyQrCode = DailyQrCode::where('check_out_code', $code)->first();

//     if (!$dailyQrCode) {
//         return ['success' => false, 'message' => __('Invalid check-out code.')];
//     }

//     if (now()->greaterThan($dailyQrCode->valid_until)) {
//         return ['success' => false, 'message' => __('QR code has expired.')];
//     }

//     $user = auth()->user(); // أو حسب طريقة تسجيل الدخول عندك

//     $attendance = Attendance::where('user_id', $user->id)
//         ->where('date', today())
//         ->first();

//     if (!$attendance) {
//         return ['success' => false, 'message' => __('No check-in record found.')];
//     }

//     if ($attendance->check_out_time) {
//         return ['success' => false, 'message' => __('You have already checked out.')];
//     }

//     $attendance->update([
//         'check_out_time' => now(),
//     ]);

//     return ['success' => true];
// }

   
}
