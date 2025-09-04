<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

// class ItemStorageResource extends ResourceCollection
// {
//     public function toArray($request): array
//     {
//         $grouped = [];

//         foreach ($this->collection as $allocation) {
//             $roomId = $allocation->room->id;
//             $roomName = $allocation->room->name;
//             $shelfId = $allocation->shelf->id ?? null;
//             $shelfCode = $allocation->shelf->code ?? null;
//             $locationId = $allocation->location->id ?? null;
//             $locationCode = $allocation->location->code ?? null;

//             $variationOption = $allocation->variationOption
//                 ? [
//                     'id' => $allocation->variationOption->id,
//                     'name' => $allocation->variationOption->value,
//                     'variation_name' => $allocation->variationOption->itemVariation->name ?? null,
//                 ]
//                 : null;

//             if (!isset($grouped[$roomId])) {
//                 $grouped[$roomId] = [
//                     'room_id' => $roomId,
//                     'room_name' => $roomName,
//                     'total_quantity' => 0,
//                     'shelves' => [],
//                     'general_storage' => [],
//                 ];
//             }

//             // إجمالي الكمية للغرفة
//             $grouped[$roomId]['total_quantity'] += $allocation->quantity;

//             // إذا لم يوجد shelf ولا location: نجمعهم بشكل منفصل
//             if (is_null($shelfCode) && is_null($locationCode)) {
//                 $existing = collect($grouped[$roomId]['general_storage'])->first(function ($entry) use ($variationOption) {
//                     return ($entry['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null);
//                 });

//                 if ($existing) {
//                     foreach ($grouped[$roomId]['general_storage'] as &$entry) {
//                         if (($entry['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null)) {
//                             $entry['quantity'] += $allocation->quantity;
//                             break;
//                         }
//                     }
//                 } else {
//                     $grouped[$roomId]['general_storage'][] = [
//                         'variation_option' => $variationOption,
//                         'quantity' => $allocation->quantity,
//                     ];
//                 }

//                 continue; // نكمل الحلقة دون المرور بتجميع الرفوف
//             }

//             $shelfKey = $shelfId ?? '__no_shelf__';

//             if (!isset($grouped[$roomId]['shelves'][$shelfKey])) {
//                 $grouped[$roomId]['shelves'][$shelfKey] = [
//                     'shelf_id' => $shelfId,
//                     'shelf_code' => $shelfCode,
//                     'locations' => [],
//                 ];
//             }

//             $existing = collect($grouped[$roomId]['shelves'][$shelfKey]['locations'])->first(function ($loc) use ($locationCode, $variationOption) {
//                 return $loc['location_code'] === $locationCode &&
//                     ($loc['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null);
//             });

//             if ($existing) {
//                 $locations = &$grouped[$roomId]['shelves'][$shelfKey]['locations'];
//                 foreach ($locations as &$loc) {
//                     if (
//                         $loc['location_code'] === $locationCode &&
//                         ($loc['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null)
//                     ) {
//                         $loc['quantity'] += $allocation->quantity;
//                         break;
//                     }
//                 }
//             } else {
//                 $grouped[$roomName]['shelves'][$shelfKey]['locations'][] = [
//                     'location_id' => $locationId,
//                     'location_code' => $locationCode,
//                     'variation_option' => $variationOption,
//                     'quantity' => $allocation->quantity,
//                 ];
//             }
//         }

//         // تجميع البيانات النهائية
//         $result = [];
//         foreach ($grouped as $roomName => $roomData) {
//             $shelfList = [];

//             foreach ($roomData['shelves'] as $shelfData) {
//                 $shelfList[] = [
//                     'shelf_id' => $shelfData['shelf_id'],
//                     'shelf_code' => $shelfData['shelf_code'],
//                     'locations' => array_values($shelfData['locations']),
//                 ];
//             }

//             $roomEntry = [
//                 'room_id' => $roomData['room_id'],
//                 'room_name' => $roomName,
//                 'total_quantity' => $roomData['total_quantity'],
//                 'shelves' => $shelfList, // ✅ دائمًا تظهر


//             ];

//             if (!empty($shelfList)) {
//                 $roomEntry['shelves'] = $shelfList;
//             }

//             if (!empty($roomData['general_storage'])) {
//                 $roomEntry['general_storage'] = array_values($roomData['general_storage']);
//             }

//             $result[] = $roomEntry;
//         }

//         return $result;
//     }
// }

class ItemStorageResource extends ResourceCollection
{

public function toArray($request): array
{
    $grouped = [];

    foreach ($this->collection as $allocation) {
        $roomId = $allocation->room->id;
        $roomName = $allocation->room->name;
        $shelfId = $allocation->shelf->id ?? null;
        $shelfCode = $allocation->shelf->code ?? null;
        $locationId = $allocation->location->id ?? null;
        $locationCode = $allocation->location->code ?? null;

        $variationOption = $allocation->variationOption
            ? [
                'id' => $allocation->variationOption->id,
                'name' => $allocation->variationOption->value,
                'variation_name' => $allocation->variationOption->itemVariation->name ?? null,
            ]
            : null;

        if (!isset($grouped[$roomId])) {
            $grouped[$roomId] = [
                'room_id' => $roomId,
                'room_name' => $roomName,
                'total_quantity' => 0,
                'shelves' => [],
                'general_storage' => [],
            ];
        }

        $grouped[$roomId]['total_quantity'] += $allocation->quantity;

        if (is_null($shelfCode) && is_null($locationCode)) {
            $existing = collect($grouped[$roomId]['general_storage'])->first(function ($entry) use ($variationOption) {
                return ($entry['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null);
            });

            if ($existing) {
                foreach ($grouped[$roomId]['general_storage'] as &$entry) {
                    if (($entry['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null)) {
                        $entry['quantity'] += $allocation->quantity;
                        break;
                    }
                }
            } else {
                $grouped[$roomId]['general_storage'][] = [
                    'variation_option' => $variationOption,
                    'quantity' => $allocation->quantity,
                ];
            }

            continue;
        }

        $shelfKey = $shelfId ?? '__no_shelf__';

        if (!isset($grouped[$roomId]['shelves'][$shelfKey])) {
            $grouped[$roomId]['shelves'][$shelfKey] = [
                'shelf_id' => $shelfId,
                'shelf_code' => $shelfCode,
                'locations' => [],
            ];
        }

        $existing = collect($grouped[$roomId]['shelves'][$shelfKey]['locations'])->first(function ($loc) use ($locationCode, $variationOption) {
            return $loc['location_code'] === $locationCode &&
                ($loc['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null);
        });

        if ($existing) {
            $locations = &$grouped[$roomId]['shelves'][$shelfKey]['locations'];
            foreach ($locations as &$loc) {
                if (
                    $loc['location_code'] === $locationCode &&
                    ($loc['variation_option']['id'] ?? null) === ($variationOption['id'] ?? null)
                ) {
                    $loc['quantity'] += $allocation->quantity;
                    break;
                }
            }
        } else {
            $grouped[$roomId]['shelves'][$shelfKey]['locations'][] = [
                'location_id' => $locationId,
                'location_code' => $locationCode,
                'variation_option' => $variationOption,
                'quantity' => $allocation->quantity,
            ];
        }
    }

    // تجميع البيانات النهائية
    $result = [];
    foreach ($grouped as $roomData) {
        $shelfList = [];

        foreach ($roomData['shelves'] as $shelfData) {
            $shelfList[] = [
                'shelf_id' => $shelfData['shelf_id'],
                'shelf_code' => $shelfData['shelf_code'],
                'locations' => array_values($shelfData['locations']),
            ];
        }

        $roomEntry = [
            'room_id' => $roomData['room_id'],
            'room_name' => $roomData['room_name'],
            'total_quantity' => $roomData['total_quantity'],
            'shelves' => $shelfList,
        ];

        if (!empty($roomData['general_storage'])) {
            $roomEntry['general_storage'] = array_values($roomData['general_storage']);
        }

        $result[] = $roomEntry;
    }

    return $result;
}
}