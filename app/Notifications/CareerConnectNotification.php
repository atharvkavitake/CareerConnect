<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CareerConnectNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $category = 'general',
        public ?string $actionUrl = null,
        public array $meta = [],
        public bool $sendMail = false
    ) {
    }

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if ($this->sendMail && ! empty($notifiable->email)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('CareerConnect: ' . $this->title)
            ->greeting('Hello ' . ($notifiable->name ?? 'User') . ',')
            ->line($this->message);

        if ($this->actionUrl) {
            $mail->action('View Details', url($this->actionUrl));
        }

        return $mail->line('Thank you for using CareerConnect.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'category' => $this->category,
            'action_url' => $this->actionUrl,
            'meta' => $this->meta,
        ];
    }
}
