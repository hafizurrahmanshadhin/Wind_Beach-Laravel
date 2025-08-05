<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AlertNotification extends Notification {
    use Queueable;

    protected $title;
    protected $body;

    /**
     * Create a new notification instance.
     */
    public function __construct($title, $body) {
        $this->title = $title;
        $this->body  = $body;
    }

    /**
     * Determine which channels this notification will be delivered on.
     */
    public function via($notifiable) {
        // Store in database if you like, or skip if not needed
        return ['database'];
    }

    /**
     * Data stored in the database notifications table (optional).
     */
    public function toArray($notifiable) {
        return [
            'title' => $this->title,
            'body'  => $this->body,
        ];
    }

    /**
     * Data used for push notification
     */
    public function toPushNotification($notifiable) {
        return [
            'title' => $this->title,
            'body'  => $this->body,
        ];
    }
}
