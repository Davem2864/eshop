<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class StatusNotification extends Notification
{
    use Queueable;

    private $details;

    /**
     * Create a new notification instance.
     *
     * @param  array  $details
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        // Toujours stocker en base
        $channels = ['database'];

        // Ajouter broadcast seulement si la connexion pusher est configurée
        $broadcastingDriver = config('broadcasting.default');
        $pusherConfig = config('broadcasting.connections.pusher', []);

        $pusherKey = $pusherConfig['key'] ?? null;
        $pusherSecret = $pusherConfig['secret'] ?? null;
        $pusherAppId = $pusherConfig['app_id'] ?? null;

        if ($broadcastingDriver === 'pusher' && $pusherKey && $pusherSecret && $pusherAppId) {
            $channels[] = 'broadcast';
        }

        return $channels;
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => $this->details['title'] ?? null,
            'actionURL' => $this->details['actionURL'] ?? null,
            'fas' => $this->details['fas'] ?? null,
        ];
    }

    /**
     * Get the broadcastable representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return BroadcastMessage
     */
    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => $this->details['title'] ?? null,
            'actionURL' => $this->details['actionURL'] ?? null,
            'url' => route('admin.notification', $this->id),
            'fas' => $this->details['fas'] ?? null,
            'time' => date('F d, Y h:i A'),
        ]);
    }
}
