<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Aviso simples no centro de notificações. O endereço é relativo ao site. */
class Aviso extends Notification
{
    public function __construct(private string $titulo, private string $url) {}

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array { return ['titulo' => $this->titulo, 'url' => $this->url]; }
}
