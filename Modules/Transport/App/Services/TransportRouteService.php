<?php
namespace Modules\Transport\App\Services;

use Modules\Transport\App\Models\TransportRoute;
use Modules\Academics\App\Models\AcademicYear;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Transport\App\Models\Vehicles;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Modules\Finance\App\Models\Installment;
use Modules\Finance\App\Models\InstallmentPlan;
use Modules\Users\App\Models\RegistrationPeriod;

class TransportRouteService
{
    public function all(array $filters = [])
    {
        $query = TransportRoute::query();

        if (isset($filters['academic_year_id'])) {
            $query->where('academic_year_id', $filters['academic_year_id']);
        }

        return $query->get();
    }

    public function find($id)
    {
        $user = Auth::user();
        return TransportRoute::findOrFail($id);
    }

    public function create(array $data)
    {

        $user = Auth::user();
        $activeYear = AcademicYear::where('is_active', true)->first();

        if (!$activeYear) {
            throw new ModelNotFoundException('لا يوجد سنة دراسية مفعّلة حالياً.');
        }

        $data['academic_year_id'] = $activeYear->id;

        $route = TransportRoute::create($data);

        // إذا تم تمرير مبلغ إجمالي لإنشاء خطة أقساط
        if (!empty($data['total_amount'])) {
            $totalAmount = $data['total_amount'];

            // إنشاء خطة أقساط مرتبطة بخط النقل
            $plan = InstallmentPlan::create([
                'transport_route_id' => $route->id,
                'academic_year_id' => $activeYear->id,
                'total_amount' => $totalAmount,
            ]);

            // تقسيم المبلغ إلى قسطين متساويين
            $halfAmount = $totalAmount / 2;

            Installment::create([
                'installment_plan_id' => $plan->id,
                'title' => 'الدفعة الأولى للنقل',
                'amount' => $halfAmount,
                'due_date' => now()->addDays(30), // مثال: القسط الأول بعد أسبوع
            ]);

            Installment::create([
                'installment_plan_id' => $plan->id,
                'title' => 'الدفعة الثانية للنقل',
                'amount' => $halfAmount,
                'due_date' => now()->addDays(60), // مثال: القسط الثاني بعد شهر
            ]);
        }

        return $route;
}

    public function update($id, array $data)
    {
        $user = Auth::user();
        $route = TransportRoute::findOrFail($id);

        $activeYear = AcademicYear::where('is_active', true)->first();

        if (!$activeYear) {
            throw new ModelNotFoundException('لا يوجد سنة دراسية مفعّلة حالياً.');
        }


        $registrationPeriod = RegistrationPeriod::where('academic_year_id', $activeYear->id)
        ->where('is_active', true)
        ->first();


        $data['academic_year_id'] = $activeYear->id;

        $route->update($data);

        if (!empty($data['total_amount'])) {

            if ($registrationPeriod && $registrationPeriod->start_date->isPast()) {
                throw ValidationException::withMessages([
                    'registration_period' => 'لا يمكن تعديل خط النقل أو خطة الأقساط بعد بداية فترة التسجيل.'
                ]);
            }

            $totalAmount = $data['total_amount'];

            // البحث عن خطة أقساط سابقة لنفس الخط والسنة
            $plan = InstallmentPlan::where('transport_route_id', $route->id)
                ->where('academic_year_id', $activeYear->id)
                ->first();




            if (!$plan) {
                // إنشاء خطة جديدة إذا لم تكن موجودة
                $plan = InstallmentPlan::create([
                    'transport_route_id' => $route->id,
                    'academic_year_id'   => $activeYear->id,
                    'total_amount'       => $totalAmount,
                ]);
            } else {
                // تحديث الخطة الحالية
                $plan->update(['total_amount' => $totalAmount]);

                // حذف الأقساط القديمة وإعادة إنشائها
                $plan->installments()->delete();
            }

            // تقسيم المبلغ إلى قسطين متساويين
            $halfAmount = $totalAmount / 2;

            Installment::create([
                'installment_plan_id' => $plan->id,
                'title' => 'الدفعة الأولى للنقل',
                'amount' => $halfAmount,
                'due_date' => now()->addDays(7), // مثال: بعد أسبوع
            ]);

            Installment::create([
                'installment_plan_id' => $plan->id,
                'title' => 'الدفعة الثانية للنقل',
                'amount' => $halfAmount,
                'due_date' => now()->addDays(30), // مثال: بعد شهر
            ]);
        }

        return $route;
    }


public function toggleActive($id)
{

    $user = Auth::user();
    $route = TransportRoute::findOrFail($id);

    $activePeriod = RegistrationPeriod::where('academic_year_id', $route->academic_year_id)
        ->where('is_active', true)
        ->whereDate('end_date', '>=', now())
        ->exists();

    if (!$activePeriod) {
        throw new \Exception("لا يمكن تغيير حالة الخط إلا خلال فترة التسجيل النشطة.");
    }

    if ($route->is_active) {
        $activeVehicles = Vehicles::where('transport_route_id', $route->id)
                                   ->where('is_active', true)
                                   ->exists();

        if ($activeVehicles) {
            throw new \Exception("لا يمكن إلغاء تفعيل هذا الخط لأنه يحتوي على مركبات نشطة. يرجى تعطيل أو نقل المركبات أولاً.");
        }
    }

    $route->update([
        'is_active' => !$route->is_active
    ]);

    return $route;
}


    public function getByStatus(bool $isActive)
    {
        $user = Auth::user();
        return TransportRoute::where('is_active', $isActive)->get();
    }
}
