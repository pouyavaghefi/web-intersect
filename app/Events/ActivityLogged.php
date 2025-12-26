<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ActivityLogged
{
    use SerializesModels;

    public $action;
    public $user;
    public $model;
    public $description;

    public function __construct($action, $user = null, $model = null, $description = null)
    {
        $this->action = $action;
        $this->user = $user;
        $this->model = $model;
        $this->description = $description;
    }
}
