<?php

namespace App\Filament\Resources\PushNotificationResource\Pages;

use App\Filament\Resources\PushNotificationResource;
use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Pages\CreateRecord;

class CreatePushNotification extends CreateRecord
{
    protected static string $resource = PushNotificationResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $notificationService = app(NotificationService::class);

        $title = [
            'ar' => $data['title_ar'] ?? '',
            'en' => $data['title_en'] ?? '',
        ];
        $body = [
            'ar' => $data['body_ar'] ?? '',
            'en' => $data['body_en'] ?? '',
        ];

        $sentCount = 0;
        $failedCount = 0;
        $recipientId = $data['recipient'] ?? null;
        $firstNotification = null;

        if ($recipientId === 'all') {
            $users = User::whereHas('devices')->get();

            foreach ($users as $user) {
                try {
                    $result = $notificationService->sendToUser(
                        $user->id,
                        $title,
                        $body,
                        'AdminPushNotification'
                    );

                    if ($result['success']) {
                        $sentCount += $result['sent'] ?? 1;
                    } else {
                        $failedCount++;
                    }
                } catch (\Throwable $e) {
                    $failedCount++;
                }
            }

            $firstNotification = Notification::where('type', 'AdminPushNotification')
                ->latest()
                ->first();

        } else {
            try {
                $result = $notificationService->sendToUser(
                    (int) $recipientId,
                    $title,
                    $body,
                    'AdminPushNotification'
                );

                if ($result['success']) {
                    $sentCount = $result['sent'] ?? 1;
                } else {
                    $failedCount = 1;
                }

                $firstNotification = Notification::where('type', 'AdminPushNotification')
                    ->where('user_id', $recipientId)
                    ->latest()
                    ->first();

            } catch (\Throwable $e) {
                $failedCount = 1;
            }
        }

        FilamentNotification::make()
            ->title(__('push_notification.notification_sent'))
            ->body(__('push_notification.notification_sent_details', [
                'sent' => $sentCount,
                'failed' => $failedCount,
            ]))
            ->success()
            ->send();

        if (!$firstNotification) {
            $firstNotification = Notification::create([
                'user_id' => $recipientId === 'all' ? User::first()->id : $recipientId,
                'title' => $title,
                'body' => $body,
                'type' => 'AdminPushNotification',
            ]);
        }

        return $firstNotification;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
