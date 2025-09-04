<?php

namespace Modules\Finance\App\Services;

use Modules\Finance\App\Models\StudentInvoice;

class InvoiceNumberService
{
    // public static function generate(string $type = 'installment'): string
    // {
    //     static $counter = [];

    //     $year = now()->year;

    //     $prefix = match ($type) {
    //         'registration' => 'REG',
    //         'installment'  => 'INST',
    //         'transport_installment' => 'TRINST',
    //         default        => 'INV',
    //     };

    //     // $count = StudentInvoice::where('type', $type)
    //     //     ->whereYear('created_at', $year)
    //     //     ->count() + 1;

    //     $key = $prefix . $year;

    //     $key = $prefix . $year;

    //     if (!isset($counter[$key])) { // ✅ الوصول للمتغير المحلي مباشرة
    //         $lastNumber = StudentInvoice::where('type', $type)
    //             ->whereYear('created_at', $year)
    //             ->max('id') ?? 0;

    //         $counter[$key] = $lastNumber + 1;
    //     }

    //     $number = $counter[$key]++;



    //     return sprintf('%s-%d-%04d', $prefix, $year, $number);
    // }


    // public static function generate(string $type = 'installment'): string
    // {
    //     static $counter = [];

    //     $year = now()->year;

    //     $prefix = match ($type) {
    //         'registration' => 'REG',
    //         'installment'  => 'INST',
    //         'transport_installment' => 'TRINST',
    //         default        => 'INV',
    //     };

    //     $key = $prefix . $year;

    //     if (!isset($counter[$key])) {
    //         // جلب آخر فاتورة من نفس النوع والسنة
    //         $lastInvoice = StudentInvoice::where('type', $type)
    //             ->whereYear('created_at', $year)
    //             ->orderByDesc('id')
    //             ->first();

    //         if ($lastInvoice) {
    //             // استخراج الرقم من شكل: PREFIX-YYYY-XXXX
    //             $parts = explode('-', $lastInvoice->invoice_number);
    //             $lastNumber = intval(end($parts));
    //         } else {
    //             $lastNumber = 0;
    //         }

    //         $counter[$key] = $lastNumber + 1;
    //     }

    //     $number = $counter[$key]++;

    //     return sprintf('%s-%d-%04d', $prefix, $year, $number);
    // }

    public static function generate(string $type = 'installment'): string
    {
        static $counter = [];

        $year = now()->year;

        $prefix = match ($type) {
            'registration' => 'REG',
            'installment'  => 'INST',
            'transport' => 'TRINST',
            default        => 'INV',
        };

        $count = StudentInvoice::where('type', $type)
            ->whereYear('created_at', $year)
            ->count() + 1;

        $key = $prefix . $year;

        $key = $prefix . $year;


        $number = $count++;



        return sprintf('%s-%d-%04d', $prefix, $year, $number);
    }

}
