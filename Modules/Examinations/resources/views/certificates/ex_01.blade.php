<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>مرحلة التعليم الأساسي - الحلقة الأولى</title>


</head>

<body style="font-family: Tajawal, sans-serif; direction: rtl; text-align: right; padding: 0 40px;">
    <table style="width: 100%; border-collapse: collapse;margin-top:10px;">
        <tr>
            <td style="vertical-align: top; width: 33%; padding: 5px;">
                <h1 style="margin: 0; padding: 0;">الجمهورية العربية السورية</h1>
                <h3 style="margin: 0; padding: 0;margin-right:120px;margin-top:5px">وزارة التربية</h3>
            </td>
            <td style="vertical-align: top; width: 33%; text-align: center; padding: 5px;">
                <h1 style="margin: 0; padding: 0;">مرحلة التعليم الأساسي</h1>
                <h2 style="margin: 0; padding: 0;margin-top:5px">الحلقة الأولى الصف /
                    {{ $data['classroom_numeric_name'] ?? '--' }}</h2>
            </td>
            <td style="vertical-align: top; width: 33%; text-align: left; padding: 5px;">
                <h3 style="margin: 0; padding: 0;">
                    العام الدراسي
                    <span style="margin-right: 50px;"></span>
                    {{ $data['year_name']['start'] ?? '--' }} / {{ $data['year_name']['end'] ?? '--' }}
                    <span style="margin-left: 50px;"></span>
                </h3>
            </td>
        </tr>
    </table>
    <div class="container-tables" style="margin-top: 5px;">
        <!-- الجدول الأيمن -->
        <div class="" style="width: 45%; float:right">
            <h3>مديرية التريبة في محافظة : ريف دمشق</h3>
            <h3>مدرسة : شام المعارف الخاصة</h3>
            <h5>الرقم المتسلسل : ({{ $data['serial_number'] ?? '--' }}) اسم التلميذ: {{ $data['student_name'] ?? '--' }}
                الأب :
                {{ $data['father_name'] ?? '--' }} الأم :
                {{ $data['mother_name'] ?? '--' }}</h5>
            <h4>تاريخ الميلاد : {{ $data['birthday']['day'] ?? '--' }} / {{ $data['birthday']['month'] ?? '--' }} /
                {{ $data['birthday']['year'] ?? '--' }} م</h4>
            <table border="1" style="
                  border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #3d3b3b;color:#fff;text-align:center;font-size:10px;">
                        <th style="width:55%;padding:15px;">المواد الدراسية</th>
                        <th style="width:15%;padding:15px;">تقديرات الفصل الأول</th>
                        <th style="width:15%;padding:15px;">تقديرات الفصل الثاني</th>
                        <th style="width:15%;padding:15px;">التقدير النهائي</th>
                    </tr>
                </thead>
                <tbody style="text-align:center;font-weight:500;">
                    <tr>
                        <td style="padding:5px;">التربية الدينية</td>
                        <td style="padding:5px;">{{ $data['religion']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['religion']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['religion']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">اللغة العربية </td>
                        <td style="padding:5px;">{{ $data['arabic']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['arabic']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['arabic']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">اللغة الأجنبية</td>
                        <td style="padding:5px;">{{ $data['foreign_language']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['foreign_language']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['foreign_language']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">الرياضيات</td>
                        <td style="padding:5px;">{{ $data['math']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['math']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['math']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">الدراسات الإجتماعية</td>
                        <td style="padding:5px;">{{ $data['social_studies']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['social_studies']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['social_studies']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">العلوم والتربية الصحية</td>
                        <td style="padding:5px;">{{ $data['science_health']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['science_health']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['science_health']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">التربية الموسيقية</td>
                        <td style="padding:5px;">{{ $data['music']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['music']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['music']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">التربية الفنية البصرية والجمالية</td>
                        <td style="padding:5px;">{{ $data['art']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['art']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['art']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">التربية البدنية و الرياضة</td>
                        <td style="padding:5px;">{{ $data['physical_education']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['physical_education']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['physical_education']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">التربية الزراعية</td>
                        <td style="padding:5px;">{{ $data['agriculture']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['agriculture']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['agriculture']['total'] ?? '--' }}</td>
                    </tr>
                    <tr style="border-bottom: 2px solid #000;">
                        <td style="padding:5px;">المشروع</td>
                        <td style="padding:5px;">{{ $data['project']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['project']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['project']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">السلوك</td>
                        <td style="padding:5px;">{{ $data['behavior']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['behavior']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['behavior']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">النشاط المدرسي والطلائع</td>
                        <td style="padding:5px;">{{ $data['school_activity']['first_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['school_activity']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['school_activity']['total'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">ملاحظات مدير المدرسة</td>
                        <td style="padding:5px;" colspan="3"></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">ملاحظات ولي التلميذ</td>
                        <td style="padding:5px;" colspan="3"></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="" style="width: 45%;float:left; ">
            <br>
            <br>
            <br>
            <br>
            <h4 style="margin-top:30px;">الصف :( {{ $data['classroom'] ?? '--' }} ) الشعبة :
                ({{ $data['section'] ?? '--' }})</h4>
            <h4>اللغة الأجنبية :( الإنكليزية ) الرقم في السجل العام : ( {{ $data['general_serial_number'] ?? '--' }} )
            </h4>
            <table border="1" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr style="background-color: #3d3b3b;color:#fff;text-align:center;font-size:10px;">
                        <th colspan="5" style="padding:5px;">جدول دوام التلميذ</th>
                        <th colspan="2" style="padding:5px;">التوجيهات التربوية للمعلم</th>
                    </tr>
                </thead>
                <tbody style="text-align:center;font-weight:500;">
                    <tr>
                        <td rowspan="2" style="padding:5px;">الدوام المدرسي</td>
                        <td rowspan="2" style="padding:5px;">الدوام الفعلي</td>
                        <td rowspan="2" style="padding:5px;">دوام التلميذ</td>
                        <td colspan="2" style="padding:5px;">الغياب</td>
                        <td colspan="2" style="padding:5px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">مبرر</td>
                        <td style="padding:5px;">غير مبرر</td>
                        <td colspan="2" style="padding:5px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:5px;">الفصل الأول</td>
                        <td style="padding:5px;">{{ $data['attendance']['first_term'] ?? '--' }}</td>
                        @php
                            $totalActualFirstTerm = isset(
                                $data['attendance']['first_term'],
                                $data['absences']['term_1']['absent'],
                            )
                                ? $data['attendance']['first_term'] - $data['absences']['term_1']['absent']
                                : '--';
                        @endphp
                        <td style="padding:5px;">{{ $totalActualFirstTerm }}</td>
                        <td style="padding:5px;">{{ $data['absences']['term_1']['absent'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['absences']['term_1']['excused'] ?? '--' }}</td>
                        <td style="padding:5px;"></td>
                    </tr>
                    @php
                        $totalActualSecondTerm = isset(
                            $data['attendance']['second_term'],
                            $data['absences']['term_2']['absent'],
                        )
                            ? $data['attendance']['second_term'] - $data['absences']['term_2']['absent']
                            : '--';
                    @endphp

                    <tr>

                        <td style="padding:5px;">الفصل الثاني</td>
                        <td style="padding:5px;">{{ $data['attendance']['second_term'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $totalActualSecondTerm }}</td>

                        <td style="padding:5px;">{{ $data['absences']['term_2']['absent'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['absences']['term_2']['excused'] ?? '--' }}</td>
                        <td style="padding:5px;"></td>
                    </tr>
                    @php
                        $attendedFirst = is_numeric($totalActualFirstTerm) ? $totalActualFirstTerm : 0;
                        $attendedSecond = is_numeric($totalActualSecondTerm) ? $totalActualSecondTerm : 0;

                        $attended = $attendedFirst + $attendedSecond;
                        $totalDays = is_numeric($data['attendance']['total'] ?? null)
                            ? $data['attendance']['total']
                            : 0;

                        $attendancePercentage = $totalDays > 0 ? round(($attended / $totalDays) * 100, 2) : '--';
                    @endphp

                    <tr>
                        <td style="padding:5px;">المجموع</td>
                        <td style="padding:5px;">{{ $totalDays }}</td>
                        <td style="padding:5px;">{{ $attended }}</td>
                        <td style="padding:5px;">{{ $data['absences']['total']['absent'] ?? '--' }}</td>
                        <td style="padding:5px;">{{ $data['absences']['total']['excused'] ?? '--' }}</td>
                        <td style="padding:5px;"></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding:5px;">النسبة المئوية للدوام</td>
                        <td colspan="3" style="padding:5px;">{{ $attendancePercentage }}%</td>
                        <td style="padding: 40px;"></td>
                    </tr>
                    <tr style="background-color: #3d3b3b;color:#fff;">
                        <td colspan="7" style="padding:20px;">نتيجة التلميذ</td>
                    </tr>
                    <tr>
                        <td colspan="7" style="text-align: start;padding:5px;">نجاح إلى الصف :
                            <span style="margin-right:10rem;font-weight:700; ">
                                {{ $data['status'] == 'successful' ? 'ناجح' : '' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7" style="text-align: start;padding:5px;">رسوب إلى الصف :
                            {{ $data['status'] == 'faild' ? 'راسب' : '' }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #000;">
                        <td colspan="3" style="text-align: start;padding:5px;border: none;">نقل إلى الصف :</td>
                        <td colspan="4" style="text-align: start;padding:5px;border: none;"> لأنه معيد .</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: start;padding:5px;border:none;">نقل إلى الصف :</td>
                        <td colspan="4" style="text-align: start;padding:5px;border:none;"> لاستنفاد سنوات الرسوب
                            .</td>
                    </tr>
                    <tr style="border-top: 1px solid #000;">
                        <td colspan="3"
                            style="text-align: start; padding-bottom:40px;padding-right:10px; border:none;">اسم المدير
                            : {{ $data['school_manager']['first_name'] . ' ' . $data['school_manager']['last_name'] }}
                        </td>
                        <td colspan="2" style="text-align: start; padding-bottom:40px; border:none;">التوقيع :</td>
                        <td colspan="2" style="text-align: start; padding-bottom:40px; border:none;">الختم :</td>
                    </tr>
                    <tr>
                        <td colspan="7" style="border:none;">{{ $data['generate_date']['day'] ?? '--' }} /
                            {{ $data['generate_date']['month'] ?? '--' }} /
                            {{ $data['generate_date']['year'] ?? '--' }} م</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
