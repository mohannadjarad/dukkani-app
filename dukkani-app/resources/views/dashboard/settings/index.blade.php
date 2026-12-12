@extends('layouts.dashboard')

@section('title', 'الإعدادات')
@section('page-title', 'الإعدادات')

@section('content')
    @php
        use App\Support\Money;

        $validTabs = ['profile', 'delivery', 'hours', 'plan', 'account'];
        $activeTab = in_array(request('tab'), $validTabs, true) ? request('tab') : 'profile';
        $storeUrl = route('storefront.home', $store);
        $feeValue = rtrim(rtrim(number_format($store->delivery_fee_fils / 1000, 3, '.', ''), '0'), '.');
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-[2rem] font-bold leading-tight text-ink sm:text-[2.35rem]">الإعدادات</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-muted">
                اضبط هوية متجرك، وشروط التوصيل والدفع، وساعات العمل — وكلها تظهر مباشرة في واجهة العميل.
            </p>
        </div>

        <a href="{{ $storeUrl }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25"/></svg>
            معاينة المتجر
        </a>
    </div>

    <div x-data="{ tab: '{{ $activeTab }}' }" class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-[1.4fr_0.6fr] lg:items-start">
        <div class="space-y-4">
            {{-- Tabs --}}
            <div class="flex flex-wrap gap-2 pb-1">
                @foreach ([
                    ['key' => 'profile', 'label' => 'معلومات المتجر', 'icon' => 'M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z'],
                    ['key' => 'delivery', 'label' => 'التوصيل والدفع', 'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
                    ['key' => 'hours', 'label' => 'ساعات العمل', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                    ['key' => 'plan', 'label' => 'الخطة والاشتراك', 'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z'],
                    ['key' => 'account', 'label' => 'الحساب والأمان', 'icon' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z'],
                ] as $tab)
                    <button type="button" @click="tab = '{{ $tab['key'] }}'"
                            class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3.5 py-2 text-[11px] font-bold transition"
                            :class="tab === '{{ $tab['key'] }}' ? 'border-brand bg-brand text-white' : 'border-line bg-surface text-ink-soft hover:border-brand/30 hover:text-ink'">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}"/></svg>
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <div x-show="tab === 'profile'" x-cloak>
                <form method="POST" action="{{ route('settings.profile') }}" enctype="multipart/form-data" class="card p-5 sm:p-6">
                    @csrf
                    @method('PATCH')

                    <h2 class="text-sm font-bold text-ink">معلومات المتجر</h2>
                    <p class="mt-1 text-[10px] text-muted">تظهر هذه المعلومات في الصفحة الرئيسية لمتجرك.</p>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="name">اسم المتجر</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $store->name) }}" class="input" maxlength="100" required>
                            @error('name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="label" for="slug">رابط المتجر</label>
                            <div class="flex items-center gap-1.5">
                                <span class="shrink-0 text-[11px] font-bold text-muted/70" dir="ltr">/s/</span>
                                <input id="slug" type="text" name="slug" value="{{ old('slug', $store->slug) }}" class="input !py-2.5" dir="ltr" maxlength="100" required>
                            </div>
                            @error('slug') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="label" for="store_type">نوع المتجر</label>
                            <select id="store_type" name="store_type" class="select">
                                @foreach (\App\Enums\StoreType::cases() as $type)
                                    <option value="{{ $type->value }}" @selected(old('store_type', $store->type()->value) === $type->value)>
                                        {{ $type->label() }} — {{ $type->description() }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1.5 text-[9px] leading-5 text-muted/70">يغيّر ألوان واجهة المتجر وبعض النصوص. تغيير طريقة الطلب نفسها من تبويب «التوصيل والدفع».</p>
                            @error('store_type') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2 space-y-6" x-data>
                            <div class="flex flex-wrap items-end justify-between gap-2">
                                <p class="text-[9px] leading-5 text-muted/70">لكلٍّ لونه المستقل: تغيير لون واجهة المتجر لا يغيّر لوحة التحكم، والعكس صحيح.</p>
                                <button type="button" @click="window.dispatchEvent(new CustomEvent('reset-theme-colors'))" class="text-[10px] font-bold text-muted transition hover:text-danger">إعادة الافتراضي للاثنين</button>
                            </div>

                            <x-theme-color-picker
                                name="theme_color"
                                label="لون واجهة المتجر"
                                hint="يظهر للعملاء في صفحة متجرك."
                                :value="$store->theme_color"
                                :default="$store->type()->defaultColor()"
                                :type-label="$store->type()->label()" />

                            <x-theme-color-picker
                                name="dashboard_theme_color"
                                label="لون لوحة التحكم"
                                hint="يظهر لك داخل لوحة التحكم فقط."
                                :value="$store->dashboard_theme_color"
                                :default="$store->type()->defaultColor()"
                                :type-label="$store->type()->label()" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="label" for="tagline">العبارة التعريفية</label>
                            <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $store->tagline) }}" class="input" maxlength="160" placeholder="حلويات منزلية تُخبز على مهل...">
                            @error('tagline') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="label" for="description">نبذة عن المتجر</label>
                            <textarea id="description" name="description" rows="4" class="textarea" maxlength="2000">{{ old('description', $store->description) }}</textarea>
                            @error('description') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="label" for="phone">رقم الهاتف</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone', $store->phone) }}" class="input" dir="ltr" maxlength="30" required>
                            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="label" for="whatsapp">رقم الواتساب</label>
                            <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp', $store->whatsapp) }}" class="input" dir="ltr" maxlength="30" placeholder="962790000000">
                            @error('whatsapp') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="label" for="instagram">إنستغرام</label>
                            <input id="instagram" type="text" name="instagram" value="{{ old('instagram', $store->instagram) }}" class="input" dir="ltr" maxlength="100" placeholder="amalbakes.jo">
                            @error('instagram') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="label" for="city">المدينة</label>
                            <input id="city" type="text" name="city" value="{{ old('city', $store->city) }}" class="input" maxlength="100" required>
                            @error('city') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="label" for="address">العنوان</label>
                            <input id="address" type="text" name="address" value="{{ old('address', $store->address) }}" class="input" maxlength="200" placeholder="المنطقة، الشارع، رقم البناية">
                            @error('address') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Images --}}
                    <div class="mt-5 border-t border-line/60 pt-5">
                        <h3 class="text-sm font-bold text-ink">الشعار والغلاف</h3>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2"
                             x-data="{
                                 logo: @js($store->logoUrl() ?? ''),
                                 cover: @js($store->coverUrl() ?? ''),
                                 pick(event, key) { const f = event.target.files[0]; if (f) { this[key] = URL.createObjectURL(f); } }
                             }">
                            <div>
                                <label class="label !text-[10px] !text-muted">الشعار</label>
                                <div class="flex items-center gap-3">
                                    <span class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-line bg-canvas">
                                        <template x-if="logo">
                                            <img :src="logo" alt="الشعار" class="size-full object-cover">
                                        </template>
                                        <template x-if="! logo">
                                            <span class="text-[9px] text-muted/60">بدون</span>
                                        </template>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <input type="file" name="logo_file" accept="image/*" @change="pick($event, 'logo')" class="block w-full cursor-pointer rounded-xl border border-dashed border-line bg-elevated px-2.5 py-2 text-[10px] text-muted file:me-2 file:rounded-full file:border-0 file:bg-brand-soft file:px-2.5 file:py-1 file:text-[9px] file:font-bold file:text-brand-dark hover:border-brand/30">
                                        <input type="url" name="logo_url" value="{{ old('logo_url', str_starts_with((string) $store->logo_path, 'http') ? $store->logo_path : '') }}" dir="ltr" class="input mt-2 !py-2 !text-[10px]" placeholder="https://...">
                                        @if ($store->logo_path)
                                            <label class="mt-1.5 flex items-center gap-1.5 text-[9px] text-muted">
                                                <input type="checkbox" name="remove_logo" value="1" class="size-3 rounded border-line text-brand focus:ring-brand/30">
                                                إزالة الشعار الحالي
                                            </label>
                                        @endif
                                    </div>
                                </div>
                                @error('logo_file') <p class="field-error">{{ $message }}</p> @enderror
                                @error('logo_url') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="label !text-[10px] !text-muted">صورة الغلاف</label>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-16 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-line bg-canvas">
                                        <template x-if="cover">
                                            <img :src="cover" alt="الغلاف" class="size-full object-cover">
                                        </template>
                                        <template x-if="! cover">
                                            <span class="text-[9px] text-muted/60">بدون</span>
                                        </template>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <input type="file" name="cover_file" accept="image/*" @change="pick($event, 'cover')" class="block w-full cursor-pointer rounded-xl border border-dashed border-line bg-elevated px-2.5 py-2 text-[10px] text-muted file:me-2 file:rounded-full file:border-0 file:bg-brand-soft file:px-2.5 file:py-1 file:text-[9px] file:font-bold file:text-brand-dark hover:border-brand/30">
                                        <input type="url" name="cover_url" value="{{ old('cover_url', str_starts_with((string) $store->cover_path, 'http') ? $store->cover_path : '') }}" dir="ltr" class="input mt-2 !py-2 !text-[10px]" placeholder="https://...">
                                        @if ($store->cover_path)
                                            <label class="mt-1.5 flex items-center gap-1.5 text-[9px] text-muted">
                                                <input type="checkbox" name="remove_cover" value="1" class="size-3 rounded border-line text-brand focus:ring-brand/30">
                                                إزالة الغلاف الحالي
                                            </label>
                                        @endif
                                    </div>
                                </div>
                                @error('cover_file') <p class="field-error">{{ $message }}</p> @enderror
                                @error('cover_url') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button class="btn-primary">حفظ معلومات المتجر</button>
                    </div>
                </form>
            </div>

            {{-- Delivery --}}
            <div x-show="tab === 'delivery'" x-cloak>
                <form method="POST" action="{{ route('settings.store') }}" class="card p-5 sm:p-6"
                      x-data="{ mode: @js(old('order_mode', $store->orderMode()->value)) }">
                    @csrf
                    @method('PATCH')

                    <h2 class="text-sm font-bold text-ink">التوصيل والدفع</h2>
                    <p class="mt-1 text-[10px] text-muted">تتحكم هذه الإعدادات بخيارات العميل عند إتمام الطلب.</p>

                    <div class="mt-4 rounded-2xl border border-line/70 bg-canvas/40 p-3.5">
                        <label class="label !mb-1.5" for="order_mode">طريقة الطلب</label>
                        <select id="order_mode" name="order_mode" x-model="mode" class="select !py-2.5 text-xs">
                            @foreach (\App\Enums\OrderMode::cases() as $mode)
                                <option value="{{ $mode->value }}">{{ $mode->label() }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-[9px] leading-5 text-muted" x-text="mode === 'scheduled' ? @js(\App\Enums\OrderMode::Scheduled->description()) : @js(\App\Enums\OrderMode::Instant->description())"></p>
                        @error('order_mode') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="flex items-start gap-3 rounded-2xl border border-line/70 bg-canvas/40 p-3.5">
                            <input type="hidden" name="pickup_enabled" value="0">
                            <input type="checkbox" name="pickup_enabled" value="1" @checked($store->pickup_enabled) class="mt-0.5 size-4 rounded border-line text-brand focus:ring-brand/30">
                            <span>
                                <span class="block text-[11px] font-bold text-ink">الاستلام من المتجر</span>
                                <span class="mt-0.5 block text-[9px] leading-5 text-muted">يستطيع العميل اختيار الاستلام بدون رسوم.</span>
                            </span>
                        </label>

                        <label class="flex items-start gap-3 rounded-2xl border border-line/70 bg-canvas/40 p-3.5">
                            <input type="hidden" name="delivery_enabled" value="0">
                            <input type="checkbox" name="delivery_enabled" value="1" @checked($store->delivery_enabled) class="mt-0.5 size-4 rounded border-line text-brand focus:ring-brand/30">
                            <span>
                                <span class="block text-[11px] font-bold text-ink">التوصيل</span>
                                <span class="mt-0.5 block text-[9px] leading-5 text-muted">خصّصي رسوم التوصيل أدناه.</span>
                            </span>
                        </label>
                    </div>
                    @error('delivery_enabled') <p class="field-error">{{ $message }}</p> @enderror

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="delivery_fee">رسوم التوصيل ({{ $store->currencySymbol() }})</label>
                            <input id="delivery_fee" type="number" name="delivery_fee" value="{{ old('delivery_fee', $feeValue) }}" step="0.001" min="0" max="100" class="input" required>
                            @error('delivery_fee') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div x-show="mode === 'scheduled'">
                            <label class="label" for="lead_time_hours">أقل مدة تحضير (ساعات)</label>
                            <input id="lead_time_hours" type="number" name="lead_time_hours" value="{{ old('lead_time_hours', $store->lead_time_hours) }}" min="1" max="720" class="input" :required="mode === 'scheduled'">
                            @error('lead_time_hours') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-5 border-t border-line/60 pt-4">
                        @php
                            $bankExample = config('payments.bank_examples')[$store->country_code]
                                ?? ['bank' => 'اسم البنك', 'iban' => 'XX00XXXXXXXXXXXXXXXXXXXXXXX'];
                        @endphp
                        <h3 class="text-[11px] font-bold text-ink">بيانات الحوالة البنكية</h3>
                        <p class="mt-1 text-[10px] text-muted">تظهر للعميل عند اختيار الحوالة البنكية لتحويل المبلغ كاملاً. لتفعيل الخيار، إدخال اسم البنك والآيبان على الأقل.</p>

                        <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="label" for="bank_name">اسم البنك</label>
                                <input id="bank_name" type="text" name="bank_name" value="{{ old('bank_name', $store->bank_name) }}" class="input" maxlength="100" placeholder="مثلاً: {{ $bankExample['bank'] }}">
                                @error('bank_name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="label" for="bank_account_name">اسم صاحب الحساب</label>
                                <input id="bank_account_name" type="text" name="bank_account_name" value="{{ old('bank_account_name', $store->bank_account_name) }}" class="input" maxlength="120" placeholder="الاسم كما هو في البنك">
                                @error('bank_account_name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="label" for="bank_iban">رقم الآيبان (IBAN)</label>
                            <input id="bank_iban" type="text" name="bank_iban" value="{{ old('bank_iban', $store->bank_iban) }}" class="input" dir="ltr" maxlength="60" placeholder="{{ $bankExample['iban'] }}">
                            <p class="mt-1.5 text-[9px] leading-5 text-muted/70">آيبان حسابك في بنكك المحلي — في مصر يبدأ بـ EG، وفي فلسطين بـ PS، وفي الأردن بـ JO.</p>
                            @error('bank_iban') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button class="btn-primary">حفظ إعدادات التوصيل</button>
                    </div>
                </form>
            </div>

            {{-- Hours --}}
            <div x-show="tab === 'hours'" x-cloak class="space-y-4">
                <form method="POST" action="{{ route('settings.hours') }}" class="card p-5 sm:p-6">
                    @csrf
                    @method('PATCH')

                    <h2 class="text-sm font-bold text-ink">ساعات العمل</h2>
                    <p class="mt-1 text-[10px] text-muted">تُستخدم هذه الساعات لاقتراح مواعيد التحضير والاستلام على العميل.</p>

                    <div class="mt-4 space-y-2.5">
                        @foreach ($hours as $hour)
                            @php $day = $hour->day_of_week; @endphp
                            <div x-data="{ closed: {{ $hour->is_closed ? 'true' : 'false' }} }"
                                 class="flex flex-wrap items-center gap-3 rounded-2xl border border-line/70 bg-canvas/30 px-4 py-3">
                                <span class="w-16 shrink-0 text-[11px] font-bold text-ink">{{ $hour->dayName() }}</span>

                                <label class="flex items-center gap-2 text-[10px] font-bold text-ink-soft">
                                    <input type="hidden" name="hours[{{ $day }}][is_closed]" value="0">
                                    <input type="checkbox" name="hours[{{ $day }}][is_closed]" value="1" x-model="closed" @checked($hour->is_closed) class="size-3.5 rounded border-line text-brand focus:ring-brand/30">
                                    مغلق
                                </label>

                                <div class="flex w-full items-center gap-2 sm:w-auto" :class="closed && 'opacity-40'">
                                    <input type="time" name="hours[{{ $day }}][open_time]" value="{{ $hour->open_time ? substr($hour->open_time, 0, 5) : '' }}" :disabled="closed" class="input min-w-0 flex-1 !py-1.5 !text-xs sm:w-[7.5rem] sm:flex-none" dir="ltr">
                                    <span class="text-muted/60">—</span>
                                    <input type="time" name="hours[{{ $day }}][close_time]" value="{{ $hour->close_time ? substr($hour->close_time, 0, 5) : '' }}" :disabled="closed" class="input min-w-0 flex-1 !py-1.5 !text-xs sm:w-[7.5rem] sm:flex-none" dir="ltr">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $hourErrors = collect($errors->getBag('default')->getMessages())
                            ->filter(fn ($messages, $key) => str_starts_with($key, 'hours'))
                            ->flatten();
                    @endphp
                    @if ($hourErrors->isNotEmpty())
                        <div class="mt-4 rounded-2xl border border-danger/20 bg-danger-soft px-4 py-3 text-[10px] leading-5 text-danger">
                            <ul class="list-inside list-disc space-y-0.5">
                                @foreach ($hourErrors as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-5 flex justify-end">
                        <button class="btn-primary">حفظ ساعات العمل</button>
                    </div>
                </form>

                <div class="card p-5 sm:p-6">
                    <h2 class="text-sm font-bold text-ink">التواريخ المحظورة</h2>
                    <p class="mt-1 text-[10px] text-muted">أيام لا تُستقبل فيها طلبات (مناسبات، صيانة، سفر...).</p>

                    <form method="POST" action="{{ route('settings.blocked.store') }}" class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-end">
                        @csrf
                        <div>
                            <label class="label !mb-1.5 !text-[10px] !text-muted">التاريخ</label>
                            <input type="date" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}" class="input !py-2.5" required>
                        </div>
                        <div class="flex-1">
                            <label class="label !mb-1.5 !text-[10px] !text-muted">السبب (اختياري)</label>
                            <input type="text" name="reason" value="{{ old('reason') }}" class="input !py-2.5" maxlength="120" placeholder="مثال: مغلق لطلب مناسبة خاصة">
                        </div>
                        <button class="btn-secondary btn-sm">حظر التاريخ</button>
                    </form>
                    @error('date') <p class="field-error">{{ $message }}</p> @enderror
                    @error('reason') <p class="field-error">{{ $message }}</p> @enderror

                    <div class="mt-4 space-y-2">
                        @forelse ($blockedDates as $blocked)
                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-line/70 bg-canvas/30 px-4 py-2.5">
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold text-ink">{{ $blocked->date->translatedFormat('l، j F Y') }}</p>
                                    @if ($blocked->reason)
                                        <p class="mt-0.5 text-[9px] text-muted">{{ $blocked->reason }}</p>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('settings.blocked.destroy', $blocked) }}" onsubmit="return confirm('إلغاء حظر هذا التاريخ؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-btn !size-8 text-muted hover:text-danger" aria-label="إلغاء الحظر">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="rounded-2xl border border-dashed border-line bg-canvas/30 px-4 py-6 text-center text-[10px] text-muted">لا توجد تواريخ محظورة.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            {{-- Plan --}}
            <div x-show="tab === 'plan'" x-cloak class="space-y-4">
                @php
                    $currency = $store->currencyCode();
                    $currentPrice = $planConfig['price'][$currency] ?? ($planConfig['price']['JOD'] ?? null);
                @endphp

                <div class="card p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-ink">الخطة والاشتراك</h2>
                            <p class="mt-1 text-[10px] text-muted">حدود خطتك الحالية واستهلاكك هذا الشهر.</p>
                        </div>
                        <span class="rounded-full bg-brand-soft px-3 py-1 text-[11px] font-bold text-brand-dark">{{ $planUsage['label'] }}</span>
                    </div>

                    @if ($planUsage['trial'])
                        <div class="mt-4 rounded-2xl border border-gold/30 bg-gold-soft/70 px-4 py-3 text-[11px] leading-6 text-gold-ink">
                            🎁 الحساب على تجربة Starter مجاناً — باقي <span class="font-bold">{{ $planUsage['trial_days'] }}</span> {{ $planUsage['trial_days'] === 1 ? 'يوم' : 'أيام' }}.
                            المنتجات محدودة بـ12 خلال التجربة، والاشتراك في Starter بيفتحها بلا حد.
                        </div>
                    @endif

                    <dl class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-line/70 bg-canvas/40 p-3.5">
                            <dt class="text-[10px] font-bold text-muted">طلبات الشهر</dt>
                            <dd class="mt-1 font-display text-lg font-bold text-ink">
                                {{ $planUsage['used'] }}
                                <span class="font-sans text-[11px] font-medium text-muted">/ {{ $planUsage['unlimited'] ? 'بلا حد' : $planUsage['limit'] }}</span>
                            </dd>
                        </div>
                        <div class="rounded-2xl border border-line/70 bg-canvas/40 p-3.5">
                            <dt class="text-[10px] font-bold text-muted">المنتجات</dt>
                            <dd class="mt-1 font-display text-lg font-bold text-ink">
                                {{ $productsUsed }}
                                <span class="font-sans text-[11px] font-medium text-muted">/ {{ $productLimit === null ? 'بلا حد' : $productLimit }}</span>
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line/70 bg-canvas/40 px-4 py-3 text-[11px]">
                        <span class="text-muted">{{ $planUsage['trial'] ? 'نهاية التجربة' : 'ينتهي الاشتراك' }}</span>
                        <span class="font-bold text-ink">{{ $planUsage['expires_at']?->translatedFormat('j F Y') ?? 'بلا تاريخ انتهاء' }}</span>
                    </div>

                    @if (! $planUsage['unlimited'] && ! $planUsage['trial'])
                        <div class="mt-4 flex flex-col items-start justify-between gap-3 rounded-2xl bg-gradient-to-bl from-gold-soft/80 to-brand-soft/50 p-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-[11px] font-bold text-ink">ترقية إلى Starter — بلا حد</p>
                                <p class="mt-0.5 text-[10px] text-muted">طلبات ومنتجات بلا حد، سجل الزبائن، والتقارير.</p>
                            </div>
                            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                                @if ($supportLink)
                                    <a href="{{ $supportLink }}" target="_blank" rel="noopener" class="btn-primary btn-sm shrink-0">
                                        <svg class="size-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                                        الترقية عبر واتساب
                                    </a>
                                @endif
                                <a href="{{ route('upgrade') }}" class="btn-secondary btn-sm shrink-0">عرض الخطط والترقية</a>
                            </div>
                        </div>
                    @else
                        @if ($currentPrice)
                            <p class="mt-4 text-[10px] text-muted">
                                قيمة خطتك الحالية: <span class="font-bold text-ink">{{ $currentPrice }} {{ $store->currencySymbol() }}</span> شهرياً.
                            </p>
                        @endif
                    @endif
                </div>

                @if (! empty($comingSoon))
                    <div class="card p-5 sm:p-6">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-bold text-ink">مزايا Pro</h2>
                            <span class="rounded-full bg-violet-50 px-2.5 py-0.5 text-[10px] font-bold text-violet-600 dark:bg-violet-400/15 dark:text-violet-300">قريباً</span>
                        </div>
                        <p class="mt-1 text-[10px] text-muted">هذي المزايا قيد التطوير — ما منبيع شي مش شغال.</p>
                        <ul class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                            @foreach ($comingSoon as $feature)
                                <li class="flex items-center gap-2 rounded-xl border border-line/60 bg-canvas/30 px-3 py-2 text-[11px] text-ink-soft">
                                    <span class="size-1.5 rounded-full bg-violet-400"></span>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Account & security --}}
            <div x-show="tab === 'account'" x-cloak class="space-y-4">
                @if (config('app.demo_mode'))
                    <div class="card p-5 sm:p-6">
                        <h2 class="text-sm font-bold text-ink">الحساب والأمان</h2>
                        <p class="mt-1.5 text-[10px] leading-5 text-muted">
                            تغيير كلمة المرور معطّل في العرض التجريبي حتى تبقى بيانات الدخول المعروضة صالحة.
                        </p>
                    </div>
                @else
                    <form method="POST" action="{{ route('settings.password') }}" class="card p-5 sm:p-6">
                        @csrf
                        @method('PATCH')

                        <h2 class="text-sm font-bold text-ink">كلمة المرور</h2>
                        <p class="mt-1 text-[10px] text-muted">يُفضّل استخدام كلمة مرور قوية لا تقل عن 8 أحرف.</p>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="label" for="current_password">كلمة المرور الحالية</label>
                                <input id="current_password" type="password" name="current_password" class="input" dir="ltr" autocomplete="current-password" required>
                                @error('current_password') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="label" for="new_password">كلمة المرور الجديدة</label>
                                <input id="new_password" type="password" name="password" class="input" dir="ltr" autocomplete="new-password" required>
                                @error('password') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="label" for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="input" dir="ltr" autocomplete="new-password" required>
                            </div>
                        </div>

                        <div class="mt-5 flex justify-end">
                            <button class="btn-primary">تحديث كلمة المرور</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4 lg:sticky lg:top-24">
            <div class="card p-5" x-data="{ copied: false }">
                <h2 class="text-sm font-bold text-ink">رابط متجرك</h2>
                <p class="mt-1 text-[10px] text-muted">هذا الرابط جاهز للمشاركة في إنستغرام أو واتساب.</p>

                <div class="mt-3 rounded-2xl border border-line bg-canvas/50 px-3 py-2.5">
                    <p class="truncate text-[10px] font-bold text-ink-soft" dir="ltr">{{ $storeUrl }}</p>
                </div>

                <div class="mt-3 grid grid-cols-2 gap-2">
                    <button type="button"
                            @click="navigator.clipboard?.writeText(@js($storeUrl)).then(() => { copied = true; setTimeout(() => copied = false, 2000); }).catch(() => {})"
                            class="btn-secondary btn-sm">
                        <span x-text="copied ? 'تم النسخ' : 'نسخ الرابط'">نسخ الرابط</span>
                    </button>
                    <a href="{{ $store->whatsappLink('تفضلوا بزيارة متجرنا: '.$storeUrl) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
                        واتساب
                    </a>
                </div>
            </div>

            <div class="card p-5">
                <h2 class="text-sm font-bold text-ink">ملخص</h2>
                <dl class="mt-3 space-y-2.5 text-[11px]">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">الاستلام من المتجر</dt>
                        <dd class="font-bold {{ $store->pickup_enabled ? 'text-sage' : 'text-muted/60' }}">{{ $store->pickup_enabled ? 'مفعّل' : 'معطّل' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">التوصيل</dt>
                        <dd class="font-bold {{ $store->delivery_enabled ? 'text-sage' : 'text-muted/60' }}">{{ $store->delivery_enabled ? 'مفعّل' : 'معطّل' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">رسوم التوصيل</dt>
                        <dd class="font-bold text-ink-soft">{{ Money::format($store->delivery_fee_fils) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">الحوالة البنكية</dt>
                        <dd class="font-bold {{ $store->hasBankDetails() ? 'text-sage' : 'text-muted/60' }}">{{ $store->hasBankDetails() ? 'مهيأة' : 'غير مهيأة' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted">أقل مدة تحضير</dt>
                        <dd class="font-bold text-ink-soft">{{ $store->lead_time_hours }} ساعة</dd>
                    </div>
                </dl>
            </div>

            @if (config('app.demo_mode'))
                <div class="rounded-2xl bg-gradient-to-bl from-gold-soft/80 to-brand-soft/50 p-3.5">
                    <div class="flex items-center gap-2 text-[10px] font-bold text-gold-ink">
                        <span class="size-1.5 rounded-full bg-gold"></span>
                        عرض تجريبي
                    </div>
                    <p class="mt-1.5 text-[10px] leading-5 text-muted">أي تغيير هنا يظهر في المتجر التجريبي مباشرة، بدون أي تأثير حقيقي.</p>
                </div>
            @endif
        </div>
    </div>
@endsection