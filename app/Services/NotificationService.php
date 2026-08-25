<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;
use App\Models\User;
use App\Models\Notification as NotificationModel;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected $messaging;

    public function __construct()
    {
        $jsonPath = storage_path('app/firebase/shop-5aee8-firebase-adminsdk.json');
        
        if (!file_exists($jsonPath)) {
            Log::error('ملف Firebase JSON غير موجود في المسار: ' . $jsonPath);
            throw new \Exception('ملف Firebase غير موجود');
        }

        $factory = (new Factory)->withServiceAccount($jsonPath);
        $this->messaging = $factory->createMessaging();
    }

    public function send(string $fcmToken, string $title, string $body, string $type = 'default', ?string $deepLink = null): array
    {
        $androidConfig = AndroidConfig::fromArray([
            'priority' => 'high',
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default',
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                'channel_id' => 'high_importance_channel',
            ],
        ]);

        $message = CloudMessage::withTarget('token', $fcmToken)
            ->withNotification(Notification::create($title, $body))
            ->withAndroidConfig($androidConfig)
            ->withData([
                'type' => $type,
                'deep_link' => $deepLink ?? '',
            ]);

        try {
            $this->messaging->send($message);
            return ['success' => true];
        } catch (\Throwable $e) {
            Log::error('فشل إرسال الإشعار', [
                'error' => $e->getMessage(),
                'fcm_token' => $fcmToken
            ]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function sendToUser(int $userId, array|string $title, array|string $body, string $type = 'default', ?string $deepLink = null): array
    {
        $user = User::find($userId);
        
        if (!$user) {
            return ['success' => false, 'message' => 'المستخدم غير موجود'];
        }

        $dbTitle = is_array($title) ? $title : ['ar' => $title, 'en' => $title];
        $dbBody = is_array($body) ? $body : ['ar' => $body, 'en' => $body];

        NotificationModel::create([
            'user_id' => $user->id,
            'title' => $dbTitle,
            'body' => $dbBody,
            'type' => $type,
        ]);

        $devices = $user->devices;
        
        if ($devices->isEmpty()) {
            return ['success' => false, 'message' => 'لا توجد أجهزة مسجلة'];
        }

        $lang = $user->lang ?? 'ar';
        $fcmTitle = is_array($title) ? ($title[$lang] ?? $title['ar'] ?? reset($title)) : $title;
        $fcmBody = is_array($body) ? ($body[$lang] ?? $body['ar'] ?? reset($body)) : $body;

        $results = [];
        $successCount = 0;
        
        foreach ($devices as $device) {
            $result = $this->send($device->fcm_token, $fcmTitle, $fcmBody, $type, $deepLink);
            $results[] = $result;
            if ($result['success']) {
                $successCount++;
            }
        }

        return [
            'success' => $successCount > 0,
            'total' => count($devices),
            'sent' => $successCount,
            'results' => $results
        ];
    }

    public function sendTestNotificationToUser(int $userId): array
    {
        return $this->sendToUser(
            $userId,
            ['ar' => 'اختيار', 'en' => 'Test'],
            ['ar' => 'تم تسجيل دفعة بقيمة 2000 ريال', 'en' => 'Payment of 2000 SAR recorded'],
            'payment'
        );
    }
}