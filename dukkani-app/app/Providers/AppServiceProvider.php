<?php

namespace App\Providers;

use App\Listeners\SendNewStoreAlert;
use App\Listeners\SendVerificationEmail;
use App\Listeners\SendWelcomeEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoApiTransport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        // The demo deployment is branded as the sample bakery; every other
        // deployment shows the platform brand. Views read these shared values
        // instead of hardcoding "Amal Bakes".
        View::share('brandName', config('app.demo_mode') ? 'أمل بيكنز' : 'دكّاني');
        View::share('brandLatin', config('app.demo_mode') ? 'Amal Bakes' : 'Dukkani');

        // Cap checkout submissions per client IP so a bot cannot flood a store
        // with orders. The GET checkout page is not limited; only the POST.
        RateLimiter::for('checkout', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        // Self-serve auth throttles. Routes opt in with `throttle:<name>`.
        RateLimiter::for('register', fn (Request $request) => Limit::perHour(5)->by($request->ip()));

        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(10)->by($request->ip()),
            Limit::perMinute(10)->by(Str::lower((string) $request->input('email')).'|'.$request->ip()),
        ]);

        RateLimiter::for('forgot-password', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('reset-password', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('verification-resend', fn (Request $request) => Limit::perMinute(3)->by($request->user()?->id ?: $request->ip()));

        // Self-serve signup emails. Each listener catches its own failure so
        // one bad message cannot stop the others or the signup itself.
        Event::listen(Registered::class, SendWelcomeEmail::class);
        Event::listen(Registered::class, SendVerificationEmail::class);
        Event::listen(Registered::class, SendNewStoreAlert::class);

        // Brevo over its HTTPS API, selected with MAIL_MAILER=brevo +
        // BREVO_API_KEY. Render blocks outbound SMTP (ports 25/465/587) on free
        // web services, so production cannot send mail over SMTP; this posts to
        // Brevo's API instead. Local dev can still use plain SMTP.
        Mail::extend('brevo', fn () => new BrevoApiTransport((string) config('services.brevo.key')));

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
