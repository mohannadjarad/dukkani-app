<?php

namespace App\Http\Requests;

use App\Enums\StoreType;
use App\Support\StoreSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize the values that should be stored as-is, and reduce a campaign
     * link or an external referrer to the short attribution string kept on the
     * user. Everything here is defensive: a long referrer must never make the
     * signup form fail.
     */
    protected function prepareForValidation(): void
    {
        $utm = collect(['utm_source', 'utm_medium', 'utm_campaign'])
            ->map(fn (string $key) => $this->query($key))
            ->filter()
            ->implode('/');

        $referer = $this->headers->get('referer');

        if ($referer !== null && parse_url($referer, PHP_URL_HOST) === $this->getHost()) {
            $referer = null;
        }

        $source = $this->input('signup_source') ?: $utm ?: $this->query('ref') ?: $referer;

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => Str::lower(trim((string) $this->input('email'))),
            'store_name' => trim((string) $this->input('store_name')),
            'slug' => filled($this->input('slug'))
                ? Str::lower(trim((string) $this->input('slug')))
                : null,
            'city' => trim((string) $this->input('city')),
            'whatsapp' => trim((string) $this->input('whatsapp')),
            'signup_source' => filled($source) ? Str::limit(trim((string) $source), 80, '') : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'password' => [
                'required', 'string', 'min:8', 'confirmed',
                'regex:/^(?=.*\p{L})(?=.*\d).+$/u',
            ],
            'terms' => ['accepted'],
            'store_name' => ['required', 'string', 'min:2', 'max:120'],
            'slug' => [
                'nullable', 'string', 'max:80',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                'unique:stores,slug',
                Rule::notIn(StoreSlug::reserved()),
            ],
            'country_code' => ['required', 'string', Rule::in(array_keys((array) config('app.countries', [])))],
            'city' => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'string', 'min:7', 'max:30', 'regex:/^(?=(?:\D*\d){7,})[0-9+\s]+$/'],
            'store_type' => ['nullable', Rule::enum(StoreType::class)],
            'website' => ['nullable', 'prohibited'],
            'signup_source' => ['nullable', 'string', 'max:80'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'الاسم الكامل مطلوب.',
            'name.min' => 'الاسم قصير جداً.',
            'name.max' => 'الاسم طويل جداً.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'هذا البريد مستخدم لحساب آخر. يمكن تجربة تسجيل الدخول.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
            'password.regex' => 'كلمة المرور يجب أن تحتوي على حرف واحد ورقم واحد على الأقل.',
            'terms.accepted' => 'يجب الموافقة على الشروط وسياسة الخصوصية.',
            'store_name.required' => 'اسم المتجر مطلوب.',
            'store_name.min' => 'اسم المتجر قصير جداً.',
            'store_name.max' => 'اسم المتجر طويل جداً.',
            'slug.regex' => 'الرابط يقبل الحروف الإنجليزية الصغيرة والأرقام والشرطات فقط.',
            'slug.unique' => 'هذا الرابط مستخدم لمتجر آخر.',
            'slug.not_in' => 'هذا الرابط محجوز. يلزم اختيار رابط آخر.',
            'country_code.required' => 'الدولة مطلوبة.',
            'country_code.in' => 'يجب اختيار دولة من القائمة.',
            'city.required' => 'المدينة مطلوبة.',
            'city.max' => 'اسم المدينة طويل جداً.',
            'whatsapp.required' => 'رقم واتساب المتجر مطلوب.',
            'whatsapp.min' => 'رقم الواتساب قصير جداً.',
            'whatsapp.max' => 'رقم الواتساب طويل جداً.',
            'whatsapp.regex' => 'رقم واتساب غير صحيح — 7 أرقام على الأقل، مع إمكانية + والمسافات.',
            'store_type.enum' => 'نوع المتجر المختار غير مدعوم.',
            'website.prohibited' => 'تعذّر إكمال التسجيل. تحديث الصفحة والمحاولة مرة أخرى.',
            'signup_source.max' => 'تعذّر إكمال التسجيل. تحديث الصفحة والمحاولة مرة أخرى.',
        ];
    }
}
