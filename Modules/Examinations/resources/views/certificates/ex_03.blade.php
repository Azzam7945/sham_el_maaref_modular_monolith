<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>مرحلة التعليم الأساسي - الحلقة الثانية</title>
</head>

<body style="font-family:Tajawal, sans-serif; direction: rtl; text-align: right; padding: 0 10px;">
    @php
        $totalActualFirstTerm = isset($data['attendance']['first_term'], $data['absences']['term_1']['absent'])
            ? $data['attendance']['first_term'] - $data['absences']['term_1']['absent']
            : '--';
        $totalActualSecondTerm = isset($data['attendance']['second_term'], $data['absences']['term_2']['absent'])
            ? $data['attendance']['second_term'] - $data['absences']['term_2']['absent']
            : '--';
        use NumberToWords\NumberToWords;
        $numberToWords = new NumberToWords();
        $transformer = $numberToWords->getNumberTransformer('ar');
    @endphp
    @php
        $attendedFirst = is_numeric($totalActualFirstTerm) ? $totalActualFirstTerm : 0;
        $attendedSecond = is_numeric($totalActualSecondTerm) ? $totalActualSecondTerm : 0;
        $attended = $attendedFirst + $attendedSecond;
        $totalDays = is_numeric($data['attendance']['total'] ?? null) ? $data['attendance']['total'] : 0;
        $attendanceFirst = $data['attendance']['first_term'];
        $attendanceSecond = $data['attendance']['second_term'];
        $attendanceFirstPercentage = $attendanceFirst > 0 ? round(($attendedFirst / $attendanceFirst) * 100, 2) : '--';
        $attendanceSecondPercentage =
            $attendanceSecond > 0 ? round(($attendedSecond / $attendanceSecond) * 100, 2) : '--';
    @endphp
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
        <div class="" style="width: 48%; float:right">
            <h3>مديرية التريبة في محافظة : ريف دمشق</h3>
            <h3>مدرسة : شام المعارف الخاصة</h3>
            <h4>الرقم المتسلسل : ({{ $data['serial_number'] ?? '--' }}) اسم التلميذ: {{ $data['student_name'] ?? '--' }}
                الأب :
                {{ $data['father_name'] ?? '--' }} الأم :
                {{ $data['mother_name'] ?? '--' }}</h4>
            <h4>تاريخ الميلاد : {{ $data['birthday']['day'] ?? '--' }} / {{ $data['birthday']['month'] ?? '--' }} /
                {{ $data['birthday']['year'] ?? '--' }} م</h4>
            <table class="right-table" border="1"
                style="border-collapse: collapse; width:100%; text-align:center; font-size:10px; !important">
                <thead>
                    <tr>
                        <th rowspan="3" style="width:39%; padding:10px;">المواد الدراسية</th>
                        <th rowspan="3" style="width:5%; padding:0; vertical-align: middle; text-align: center;">
                            <svg width="20" height="100">
                                <text x="50%" y="50%" fill="#000" dominant-baseline="middle" text-anchor="middle"
                                    transform="rotate(-90 10 50)"
                                    style="font-size:10px; font-family: Tajawal, sans-serif;">
                                    الدرجة العظمى
                                </text>
                            </svg>
                        </th>
                        <th colspan="4" style="width:28%; padding:9px;">الفصل الدراسي الأول</th>
                        <th colspan="4" style="width:28%; padding:9px;">الفصل الدراسي الثاني</th>
                    </tr>
                    <tr>
                        <td style="padding: 9px;">درجة الأعمال</td>
                        <td style="padding: 9px;">درجة الإمتحان</td>
                        <td colspan="2" style="padding: 9px;">مجموع الدرجات للفصل الدراسي الأول</td>
                        <td style="padding: 9px;">درجة الأعمال</td>
                        <td style="padding: 9px;">درجة الإمتحان</td>
                        <td colspan="2" style="padding: 9px;">مجموع الدرجات للفصل الدراسي الثاني</td>
                    </tr>
                    <tr>
                        <td>٦٠٪</td>
                        <td>٤٠٪</td>
                        <td style="width:20px; padding:7px;">رقماً</td>
                        <td style="width:100px; padding:7px;">كتابةً</td>
                        <td>٦٠٪</td>
                        <td>٤٠٪</td>
                        <td style="width:20px; padding:7px;">رقماً</td>
                        <td style="width:100px; padding:7px;">كتابةً</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">التربية الدينية</td>
                        <td style="padding: 1px;">٢٠٠</td>
                        <td>{{ $data['religion']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['religion']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['religion']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['religion']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['religion']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['religion']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['religion']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['religion']['second_term']['total']['text'] ?? '--' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">اللغة العربية</td>
                        <td style="padding: 1px;">٦٠٠</td>
                        <td>{{ $data['arabic']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['arabic']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['arabic']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['arabic']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['arabic']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['arabic']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['arabic']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['arabic']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">اللغة الإنكليزية </td>
                        <td style="padding: 1px;">٤٠٠</td>
                        <td>{{ $data['foreign_language']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['foreign_language']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['foreign_language']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['foreign_language']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['foreign_language']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['foreign_language']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['foreign_language']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['foreign_language']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">اللغة الفرنسية </td>
                        <td style="padding: 1px;">٣٠٠</td>
                        <td>{{ $data['french']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['french']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['french']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['french']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['french']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['french']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['french']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['french']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">الدراسات الاجتماعية</td>
                        <td style="padding: 1px;">٦٠٠</td>
                        <td>{{ $data['social_studies']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['social_studies']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['social_studies']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['social_studies']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['social_studies']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['social_studies']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['social_studies']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['social_studies']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">الرياضيات</td>
                        <td style="padding: 1px;">٦٠٠</td>
                        <td>{{ $data['math']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['math']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['math']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['math']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['math']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['math']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['math']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">{{ $data['math']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">العلوم العامة </td>
                        <td style="padding: 1px;">٤٠٠</td>
                        <td>{{ $data['science_health']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['science_health']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['science_health']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['science_health']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['science_health']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['science_health']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['science_health']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['science_health']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">تكنولوجيا المعلومات والإتصالات</td>
                        <td style="padding: 1px;">١٠٠</td>
                        <td>{{ $data['it']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['it']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['it']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['it']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['it']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['it']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['it']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['it']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">التربية الموسيقية </td>
                        <td style="padding: 1px;">١٠٠</td>
                        <td>{{ $data['music']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['music']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['music']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['music']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['music']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['music']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['music']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['music']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">التربية الفنية البصرية والجمالية </td>
                        <td style="padding: 1px;">١٠٠</td>
                        <td>{{ $data['art']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['art']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['art']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['art']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['art']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['art']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['art']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['art']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">التربية البدنية و الرياضة </td>
                        <td style="padding: 1px;">١٠٠</td>
                        <td>{{ $data['physical_education']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['physical_education']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td>{{ $data['physical_education']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['physical_education']['first_term']['total']['text'] ?? '--' }}</td>
                        <td>{{ $data['physical_education']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['physical_education']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td>{{ $data['physical_education']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="font-size:10px;">
                            {{ $data['physical_education']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">المشروع</td>
                        <td style="padding: 4px;">100</td>
                        <td colspan="2" style="padding: 4px;">
                            {{ $data['project']['first_term']['total']['numeric'] ?? '--' }}</td>
                        <td style="padding: 4px;">{{ $data['project']['first_term']['total']['numeric'] ?? '--' }}</td>
                        <td style="padding: 4px;font-size:10px;">
                            {{ $data['project']['first_term']['total']['text'] ?? '--' }}</td>
                        <td colspan="2" style="padding: 4px;">
                            {{ $data['project']['second_term']['total']['numeric'] ?? '--' }}</td>
                        <td style="padding: 4px;">{{ $data['project']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="padding: 4px; font-size:10px;">
                            {{ $data['project']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr style="border-top:2px solid #000;">
                        <td style="padding:3px;font-weight:800;font-size:12px;">المجموع العام</td>
                        <td style="padding: 4px;">1100</td>
                        <td style="padding: 1px;">{{ $data['totals']['first_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td style="padding: 1px;">{{ $data['totals']['first_term']['exam']['numeric'] ?? '--' }}</td>
                        <td style="padding: 1px;">{{ $data['totals']['first_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="padding: 1px;font-size:10px;">
                            {{ $data['totals']['first_term']['total']['text'] ?? '--' }}</td>
                        <td style="padding: 1px;">{{ $data['totals']['second_term']['theory']['numeric'] ?? '--' }}
                        </td>
                        <td style="padding: 1px;">{{ $data['totals']['second_term']['exam']['numeric'] ?? '--' }}
                        </td>
                        <td style="padding: 1px;">{{ $data['totals']['second_term']['total']['numeric'] ?? '--' }}
                        </td>
                        <td style="padding: 1px;font-size:10px;">
                            {{ $data['totals']['second_term']['total']['text'] ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px;">السلوك</td>
                        <td style="padding: 4px;">100</td>
                        <td colspan="2" style="padding: 4px;">100</td>
                        <td style="padding: 4px;">100</td>
                        <td style="padding: 4px;">مئة</td>
                        <td colspan="2" style="padding: 4px;">100</td>
                        <td style="padding: 4px;">100</td>
                        <td style="padding: 4px;">مئة</td>
                    </tr>
                    <tr>
                        <td style="padding:5px;font-weight:800;font-size:15px;">المجموع النهائي</td>
                        <td style="padding: 4px;">1200</td>
                        <td style="padding: 1px;" colspan="8">
                            {{ $data['totals']['average_total']['numeric'] + 100 ?? '--' }}
                    </tr>
                </thead>
                <tbody style="font-weight:500;">
                    <tr>
                        <td style="padding: 25px;">ملاحظات مدير المدرسة</td>
                        <td colspan="9" style="padding: 1px;"></td>
                    </tr>
                    <tr>
                        <td style="padding: 25px;">ملاحظات ولي التلميذ</td>
                        <td colspan="9" style="padding: 1px;"></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="" style="width: 48%;float:left; ">
            <br>
            <br>
            <br>
            <br>
            <h4 style="margin-top:30px;">الصف :( {{ $data['classroom'] ?? '--' }} ) الشعبة :
                ({{ $data['section'] ?? '--' }})</h4>
            <h4>اللغة الأجنبية :( الإنكليزية ) الرقم في السجل العام : ( {{ $data['general_serial_number'] ?? '--' }} )
            </h4>
            <table border="1"
                style="border-collapse: collapse; width: 100%; text-align:center; font-size:10px; !important">
                <thead>
                    <tr>
                        <th rowspan="3" style="width:5%; padding:4px; vertical-align: middle; text-align: center;">
                            <svg width="20" height="100">
                                <text x="50%" y="50%" fill="#000" text-anchor="middle" dominant-baseline="middle"
                                    transform="rotate(-90 10 50)"
                                    style="font-size:8px; font-family: Tajawal, sans-serif;">
                                    مجموع درجات الفصلين
                                </text>
                            </svg>
                        </th>
                        <th colspan="2" rowspan="2" style="padding:10px;">(( محصلة الفصلين )) الدرجة النهائية
                        </th>
                        <th rowspan="2" style="padding:10px;">الدوام المدرسي</th>
                        <th rowspan="2" style="padding:10px;">الدوام الفعلي للطالب</th>
                        <th rowspan="2">دوام التلميذ</th>
                        <th colspan="2">الغياب</th>
                        <th rowspan="2">النسبة المئوية للدوام</th>
                    </tr>
                    <tr>
                        <th>مبرر</th>
                        <th>غير مبرر</th>
                    </tr>
                    <tr>
                        <th>رقماً</th>
                        <th>كتابةً</th>
                        <th style="font-size:10px;">الفصل الأول</th>
                        <th>{{ $data['attendance']['first_term'] ?? '--' }}</th>
                        <th>{{ $totalActualFirstTerm }}</th>
                        <th>{{ $data['absences']['term_1']['absent'] ?? '--' }}</th>
                        <th>{{ $data['absences']['term_2']['excused'] ?? '--' }}</th>
                        <th>{{ $attendanceFirstPercentage }}%</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; font-weight:500;">
                    @php
                        $avgReligion = ceil(
                            ($data['religion']['first_term']['total']['numeric'] +
                                $data['religion']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgReligionText = $transformer->toWords($avgReligion);
                        $avgArabic = ceil(
                            ($data['arabic']['first_term']['total']['numeric'] +
                                $data['arabic']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgArabicText = $transformer->toWords($avgArabic);
                        $avgForeignLanguage = ceil(
                            ($data['foreign_language']['first_term']['total']['numeric'] +
                                $data['foreign_language']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgForeignLanguageText = $transformer->toWords($avgForeignLanguage);
                        $avgFrench = ceil(
                            ($data['french']['first_term']['total']['numeric'] +
                                $data['french']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgFrenchText = $transformer->toWords($avgFrench);
                        $avgMath = ceil(
                            ($data['math']['first_term']['total']['numeric'] +
                                $data['math']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgMathText = $transformer->toWords($avgMath);
                        $avgSocialStudies = ceil(
                            ($data['social_studies']['first_term']['total']['numeric'] +
                                $data['social_studies']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgSocialStudiesText = $transformer->toWords($avgSocialStudies);
                        $avgScienceHealth = ceil(
                            ($data['science_health']['first_term']['total']['numeric'] +
                                $data['science_health']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgScienceHealthText = $transformer->toWords($avgScienceHealth);
                        $avgIt = ceil(
                            ($data['it']['first_term']['total']['numeric'] +
                                $data['it']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgItText = $transformer->toWords($avgIt);
                        $avgMusic = ceil(
                            ($data['music']['first_term']['total']['numeric'] +
                                $data['music']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgMusicText = $transformer->toWords($avgMusic);
                        $avgArt = ceil(
                            ($data['art']['first_term']['total']['numeric'] +
                                $data['art']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgArtText = $transformer->toWords($avgArt);
                        $avgPhysicalEducation = ceil(
                            ($data['physical_education']['first_term']['total']['numeric'] +
                                $data['physical_education']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgPhysicalEducationText = $transformer->toWords($avgPhysicalEducation);
                        $avgAgriculture = ceil(
                            ($data['agriculture']['first_term']['total']['numeric'] +
                                $data['agriculture']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgAgricultureText = $transformer->toWords($avgAgriculture);
                        $avgProject = ceil(
                            ($data['project']['first_term']['total']['numeric'] +
                                $data['project']['second_term']['total']['numeric']) /
                                2,
                        );
                        $avgProjectText = $transformer->toWords($avgProject);
                        $averageTotal = $data['totals']['average_total']['numeric'] + 100;
                        $averageTotalText = $transformer->toWords($averageTotal);
                    @endphp
                    <tr>
                        <td style="padding:3px;">
                            {{ $avgReligion }}
                        </td>
                        <td style="padding:3px;">
                            {{ $avgReligion }} </td>
                        <td style="padding:3px;">{{ $avgReligionText }}</td>
                        <td style="padding:3px;font-size:10px;">الفصل التاني</td>
                        <td style="padding:3px;">{{ $data['attendance']['second_term'] ?? '--' }}</td>
                        <td style="padding:3px;">{{ $totalActualSecondTerm }}</td>
                        <td style="padding:3px;">{{ $data['absences']['term_1']['absent'] ?? '--' }}</td>
                        <td style="padding:3px;">{{ $data['absences']['term_2']['excused'] ?? '--' }}</td>
                        <th>{{ $attendanceSecondPercentage }}%</th>
                    </tr>
                    <tr>
                        <td style="padding:1px;">{{ $avgArabic }}</td>
                        <td style="padding:1px;">{{ $avgArabic }}</td>
                        <td style="padding:1px;">{{ $avgArabicText }}</td>
                        <td style="padding:3px;">المجموع</td>
                        <td style="padding:1px;">{{ $totalDays }}</td>
                        <td style="padding:1px;">{{ $attended }}</td>
                        @php
                            $term1_absent = isset($data['absences']['term_1']['absent'])
                                ? $data['absences']['term_1']['absent']
                                : 0;
                            $term2_absent = isset($data['absences']['term_2']['absent'])
                                ? $data['absences']['term_2']['absent']
                                : 0;
                            $term1_excused = isset($data['absences']['term_1']['excused'])
                                ? $data['absences']['term_1']['excused']
                                : 0;
                            $term2_excused = isset($data['absences']['term_2']['excused'])
                                ? $data['absences']['term_2']['excused']
                                : 0;
                        @endphp
                        <td style="padding:1px;">{{ $term1_absent + $term2_absent }}</td>
                        <td style="padding:1px;">{{ $term1_excused + $term2_excused }}</td>
                        <th>
                            {{ (intval($attendanceFirstPercentage) + intval($attendanceSecondPercentage)) / 2 }}%</th>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgForeignLanguage }}</td>
                        <td style="padding:4px;">{{ $avgForeignLanguage }}</td>
                        <td style="padding:4px;">{{ $avgForeignLanguageText }}</td>
                        <td colspan="6" style="padding:4px;text-align:start;">التوجيهات التربوية للمعلم :</td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgFrench }}</td>
                        <td style="padding:4px;">{{ $avgFrench }}</td>
                        <td style="padding:4px;">{{ $avgFrenchText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgSocialStudies }}</td>
                        <td style="padding:4px;">{{ $avgSocialStudies }}</td>
                        <td style="padding:4px;">{{ $avgSocialStudiesText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgMath }}</td>
                        <td style="padding:4px;">{{ $avgMath }}</td>
                        <td style="padding:4px;">{{ $avgMathText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgScienceHealth }}</td>
                        <td style="padding:4px;">{{ $avgScienceHealth }}</td>
                        <td style="padding:4px;">{{ $avgScienceHealthText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgIt }}</td>
                        <td style="padding:4px;">{{ $avgIt }}</td>
                        <td style="padding:4px;">{{ $avgItText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgMusic }}</td>
                        <td style="padding:4px;">{{ $avgMusic }}</td>
                        <td style="padding:4px;">{{ $avgMusicText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgArt }}</td>
                        <td style="padding:4px;">{{ $avgArt }}</td>
                        <td style="padding:4px;">{{ $avgArtText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgPhysicalEducation }}</td>
                        <td style="padding:4px;">{{ $avgPhysicalEducation }}</td>
                        <td style="padding:4px;">{{ $avgPhysicalEducationText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $avgProject }}</td>
                        <td style="padding:4px;">{{ $avgProject }}</td>
                        <td style="padding:4px;">{{ $avgProjectText }}</td>
                        <td colspan="6" style="padding:3px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:4px;">{{ $averageTotal }}</td>
                        <td style="padding:4px;">{{ $averageTotal }}</td>
                        <td style="padding:4px;">{{ $averageTotalText }}</td>
                        <td colspan="6" style="padding:4px;"></td>
                    </tr>
                    <tr>
                        <td style="padding:3px;">100</td>
                        <td style="padding:3px;">100</td>
                        <td style="padding:3px;">مئة</td>
                        <td colspan="6" style="padding:3px;text-align:start;">اسم المعلم وتوقيعه:</td>
                    </tr>
                    <tr>
                        <td colspan="9" style="padding:3px;text-align:start;">نتيجة التلميذ :</td>
                    </tr>
                    <tr>
                        <td colspan="9" style="text-align: start;padding:10px;">نجاح إلى الصف :
                            <span style="margin-right:10rem;font-weight:700; ">
                                {{ $data['status'] == 'successful' ? 'ناجح' : '' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="9" style="padding:3px;text-align:start">رسوب في الصف :
                            {{ $data['status'] == 'faild' ? 'راسب' : '' }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6" style="text-align: start;padding:3px;border: none;">نقل إلى الصف :</td>
                        <td colspan="3"
                            style="text-align: start;padding:3px;border: none;border-left:1px solid #000 !important;">
                            لأنه معيد .</td>
                    </tr>
                    <tr style="border-top:1px solid #000;">
                        <td colspan="6" style="text-align: start;padding:3px;border:none;">نقل إلى الصف :</td>
                        <td colspan="4" style="text-align: start;padding:3px;border:none;"> لاستنفاد سنوات الرسوب .
                        </td>
                    </tr>
                    <tr style="border-top: 1px solid #000;">
                        <td colspan="3"
                            style="text-align: start; padding-bottom:15px;padding-right:10px; border:none;">اسم المدير
                            :</td>
                        <td colspan="3" style="text-align: start; padding-bottom:15px; border:none;">التوقيع :</td>
                        <td colspan="3"
                            style="text-align: start; padding-bottom:24px; border:none;border-left:1px solid #000 !important;">
                            الختم :</td>
                    </tr>
                    <tr>
                        <td style="padding:3px;" colspan="9">{{ $data['generate_date']['day'] ?? '--' }} /
                            {{ $data['generate_date']['month'] ?? '--' }} /
                            {{ $data['generate_date']['year'] ?? '--' }} م</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
