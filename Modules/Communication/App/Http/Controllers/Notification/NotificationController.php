<?php

namespace Modules\Communication\App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Communication\App\Http\Resources\NotificationResources;
use Modules\Communication\App\Services\Notifications\NotificationService;

class NotificationController extends Controller
{

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function getNotifications(Request $request)
    {
        $take = (int) $request->take ;
        $page = (int) $request->page - 1;

        $data = $this->notificationService->getNotifications($take, $page);

        return $this->successResponse(__('data_retrieved'), [
            'notifications' => NotificationResources::collection($data['notifications']),
            'paginate' => $data['paginate'],
        ]);
    }

}
