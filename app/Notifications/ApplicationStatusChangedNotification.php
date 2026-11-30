<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $referenceNumber,
        public string $actionUrl,
        public string $status,
        public string $type = 'info'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'            => $this->title,
            'message'          => $this->message,
            'reference_number' => $this->referenceNumber,
            'action_url'       => $this->actionUrl,
            'status'           => $this->status,
            'type'             => $this->type,
            'created_at'       => now()->toIso8601String(),
        ];
    }
}
