<?php

namespace App\Mail;

use App\Models\Store;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class WelcomeMail extends Mailable
{
    public function __construct(
        public User $user,
        public Store $store,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'أهلاً بك في دكّاني — متجر «'.$this->store->name.'» جاهز',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
        );
    }
}
