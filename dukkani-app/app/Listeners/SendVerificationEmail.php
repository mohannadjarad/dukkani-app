<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use Throwable;

class SendVerificationEmail
{
    /**
     * Ask the new seller to confirm her address. The check is non-blocking:
     * an unverified seller can still use the dashboard and the storefront.
     */
    public function handle(Registered $event): void
    {
        try {
            $event->user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
