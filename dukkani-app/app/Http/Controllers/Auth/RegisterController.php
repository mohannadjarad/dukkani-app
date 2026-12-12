<?php

namespace App\Http\Controllers\Auth;

use App\Enums\StoreType;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Services\StoreProvisioner;
use App\Support\Country;
use App\Support\StoreSlug;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class RegisterController extends Controller
{
    public function __construct(private readonly StoreProvisioner $provisioner) {}

    public function create(): View
    {
        return view('auth.register', [
            'countries' => Country::options(),
            'examples' => Country::examples(),
            'storeTypes' => StoreType::cases(),
        ]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $country = (array) config("app.countries.{$data['country_code']}", []);

        [$user, $store] = $this->provisioner->create([
            'store_name' => $data['store_name'],
            'slug' => StoreSlug::make($data['store_name'], $data['slug'] ?? null),
            'owner_name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            // Self-serve asks for one number; it serves as both the store
            // phone and the WhatsApp link customers tap.
            'phone' => $data['whatsapp'],
            'whatsapp' => $data['whatsapp'],
            'city' => $data['city'],
            'currency' => (string) ($country['currency'] ?? 'JOD'),
            'country_code' => $data['country_code'],
            'timezone' => (string) ($country['timezone'] ?? 'Asia/Amman'),
            'store_type' => $data['store_type'] ?? StoreType::General->value,
        ], startTrial: true, verified: false, onboardingCompleted: false);

        $user->forceFill([
            'terms_accepted_at' => now(),
            'signup_ip' => $request->ip(),
            'signup_source' => $data['signup_source'] ?? null,
            'last_login_at' => now(),
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        // Welcome, verification, and admin-alert emails hang off this event.
        // Every listener swallows its own mail failure, and the try/catch here
        // is a second guard so a mail outage never undoes a signup whose store
        // already exists.
        try {
            event(new Registered($user));
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route('onboarding.show')
            ->with('status', 'تم إنشاء متجر «'.$store->name.'» بنجاح. أهلاً بك في دكّاني!');
    }
}
