<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SecretaryHomeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        // تحويل الحالة للعربي
        $statusMap = [
            'pending'   => 'معلق',
            'approved'  => 'تمت الموافقة',
            'rejected'  => 'مرفوض',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
        ];

        return [
            'today_registrations_count' => $this['today_registrations_count'],
            'pending_registrations_count' => $this['pending_registrations_count'],
            'student_year_records_count' => $this['student_year_records_count'],

            'last_student_record' => $this['last_student_record'] ? [
                'student_id' => $this['last_student_record']->student_id,
                'classroom' => $this['last_student_record']->classroom?->name,
                'section' => $this['last_student_record']->section?->name,
                'status' => $this['last_student_record']->status,
                'enrollment_date' => $this['last_student_record']->enrollment_date->format('Y-m-d'),
            ] : null,

            'registration_periods_count' => $this['registration_periods_count'],

            'active_registration_period' => $this['active_registration_period'] ? [
                'start_date' => $this['active_registration_period']->start_date->format('Y-m-d'),
                'end_date' => $this['active_registration_period']->end_date->format('Y-m-d'),
                'is_active' => $this['active_registration_period']->is_active,
            ] : null,

            'last_5_registrations_with_status' => collect($this['last_5_registrations_with_status'])->map(function ($item) use ($statusMap) {
                return [
                    'student_name' => $item['student_name'],
                    'classroom' => $item['classroom'],
                    'status' => $statusMap[$item['status']] ?? $item['status'],
                    'last_updated' => date('Y-m-d', strtotime($item['last_updated'])),
                ];
            }),

            'last_5_registrations_basic' => collect($this['last_5_registrations_basic'])->map(function ($item) {
                return [
                    'student_name' => $item['student_name'],
                    'classroom' => $item['classroom'],
                    'created_at' => date('Y-m-d', strtotime($item['created_at'])),
                ];
            }),

            'last_5_registrations' => collect($this['last_5_registrations'])->map(function ($item) {
                return [
                    'student_name' => $item['student_name'],
                    'classroom' => $item['classroom'],
                    'status' => $item['status'],
                    'last_updated' => date('Y-m-d', strtotime($item['last_updated'])),
                ];
            }),
        ];
    }

}
