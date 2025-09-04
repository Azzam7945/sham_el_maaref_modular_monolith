<?php

namespace Modules\Communication\App\Services\Notifications;

use BilalMardini\FirebaseNotification\Facades\FirebaseNotification;
use Illuminate\Support\Collection;
use Modules\Communication\App\Models\Notification;
use Modules\Communication\App\Models\UserNotification;
use Modules\Users\App\Models\User;

class NotificationService
{

    public function sendToUsers(string $title, string $body, Collection $users, array $data = []): void
    {
        // $notification = Notification::create([
        //     'title' => $title,
        //     'description' => $body,
        //     'is_general' => false,
        // ]);

        // foreach ($users as $user) {
        //     UserNotification::create([
        //         'notification_id' => $notification->id,
        //         'user_id' => $user->id,
        //     ]);
        // }

        if ($users->isNotEmpty()) {
          $result =  FirebaseNotification::setTitle($title)
                ->setBody($body)
                ->setUsers($users)
                ->setData($data)
                ->push();

        }

    }


    public function sendToUser(string $title, string $body, User $user, array $data = []): void
    {
        $this->sendToUsers($title, $body, collect([$user]), $data);
    }

    public function getNotifications(int $take, int $page)
    {
        $user = auth()->guard('sanctum')->user();
        $offset = $page * $take;

        if ($user) {
            $userNotificationIds = UserNotification::where('user_id', $user->id)
                ->pluck('notification_id');

            $query = Notification::where('is_general', 1)
                ->orWhereIn('id', $userNotificationIds);
        } else {
            $query = Notification::where('is_general', 1);
        }

        $count = $query->count();
        $notifications = $query->with('userNotifications')
            ->orderBy('id', 'desc')
            ->skip($offset)
            ->take($take)
            ->get();

        return [
            'notifications' => $notifications,
            'paginate' => [
                'current_page' => $page + 1,
                'per_page' => $take,
                'total_pages' => ceil($count / $take),
            ],
        ];
    }

}