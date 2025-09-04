<?php

namespace Modules\Examinations\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Examinations\App\Grades\GradeManager;

class CertificateController extends Controller
{
    public function generateCertificate(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'year_id' => 'required|exists:academic_years,id'
        ]);
        $manager = new GradeManager();
        $result = $manager->getCertificateData($data['student_id'], $data['year_id']);

        if (in_array($result['classroom_numeric_name'], [1, 2, 3, 4])) {
            $viewPath = 'examinations::certificates.ex_01';
        } elseif (in_array($result['classroom_numeric_name'], [5, 6])) {
            $viewPath = 'examinations::certificates.ex_02';
        } elseif (in_array($result['classroom_numeric_name'], [7, 8])) { 
            $viewPath = 'examinations::certificates.ex_03';
        } 

        //  return $result;
        $pdf = SnappyPdf::loadView(
            $viewPath,
            ['data' => $result]
        )->setPaper('a4', 'landscape')
        ;
        return $pdf->download("student_{$data['student_id']}_certificate.pdf");
    }
    public function generatePdf(Request $request)
    {
        return view('examinations::certificates.ex_01');
        $pdf = SnappyPdf::loadView(
            'examinations::certificates.ex_03'
        )->setPaper('a4', 'landscape');
        return $pdf->download("student_{$data['student_id']}_certificate.pdf");
    }
}
