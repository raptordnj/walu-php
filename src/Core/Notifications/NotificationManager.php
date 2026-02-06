<?php

declare(strict_types=1);

namespace Walu\Core\Notifications;

use Illuminate\Contracts\Notifications\Dispatcher as DispatcherContract;
use Walu\Core\Logger;

final class NotificationManager implements DispatcherContract
{
    public function __construct(private Logger $logger)
    {
    }

    public function send($notifiables, $notification): void
    {
        $this->deliver($notifiables, $notification);
    }

    public function sendNow($notifiables, $notification, ?array $channels = null): void
    {
        $this->deliver($notifiables, $notification, $channels);
    }

    private function deliver($notifiables, $notification, ?array $channels = null): void
    {
        $items = is_array($notifiables) ? $notifiables : [$notifiables];

        foreach ($items as $notifiable) {
            if (is_object($notifiable) && method_exists($notifiable, 'notify')) {
                $notifiable->notify($notification);
                continue;
            }

            $payload = [
                'notifiable' => is_object($notifiable) ? $notifiable::class : $notifiable,
                'notification' => is_object($notification) ? $notification::class : $notification,
                'channels' => $channels,
            ];

            if (is_object($notification) && method_exists($notification, 'toArray')) {
                $payload['data'] = $notification->toArray($notifiable);
            }

            $this->logger->info('Notification sent', $payload);
        }
    }
}
