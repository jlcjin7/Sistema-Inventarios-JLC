<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NuevoMensajeContacto extends Notification
{
    use Queueable;

    protected $contacto;

    /**
     * Create a new notification instance.
     */
    public function __construct($contacto)
    {
        $this->contacto = $contacto;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'icon' => 'fas fa-envelope',
            'title' => 'Nuevo mensaje de contacto',
            'message' => 'De: ' . $this->contacto->name,
            'url' => route('contactos.show', $this->contacto->id),
        ];
    }
}
