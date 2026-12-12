<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\OrderMode;
use App\Enums\StoreType;
use App\Exceptions\ImageServiceNotConfiguredException;
use App\Http\Controllers\Controller;
use App\Models\BlockedDate;
use App\Models\Store;
use App\Models\StoreHour;
use App\Services\ImageService;
use App\Services\PlanService;
use App\Support\Money;
use App\Support\Phone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class SettingsController extends Controller
{
    public function __construct(
        private readonly ImageService $images,
        private readonly PlanService $plans,
    ) {}

    public function index(): View
    {
        $store = $this->store();
        $planUsage = $this->plans->ordersUsage($store);

        $supportNumber = (string) config('plans.support.whatsapp');
        $supportText = 'مرحباً، أرغب في ترقية متجر "'.$store->name.'" إلى خطة Starter.';

        $hours = collect(StoreHour::DAYS)->map(fn ($label, $day) => $store->hours->firstWhere('day_of_week', $day)
            ?? new StoreHour([
                'store_id' => $store->id,
                'day_of_week' => $day,
                'open_time' => '10:00',
                'close_time' => '20:00',
                'is_closed' => false,
            ]))->values();

        return view('dashboard.settings.index', [
            'store' => $store,
            'hours' => $hours,
            'blockedDates' => $store->blockedDates()->get(),
            'planUsage' => $planUsage,
            'planConfig' => $this->plans->plan($store),
            'productLimit' => $this->plans->productLimit($store),
            'productsUsed' => $this->plans->monthlyProducts($store),
            'comingSoon' => $this->plans->comingSoon(),
            'supportLink' => $supportNumber !== ''
                ? Phone::whatsappLink($supportNumber, $supportText, $store->dialCode())
                : null,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $store = $this->store();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'slug' => ['required', 'string', 'max:100'],
            'store_type' => ['nullable', Rule::enum(StoreType::class)],
            'theme_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'dashboard_theme_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\s\-()]+$/'],
            'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s\-()]+$/'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:200'],
            'logo_url' => ['nullable', 'string', 'max:600'],
            'cover_url' => ['nullable', 'string', 'max:600'],
            'logo_file' => ['nullable', 'image', 'max:2048'],
            'cover_file' => ['nullable', 'image', 'max:4096'],
        ], [
            'name.required' => 'اسم المتجر مطلوب.',
            'slug.required' => 'رابط المتجر مطلوب.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.regex' => 'رقم الهاتف يحتوي رموزاً غير مسموحة.',
            'whatsapp.regex' => 'رقم الواتساب يحتوي رموزاً غير مسموحة.',
            'city.required' => 'المدينة مطلوبة.',
            'store_type.enum' => 'نوع المتجر المختار غير مدعوم.',
            'theme_color.regex' => 'لون المتجر يجب أن يكون بصيغة HEX مثل #B25C38.',
            'dashboard_theme_color.regex' => 'لون لوحة التحكم يجب أن يكون بصيغة HEX مثل #B25C38.',
            'logo_file.image' => 'الشعار يجب أن يكون صورة.',
            'logo_file.max' => 'حجم الشعار يجب ألا يتجاوز 2 ميغابايت.',
            'cover_file.image' => 'صورة الغلاف يجب أن تكون صورة.',
            'cover_file.max' => 'حجم صورة الغلاف يجب ألا يتجاوز 4 ميغابايت.',
        ]);

        $slug = Str::slug($data['slug']);

        if ($slug === '') {
            throw ValidationException::withMessages(['slug' => 'يجب استخدام أحرف إنجليزية أو أرقام في رابط المتجر.']);
        }

        $taken = Store::where('slug', $slug)->whereKeyNot($store->id)->exists();

        if ($taken) {
            throw ValidationException::withMessages(['slug' => 'هذا الرابط مستخدم لمتجر آخر.']);
        }

        $oldLogoPublicId = $store->logo_public_id;
        $oldCoverPublicId = $store->cover_public_id;
        $oldLogoPath = $store->logo_path;
        $oldCoverPath = $store->cover_path;
        $logo = $this->resolveAsset($request, 'logo', $store);

        try {
            $cover = $this->resolveAsset($request, 'cover', $store);
        } catch (Throwable $exception) {
            if ($logo['public_id'] && $logo['public_id'] !== $oldLogoPublicId) {
                $this->images->delete($logo['public_id']);
            }

            throw $exception;
        }

        try {
            $store->update([
                'name' => $data['name'],
                'slug' => $slug,
                'store_type' => $data['store_type'] ?? $store->type()->value,
                'theme_color' => array_key_exists('theme_color', $data)
                    ? (filled($data['theme_color']) ? strtoupper($data['theme_color']) : null)
                    : $store->theme_color,
                'dashboard_theme_color' => array_key_exists('dashboard_theme_color', $data)
                    ? (filled($data['dashboard_theme_color']) ? strtoupper($data['dashboard_theme_color']) : null)
                    : $store->dashboard_theme_color,
                'tagline' => $data['tagline'] ?? null,
                'description' => $data['description'] ?? null,
                'phone' => trim($data['phone']),
                'whatsapp' => filled($data['whatsapp'] ?? null) ? trim($data['whatsapp']) : null,
                'instagram' => $data['instagram'] ?? null,
                'city' => $data['city'],
                'address' => $data['address'] ?? null,
                'logo_path' => $logo['path'],
                'logo_public_id' => $logo['public_id'],
                'cover_path' => $cover['path'],
                'cover_public_id' => $cover['public_id'],
            ]);
        } catch (Throwable $exception) {
            if ($logo['public_id'] && $logo['public_id'] !== $oldLogoPublicId) {
                $this->images->delete($logo['public_id']);
            }

            if ($cover['public_id'] && $cover['public_id'] !== $oldCoverPublicId) {
                $this->images->delete($cover['public_id']);
            }

            throw $exception;
        }

        // Keep the asset when the store still points at it. Submitting the
        // prefilled Cloudinary URL back unchanged used to delete the logo.
        if ($oldLogoPublicId && $oldLogoPublicId !== $logo['public_id'] && $oldLogoPath !== $logo['path']) {
            $this->images->delete($oldLogoPublicId);
        }

        if ($oldCoverPublicId && $oldCoverPublicId !== $cover['public_id'] && $oldCoverPath !== $cover['path']) {
            $this->images->delete($oldCoverPublicId);
        }

        return redirect()
            ->route('settings.index', ['tab' => 'profile'])
            ->with('status', 'تم حفظ معلومات المتجر.');
    }

    public function updateStore(Request $request): RedirectResponse
    {
        $store = $this->store();

        $data = $request->validate([
            'delivery_fee' => ['required', 'numeric', 'min:0', 'max:100'],
            'order_mode' => ['nullable', Rule::enum(OrderMode::class)],
            'lead_time_hours' => ['nullable', 'integer', 'min:1', 'max:720'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_name' => ['nullable', 'string', 'max:120'],
            'bank_iban' => ['nullable', 'string', 'max:60'],
        ], [
            'delivery_fee.required' => 'رسوم التوصيل مطلوبة (0 إن كانت مجانية).',
            'delivery_fee.numeric' => 'رسوم التوصيل يجب أن تكون رقماً.',
            'order_mode.enum' => 'طريقة الطلب المختارة غير مدعومة.',
            'lead_time_hours.min' => 'أقل مدة تحضير هي ساعة واحدة.',
            'bank_name.max' => 'اسم البنك طويل جداً.',
            'bank_account_name.max' => 'اسم صاحب الحساب طويل جداً.',
            'bank_iban.max' => 'رقم الآيبان طويل جداً.',
        ]);

        $mode = OrderMode::tryFrom((string) ($data['order_mode'] ?? '')) ?? $store->orderMode();

        if ($mode === OrderMode::Scheduled && empty($data['lead_time_hours'])) {
            throw ValidationException::withMessages([
                'lead_time_hours' => 'أقل مدة تحضير مطلوبة عند الطلب حسب الموعد.',
            ]);
        }

        $pickup = $request->boolean('pickup_enabled');
        $delivery = $request->boolean('delivery_enabled');

        if (! $pickup && ! $delivery) {
            throw ValidationException::withMessages([
                'delivery_enabled' => 'يجب اختيار الاستلام من المتجر أو التوصيل على الأقل.',
            ]);
        }

        $store->update([
            'pickup_enabled' => $pickup,
            'delivery_enabled' => $delivery,
            'delivery_fee_fils' => Money::jod($data['delivery_fee']),
            'order_mode' => $mode->value,
            'lead_time_hours' => (int) ($data['lead_time_hours'] ?? $store->lead_time_hours ?: 24),
            'bank_name' => filled($data['bank_name'] ?? null) ? trim($data['bank_name']) : null,
            'bank_account_name' => filled($data['bank_account_name'] ?? null) ? trim($data['bank_account_name']) : null,
            'bank_iban' => filled($data['bank_iban'] ?? null) ? strtoupper(str_replace(' ', '', trim($data['bank_iban']))) : null,
        ]);

        return redirect()
            ->route('settings.index', ['tab' => 'delivery'])
            ->with('status', 'تم حفظ إعدادات التوصيل والدفع.');
    }

    public function updateHours(Request $request): RedirectResponse
    {
        $store = $this->store();

        $data = $request->validate([
            'hours' => ['required', 'array', 'size:7'],
            'hours.*.open_time' => ['nullable', 'date_format:H:i'],
            'hours.*.close_time' => ['nullable', 'date_format:H:i'],
        ], [
            'hours.*.open_time.date_format' => 'صيغة وقت الفتح غير صحيحة.',
            'hours.*.close_time.date_format' => 'صيغة وقت الإغلاق غير صحيحة.',
        ]);

        foreach (range(0, 6) as $day) {
            $row = $data['hours'][$day] ?? [];
            $closed = $request->boolean("hours.{$day}.is_closed");
            $open = $closed ? null : ($row['open_time'] ?? null);
            $close = $closed ? null : ($row['close_time'] ?? null);

            if (! $closed && (! $open || ! $close)) {
                throw ValidationException::withMessages([
                    "hours.{$day}.open_time" => 'وقت الفتح والإغلاق مطلوب، أو تحديد اليوم كمغلق.',
                ]);
            }

            StoreHour::updateOrCreate(
                ['store_id' => $store->id, 'day_of_week' => $day],
                ['open_time' => $open, 'close_time' => $close, 'is_closed' => $closed],
            );
        }

        $store->unsetRelation('hours');

        return redirect()
            ->route('settings.index', ['tab' => 'hours'])
            ->with('status', 'تم حفظ ساعات العمل.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'كلمة المرور الحالية مطلوبة.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.required' => 'كلمة المرور الجديدة مطلوبة.',
            'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
        ]);

        $request->user()->update(['password' => $data['password']]);

        return redirect()
            ->route('settings.index', ['tab' => 'account'])
            ->with('status', 'تم تحديث كلمة المرور.');
    }

    public function storeBlockedDate(Request $request): RedirectResponse
    {
        $store = $this->store();

        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'reason' => ['nullable', 'string', 'max:120'],
        ], [
            'date.required' => 'التاريخ مطلوب.',
            'date.date_format' => 'صيغة التاريخ غير صحيحة.',
            'date.after_or_equal' => 'يجب اختيار تاريخ اليوم أو بعده.',
        ]);

        $existing = $store->blockedDates()->whereDate('date', $data['date'])->exists();

        if ($existing) {
            throw ValidationException::withMessages(['date' => 'هذا التاريخ محظور مسبقاً.']);
        }

        $store->blockedDates()->create([
            'date' => $data['date'],
            'reason' => $data['reason'] ?? null,
        ]);

        return redirect()
            ->route('settings.index', ['tab' => 'hours'])
            ->with('status', 'تم حظر '.$data['date'].'.');
    }

    public function destroyBlockedDate(BlockedDate $blockedDate): RedirectResponse
    {
        $store = $this->store();

        abort_unless($blockedDate->store_id === $store->id, 404);

        $blockedDate->delete();

        return redirect()
            ->route('settings.index', ['tab' => 'hours'])
            ->with('status', 'تم إلغاء حظر التاريخ.');
    }

    /** @return array{path: string|null, public_id: string|null} */
    protected function resolveAsset(Request $request, string $key, Store $store): array
    {
        if ($request->hasFile($key.'_file')) {
            return $this->uploadAsset(
                $request->file($key.'_file'),
                $key === 'logo' ? 'stores/logos' : 'stores/covers',
                $key.'_file',
            );
        }

        if ($request->boolean('remove_'.$key)) {
            return ['path' => null, 'public_id' => null];
        }

        $url = trim((string) $request->input($key.'_url', ''));

        if ($url !== '') {
            $currentPath = $store->{$key.'_path'};

            // The profile form prefills the current URL. Saving the form
            // without changing the image must not turn the managed asset into
            // an unmanaged one.
            if ($url === $currentPath) {
                return [
                    'path' => $currentPath,
                    'public_id' => $key === 'logo' ? $store->logo_public_id : $store->cover_public_id,
                ];
            }

            return ['path' => $url, 'public_id' => null];
        }

        return [
            'path' => $store->{$key.'_path'},
            'public_id' => $key === 'logo' ? $store->logo_public_id : $store->cover_public_id,
        ];
    }

    /** @return array{path: string, public_id: string|null} */
    protected function uploadAsset(UploadedFile $file, string $folder, string $field): array
    {
        try {
            $image = $this->images->upload($file, $folder);
        } catch (ImageServiceNotConfiguredException) {
            throw ValidationException::withMessages([$field => 'خدمة الصور غير مهيأة']);
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([$field => 'تعذّر رفع الصورة، حاولي مرة أخرى.']);
        }

        return [
            'path' => $image['url'],
            'public_id' => $image['public_id'],
        ];
    }

    protected function store(): Store
    {
        return auth()->user()->store()->firstOrFail();
    }
}
