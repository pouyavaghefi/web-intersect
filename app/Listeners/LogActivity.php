<?php

namespace App\Listeners;

use App\Events\ActivityLogged;
use App\Models\FileManager\ActivityLog;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Queue\InteractsWithQueue;

class LogActivity
{
    public function handle(ActivityLogged $event)
    {
        ActivityLog::create([
            'action'      => $event->action,
            'user_id'     => $event->user?->id,
            'model_type'  => $event->model ? get_class($event->model) : null,
            'model_id'    => $event->model?->id,
            'description' => $event->description ?? null,
        ]);
    }
}
