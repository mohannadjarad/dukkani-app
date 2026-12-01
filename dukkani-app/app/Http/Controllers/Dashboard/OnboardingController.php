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
    public function __construct(
        private readonly ImageService $images,
        private readonly PlanService $plans,
    ) {}

    /**
     * The first screen a new seller sees: her live store link, a two-step
     * checklist, and a compact form for her first product. Everything here is
     * aimed at one outcome — a store with something on it and a link she has
     * actually shared.
     */
    public function show(): View
    {
        $store = $this->currentStore();

        return view('onboarding.welcome', [
            'store' => $store,
            'storeUrl' => route('storefront.home', $store),
            'whatsappShareUrl' => $store->whatsappLink('تفضلوا بزيارة متجرنا: '.route('storefront.home', $store)),
            'hasProduct' => $store->hasProducts(),
            'linkShared' => $store->shared_at !== null,
            'onboardingComplete' => $store->onboardingComplete(),
            'firstProduct' => $store->products()->latest('id')->first(),
        ]);
    }

    /**
     * Create the first product from the compact two-field form. It is active
     * and featured so it appears on the storefront home immediately — an empty
     * storefront is the fastest way to lose a brand-new seller.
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
        // earlier, this single action finishes it.
        $store->finishOnboardingIfReady();

        return redirect()
            ->route('onboarding.show')
            ->with('status', 'تمت إضافة «'.$data['name'].'» إلى متجرك 🎉');
    }

    /**
     * The seller copied or shared her link. Stamps shared_at and, when a
     * product already exists, completes onboarding. A WhatsApp button passes a
     * `next` target so a plain form submit (no JavaScript) still opens WhatsApp.
     */
    public function markShared(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $store->markLinkShared();

        $next = (string) $request->input('next', '');

        if ($next !== '' && $this->isAllowedShareTarget($next)) {
            return redirect()->away($next);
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
