<?php

namespace App\Mail;

use App\Models\Store;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewStoreMail extends Mailable
{
    public function __construct(
        public User $owner,
        public Store $store,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'متجر جديد على دكّاني: '.$this->store->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-store',
        );
    }
}
