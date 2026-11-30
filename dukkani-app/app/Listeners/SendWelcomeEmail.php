<?php

namespace App\Listeners;

use App\Mail\WelcomeMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendWelcomeEmail
{
    /**
     * A seller gets one guiding email with her store link and first steps.
     * Failures are reported and swallowed so a mail outage never blocks the
     * signup that already created the account and store.
     */
    public function handle(Registered $event): void
    {
        $store = $event->user->store;

        if (! $store) {
            return;
        }

        try {
            Mail::to($event->user->email)->send(new WelcomeMail($event->user, $store));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
