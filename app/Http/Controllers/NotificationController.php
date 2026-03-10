<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controller for notifications.
 */
class NotificationController extends Controller
{
    /** @var NotificationService */
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Mark a notification as read.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function markRead(AppNotification $notification)
    {
        $this->notificationService->markAsRead($notification);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        $url = $notification->data['url'] ?? null;
        return redirect()->to($url ?? url()->previous());
    }

    /**
     * Mark all as read.
     */
    /**
     * @return JsonResponse|RedirectResponse
     */
    public function markAllRead()
    {
        $this->notificationService->markAllAsRead();

        return request()->expectsJson()
            ? response()->json(['success' => true])
            : redirect()->back();
    }
}
