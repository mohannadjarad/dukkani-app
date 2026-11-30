<?php

namespace App\Listeners;

use App\Mail\NewStoreMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendNewStoreAlert
{
    /**
     * A heads-up to the platform owner so a human can skim new stores and
     * follow up. Sent to ADMIN_EMAIL, falling back to the mail "from" address.
     */
    public function handle(Registered $event): void
    {
        $store = $event->user->store;
        $recipient = config('app.admin_email') ?: config('mail.from.address');

        if (! $store || ! $recipient) {
            return;
        }

        try {
            Mail::to($recipient)->send(new NewStoreMail($event->user, $store));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
