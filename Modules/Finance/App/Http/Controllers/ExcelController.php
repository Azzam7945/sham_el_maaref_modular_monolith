<?php

namespace Modules\Finance\App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Finance\App\Exports\PurchaseInvoiceExport;
use Modules\Finance\App\Exports\StudentInvoicesExport;

class ExcelController extends Controller
{
    // ...

    /**
     * Export any table to Excel
     */
    public function exportTableToExcel(Request $request)
    {
        $tableNames = $request->input('tables');

        // تأكد أن user أرسل أسماء جداول
        if (!$tableNames) {
            return response()->json(['error' => 'يرجى إرسال أسماء الجداول باستخدام ?tables=table1,table2'], 400);
        }

        // دعم إدخال كـ string مفصول بفواصل أو كـ array
        if (is_string($tableNames)) {
            $tableNames = array_map('trim', explode(',', $tableNames));
        }

        if (!is_array($tableNames) || empty($tableNames)) {
            return response()->json(['error' => 'قائمة الجداول غير صالحة.'], 400);
        }

        // تعريف كلاس التصدير متعدد الشيتات
        $export = new class($tableNames) implements WithMultipleSheets {
            private $tableNames;

            public function __construct(array $tableNames)
            {
                $this->tableNames = $tableNames;
            }

            public function sheets(): array
            {
                $sheets = [];

                foreach ($this->tableNames as $table) {
                    if (!Schema::hasTable($table)) continue;

                    $data = DB::table($table)->get();

                    // تجاهل الجداول الفارغة
                    if ($data->isEmpty()) continue;

                    $arrayData = json_decode(json_encode($data), true);

                    $sheets[] = new class($arrayData, $table) implements FromArray, WithTitle {
                        private $rows;
                        private $title;

                        public function __construct(array $rows, string $title)
                        {
                            $this->rows = $rows;
                            $this->title = $title;
                        }

                        public function array(): array
                        {
                            return $this->rows;
                        }

                        public function title(): string
                        {
                            return $this->title;
                        }
                    };
                }

                return $sheets;
            }
        };

        $fileName = 'multiple_tables_export_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download($export, $fileName, ExcelFormat::XLSX);
    }

    public function exportStudentInvoices(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $classroomId = $request->input('classroom_id');
        $isPaid =  $request->input('is_paid');
        return Excel::download(
            new StudentInvoicesExport($fromDate, $toDate, $classroomId, $isPaid),
            'student_invoices.xlsx'
        );
    }

    public function exportPurchaseInvoices()
    {
        return Excel::download(new PurchaseInvoiceExport, 'purchase_invoices.xlsx');
    }
}
