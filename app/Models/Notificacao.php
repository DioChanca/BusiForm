<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification;

class Notificacao extends DatabaseNotification
{
    protected $table = 'notifications';
}
