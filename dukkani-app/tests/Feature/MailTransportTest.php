<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoApiTransport;
use Tests\TestCase;

class MailTransportTest extends TestCase
{
    /**
     * Production sends through Brevo's HTTPS API because Render blocks outbound
     * SMTP on free web services. This guards the custom `brevo` mailer wiring.
     */
    public function test_the_brevo_mailer_uses_the_http_api_transport(): void
    {
        config(['services.brevo.key' => 'test-key']);

        $transport = Mail::mailer('brevo')->getSymfonyTransport();

        $this->assertInstanceOf(BrevoApiTransport::class, $transport);
    }
}
