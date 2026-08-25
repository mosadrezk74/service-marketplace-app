<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = Notification::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return api_success(NotificationResource::collection($notifications));
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);

        return api_success(['message' => 'تم تحديث حالة الإشعار']);
    }

    public function unreadCount(Request $request)
    {
        $count = Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->count();

        return api_success(['count' => $count]);
    }

    public function sendTest(Request $request)
    {
        try {
            $result = app(NotificationService::class)->sendTestNotificationToUser($request->user()->id);
            
            if (!$result['success']) {
                return api_error($result['message'] ?? 'فشل إرسال الإشعار', 400);
            }

            return api_success($result, 'تم إرسال الإشعار بنجاح');
        } catch (\Throwable $e) {
            return api_error('حدث خطأ: ' . $e->getMessage(), 500);
        }
    }
}