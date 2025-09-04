<?php

namespace App\Helpers;


class DayHelper
{

    public static function getDayName(int $dayNumber, $locale = 'en'): string
    {
        $days = self::getDaysArray();

        return $days[$locale][$dayNumber] ?? 'Invalid';
    }

    public static function getAllDays(string $locale = 'en'): array
    {
        $days = [
            0 => ['en' => 'Saturday',   'ar' => 'السبت'],
            1 => ['en' => 'Sunday',     'ar' => 'الأحد'],
            2 => ['en' => 'Monday',     'ar' => 'الاثنين'],
            3 => ['en' => 'Tuesday',    'ar' => 'الثلاثاء'],
            4 => ['en' => 'Wednesday',  'ar' => 'الأربعاء'],
            5 => ['en' => 'Thursday',   'ar' => 'الخميس'],
            6 => ['en' => 'Friday',     'ar' => 'الجمعة'],
        ];

        $filtered = array_filter($days, fn($key) => !in_array($key, [0, 6]), ARRAY_FILTER_USE_KEY);

        return collect($filtered)->mapWithKeys(function ($day, $index) use ($locale) {
            return [$index => $day[$locale] ?? $day['en']];
        })->toArray();
    }


    private static function getDaysArray(): array
    {
        return [
            'en' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'ar' => ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'],
        ];
    }
}
