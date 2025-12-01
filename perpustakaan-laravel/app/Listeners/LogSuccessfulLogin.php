<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogSuccessfulLogin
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
     * Update last_login_at untuk Dashboard tracking (PRD 4.6)
     */
    public function handle(Login $event): void
    {
        // Ambil user dari event
        $user = $event->user;

        // Update last_login_at ke waktu sekarang
        $user->last_login_at = now();
        $user->save();
    }
}
