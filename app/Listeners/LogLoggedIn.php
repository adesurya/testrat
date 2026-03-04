<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogLoggedIn
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        if ($event->user)
        {
            $user = $event->user;
             $user->authLogs()->create([
                'ip_address'    => request()->getClientIp(),
                'user_agent'    => request()->userAgent(),
                'login_at'      => now()
            ]);
        }
    }
}
