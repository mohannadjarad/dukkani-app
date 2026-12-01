<?php

namespace App\Http\Controllers\Dashboard;

use App\Exceptions\ImageServiceNotConfiguredException;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use App\Services\ImageService;
use App\Services\PlanService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class OnboardingController extends Controller
{
    /**
     * The wizard screens, in order. "store" and "location" are prefilled from
     * signup; "product" and "share" are the two actions that actually finish
     * onboarding. Kept as an ordered list so the view can render a stepper and
     * the controller can nudge a seller to the first screen still missing.
     *
     * @var list<string>
     */
    public const STEPS = ['store', 'location', 'product', 'share'];

    /** The celebratory screen shown once the wizard is walked. */
    public const FINAL_STEP = 'done';

    public function __construct(
        private readonly ImageService $images,
        private readonly PlanService $plans,
    ) {}

    /**
     * The setup wizard a new seller lands on after signup. Each screen is a
     * real page load (no JavaScript required): a form POST saves the step and
     * redirects to the next one, so "التالي" works on the oldest phones.
     */
    public function show(Request $request): View
    {
        $store = $this->currentStore();
        $step = $this->resolveStep((string) $request->query('step', ''), $store);

        return view('onboarding.welcome', [
            'store' => $store,
            'steps' => self::STEPS,
            'step' => $step,
            'stepIndex' => array_search($step, self::STEPS, true),
            'storeUrl' => route('storefront.home', $store),
            'whatsappShareUrl' => $store->whatsappLink('تفضلوا بزيارة متجرنا: '.route('storefront.home', $store)),
            'hasProduct' => $store->hasProducts(),
            'linkShared' => $store->shared_at !== null,
            'onboardingComplete' => $store->onboardingComplete(),
            'firstProduct' => $store->products()->latest('id')->first(),
        ]);
    }

    /**
     * Screen one: the store's name and picture. The name is prefilled from
     * signup, so a seller can simply add a logo and move on.
     */
    public function updateStore(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'logo_file' => ['nullable', 'image', 'max:2048'],
        ], [
            'name.required' => 'اسم المتجر مطلوب.',
            'name.min' => 'اسم المتجر قصير جداً.',
            'name.max' => 'اسم المتجر طويل جداً.',
            'logo_file.image' => 'الشعار يجب أن يكون صورة.',
            'logo_file.max' => 'حجم الشعار يجب ألا يتجاوز 2 ميغابايت.',
        ]);

        $oldLogoPublicId = $store->logo_public_id;
        $logo = $this->resolveLogo($request, $store);

        try {
            $store->update([
                'name' => $data['name'],
                'tagline' => filled($data['tagline'] ?? null) ? trim($data['tagline']) : null,
                'logo_path' => $logo['path'],
                'logo_public_id' => $logo['public_id'],
            ]);
        } catch (Throwable $exception) {
            if ($logo['public_id'] && $logo['public_id'] !== $oldLogoPublicId) {
                $this->images->delete($logo['public_id']);
            }

            throw $exception;
        }

        // Keep the asset when the store still points at it; only clean up a
        // logo that was actually replaced.
        if ($oldLogoPublicId && $oldLogoPublicId !== $logo['public_id']) {
            $this->images->delete($oldLogoPublicId);
        }

        return $this->redirectToStep('location')
            ->with('status', 'تم حفظ معلومات المتجر.');
    }

    /**
     * Screen two: where the store is and how customers reach it. City, phone
     * and WhatsApp come prefilled from signup; the address is the one new bit.
     */
    public function updateLocation(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $data = $request->validate([
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:200'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\s\-()]+$/'],
            'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s\-()]+$/'],
        ], [
            'city.required' => 'المدينة مطلوبة.',
            'city.max' => 'اسم المدينة طويل جداً.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.regex' => 'رقم الهاتف يحتوي رموزاً غير مسموحة.',
            'whatsapp.regex' => 'رقم الواتساب يحتوي رموزاً غير مسموحة.',
        ]);

        $store->update([
            'city' => $data['city'],
            'address' => filled($data['address'] ?? null) ? trim($data['address']) : null,
            'phone' => trim($data['phone']),
            'whatsapp' => filled($data['whatsapp'] ?? null) ? trim($data['whatsapp']) : null,
        ]);

        return $this->redirectToStep('product')
            ->with('status', 'تم حفظ موقع المتجر وطريقة التواصل.');
    }

    /**
     * Screen three: the first product. It is active and featured so it appears
     * on the storefront home immediately — an empty storefront is the fastest
     * way to lose a brand-new seller. A `step` field lets the wizard continue
     * to the share screen while a plain POST still returns to the start.
     */
    public function storeProduct(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        if (! $this->plans->canAddProduct($store)) {
            throw ValidationException::withMessages([
                'name' => 'وصلت إلى حد المنتجات في خطتك الحالية. احذف منتجاً أو قم بترقية خطتك إلى Starter لإضافة المزيد.',
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'price' => ['required', 'numeric', 'min:0.1', 'max:5000'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ], [
            'name.required' => 'اسم المنتج مطلوب.',
            'name.min' => 'اسم المنتج قصير جداً.',
            'name.max' => 'اسم المنتج طويل جداً.',
            'price.required' => 'سعر المنتج مطلوب.',
            'price.numeric' => 'السعر يجب أن يكون رقماً.',
            'price.min' => 'السعر يجب أن يكون أكبر من صفر.',
            'image_file.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'image_file.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت.',
        ]);

        $image = $this->resolveImage($request);

        try {
            DB::transaction(function () use ($store, $data, $image): void {
                Product::create([
                    'store_id' => $store->id,
                    'name' => $data['name'],
                    'slug' => $this->uniqueSlug($data['name']),
                    'price_fils' => Money::toFils($data['price']),
                    'image_path' => $image['path'],
                    'image_public_id' => $image['public_id'],
                    'is_active' => true,
                    'is_featured' => true,
                    'sort_order' => (int) (Product::where('store_id', $store->id)->max('sort_order') + 1),
                ]);
            });
        } catch (Throwable $exception) {
            $this->images->delete($image['public_id']);

            throw $exception;
        }

        // A product is the missing half of onboarding. If the link was shared
        // earlier, this single action finishes it. A `step` field lets the
        // wizard continue; a plain POST simply returns to the start.
        $store->finishOnboardingIfReady();

        $step = $this->resolveRedirectStep($request);
        $redirect = $step !== null
            ? $this->redirectToStep($step)
            : redirect()->route('onboarding.show');

        return $redirect->with('status', 'تمت إضافة «'.$data['name'].'» إلى متجرك 🎉');
    }

    /**
     * Screen four (and the dashboard copy button): the seller copied or shared
     * her link. Stamps shared_at and, when a product already exists, completes
     * onboarding. A WhatsApp button passes a `next` target so a plain form
     * submit (no JavaScript) still opens WhatsApp.
     */
    public function markShared(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $store->markLinkShared();

        $next = (string) $request->input('next', '');

        if ($next !== '' && $this->isAllowedShareTarget($next)) {
            return redirect()->away($next);
        }

        $step = $this->resolveRedirectStep($request);

        if ($step !== null) {
            return $this->redirectToStep($step)
                ->with('status', 'تم حفظ رابط المتجر — جاهز للمشاركة مع العملاء.');
        }

        return redirect()
            ->route('onboarding.show')
            ->with('status', 'تم نسخ رابط المتجر — جاهز للمشاركة مع العملاء.');
    }

    /** Only ever bounce to a real WhatsApp host, never an arbitrary URL. */
    protected function isAllowedShareTarget(string $url): bool
    {
        return Str::startsWith($url, [
            'https://wa.me/',
            'https://api.whatsapp.com/',
            'https://web.whatsapp.com/',
        ]);
    }

    /**
     * Which screen to show. An explicit `?step=` always wins (the redirects
     * between screens rely on it); otherwise the first screen still missing.
     */
    protected function resolveStep(string $requested, Store $store): string
    {
        if (in_array($requested, self::STEPS, true) || $requested === self::FINAL_STEP) {
            return $requested;
        }

        if ($store->onboardingComplete()) {
            return self::FINAL_STEP;
        }

        if (! $store->logo_path) {
            return 'store';
        }

        if (! $store->hasProducts()) {
            return 'product';
        }

        if ($store->shared_at === null) {
            return 'share';
        }

        return self::FINAL_STEP;
    }

    /** The `step` a form asked to continue to, or null when it didn't ask. */
    protected function resolveRedirectStep(Request $request): ?string
    {
        $step = (string) $request->input('step', '');

        return in_array($step, self::STEPS, true) || $step === self::FINAL_STEP ? $step : null;
    }

    protected function redirectToStep(string $step): RedirectResponse
    {
        return redirect()->route('onboarding.show', ['step' => $step]);
    }

    /** @return array{path: string|null, public_id: string|null} */
    protected function resolveLogo(Request $request, Store $store): array
    {
        if (! $request->hasFile('logo_file')) {
            return ['path' => $store->logo_path, 'public_id' => $store->logo_public_id];
        }

        try {
            $image = $this->images->upload($request->file('logo_file'), 'stores/logos');
        } catch (ImageServiceNotConfiguredException) {
            throw ValidationException::withMessages(['logo_file' => 'خدمة الصور غير مهيأة.']);
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages(['logo_file' => 'تعذّر رفع الصورة، حاولي مرة أخرى.']);
        }

        return ['path' => $image['url'], 'public_id' => $image['public_id']];
    }

    /** @return array{path: string|null, public_id: string|null} */
    protected function resolveImage(Request $request): array
    {
        if (! $request->hasFile('image_file')) {
            return ['path' => null, 'public_id' => null];
        }

        try {
            $image = $this->images->upload($request->file('image_file'), 'products');
        } catch (ImageServiceNotConfiguredException) {
            throw ValidationException::withMessages(['image_file' => 'خدمة الصور غير مهيأة.']);
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages(['image_file' => 'تعذّر رفع الصورة، حاولي مرة أخرى.']);
        }

        return ['path' => $image['url'], 'public_id' => $image['public_id']];
    }

    protected function uniqueSlug(string $candidate): string
    {
        $base = Str::slug($candidate);

        if ($base === '') {
            $base = 'product-'.Str::lower(Str::random(8));
        }

        $slug = $base;
        $counter = 2;

        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    protected function currentStore(): Store
    {
        return auth()->user()->store()->firstOrFail();
    }
}
