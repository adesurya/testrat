<?php

namespace App\Listeners;

use App\Models\AuthenticationLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogLoggedOut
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
            try {
                $user = $event->user;

                $authLogs = $user->authLogs()->where([
                    'ip_address'    => request()->getClientIp(),
                    'user_agent'    => request()->userAgent(),
                ])
                    ->orderBy('login_at', 'DESC')
                    ->first();

                if (!$authLogs)
                {
                    $authLogs = new AuthenticationLog([
                        'ip_address'    => request()->getClientIp(),
                        'user_agent'    => request()->userAgent()
                    ]);
                }

                $authLogs->logout_at = now();

                $user->authLogs()->save($authLogs);

            } catch (\Exception $e) {
                logger($e->getMessage());
            }
        }
    }
}
