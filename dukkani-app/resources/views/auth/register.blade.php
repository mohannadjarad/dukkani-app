@extends('layouts.auth')

@section('title', 'إنشاء متجر')

@section('content')
    @php
        $host = preg_replace('#^https?://#', '', rtrim((string) config('app.url'), '/'));
        $host = $host !== '' ? $host : request()->getHost();
    @endphp

    <div class="mb-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-brand-soft px-3.5 py-1.5 text-[11px] font-bold text-brand-dark">
            <span class="size-1.5 rounded-full bg-brand"></span>
            مرحباً بك في دكّاني
        </span>
        <h1 class="mt-5 font-display text-[2.4rem] font-bold leading-tight text-ink">متجرك يبدأ من هنا</h1>
        <p class="mt-3 text-sm leading-7 text-muted">
            إنشاء الحساب والمتجر في خطوة واحدة. {{ (int) config('plans.trial_days', 3) }} أيام تجربة مجانية، بدون بطاقة، وبدون أي التزام.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-danger/20 bg-danger-soft px-4 py-3.5 text-sm text-danger">
            <svg class="mt-0.5 size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 2.35 17.6A1.5 1.5 0 0 0 3.65 20h16.7a1.5 1.5 0 0 0 1.3-2.4L13.7 3.86a1.5 1.5 0 0 0-2.6 0Z"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}"
          x-data="{
              loading: false,
              storeName: @js(old('store_name', '')),
              slug: @js(old('slug', '')),
              slugTouched: @js((bool) old('slug')),
              country: @js(old('country_code', '962')),
              storeType: @js(old('store_type', 'general')),
              examples: @js($examples),
              slugify(value) {
                  return value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
              },
              get autoSlug() { return this.slugify(this.storeName); },
              get preview() { return this.slug || this.autoSlug; },
              syncSlug(value) {
                  if (! this.slugTouched) {
                      this.slug = this.slugify(value);
                  }
              },
              onSlugInput(event) {
                  const cleaned = this.slugify(event.target.value);
                  this.slug = cleaned;
                  this.slugTouched = cleaned.length > 0;
                  event.target.value = cleaned;
              }
          }"
          x-on:pageshow.window="loading = false"
          @submit="loading = true"
          class="space-y-5">
        @csrf

        {{-- Bots fill this; people never see it. --}}
        <div class="sr-only" aria-hidden="true">
            <label for="website">Website</label>
            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" value="{{ old('website') }}">
        </div>

        <section class="rounded-3xl border border-line/80 bg-elevated/70 p-5 shadow-[var(--shadow-soft)]">
            <div class="mb-5 flex items-start gap-3">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-soft text-xs font-bold text-brand-dark">1</span>
                <div>
                    <h2 class="text-sm font-bold text-ink">حسابك</h2>
                    <p class="mt-1 text-[11px] leading-5 text-muted">بيانات الدخول إلى لوحة التحكم.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="name" class="label">اسمك الكامل</label>
                    <input id="name" name="name" type="text" autocomplete="name" required
                           value="{{ old('name') }}" class="input" placeholder="مثال: أمل العبادي">
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="label">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" dir="ltr" autocomplete="email" required
                           value="{{ old('email') }}" class="input text-left" placeholder="name@example.com">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div x-data="{ show: false }">
                    <div class="mb-2 flex items-center justify-between">
                        <label for="password" class="label mb-0">كلمة المرور</label>
                        <button type="button" @click="show = !show" class="text-[11px] font-bold text-brand hover:text-brand-dark" x-text="show ? 'إخفاء' : 'إظهار'"></button>
                    </div>
                    <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="new-password" required
                           class="input" placeholder="8 أحرف على الأقل، مع رقم">
                    <p class="mt-1.5 text-[11px] leading-5 text-muted/80">8 أحرف على الأقل، وتحتوي على حرف ورقم.</p>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="label">تأكيد كلمة المرور</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                           class="input" placeholder="تأكيد كلمة المرور">
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-line/80 bg-elevated/70 p-5 shadow-[var(--shadow-soft)]">
            <div class="mb-5 flex items-start gap-3">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-soft text-xs font-bold text-brand-dark">2</span>
                <div>
                    <h2 class="text-sm font-bold text-ink">متجرك</h2>
                    <p class="mt-1 text-[11px] leading-5 text-muted">هذه معاينة ما يراه العملاء على رابط المتجر.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="label">شو بتبيع؟</p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        @foreach ($storeTypes as $type)
                            <label class="group flex cursor-pointer items-start gap-3 rounded-2xl border border-line/80 bg-canvas/40 p-3.5 transition hover:border-brand/30 has-[:checked]:border-brand has-[:checked]:bg-brand-soft/50 has-[:checked]:ring-1 has-[:checked]:ring-brand/15">
                                <input type="radio" name="store_type" value="{{ $type->value }}" x-model="storeType" @checked(old('store_type', 'general') === $type->value) class="sr-only">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-elevated text-muted transition group-has-[:checked]:bg-brand group-has-[:checked]:text-white">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $type->icon() }}"/></svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-[12px] font-bold text-ink">{{ $type->label() }}</span>
                                        <span class="size-3.5 shrink-0 rounded-full border border-line bg-elevated transition group-has-[:checked]:border-brand group-has-[:checked]:bg-brand"></span>
                                    </span>
                                    <span class="mt-0.5 block text-[10px] leading-5 text-muted">{{ $type->description() }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-2 text-[10px] leading-5 text-muted/70">
                        <span x-show="storeType === 'food'">سنطلب من العميل اختيار موعد الاستلام أو التوصيل حسب مدة التحضير.</span>
                        <span x-show="storeType !== 'food'" x-cloak>سنفعّل الطلب الفوري والدفع عند الاستلام — بدون اختيار موعد.</span>
                        كل شيء قابل للتغيير لاحقاً من الإعدادات.
                    </p>
                    @error('store_type')
                        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="store_name" class="label">اسم المتجر</label>
                    <input id="store_name" name="store_name" type="text" required
                           value="{{ old('store_name') }}" x-model="storeName" @input="syncSlug($event.target.value)"
                           class="input" placeholder="مثال: ليلى ستايل أو حلويات أم عمار">
                    @error('store_name')
                        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="label">
                        رابط المتجر
                        <span class="font-normal text-muted/70">(اختياري)</span>
                    </label>
                    <input id="slug" name="slug" type="text" dir="ltr" inputmode="url"
                           pattern="[a-z0-9]+(-[a-z0-9]+)*"
                           :value="slug" @input="onSlugInput($event)"
                           class="input text-left" placeholder="ammar-sweets">
                    <div class="mt-2 flex items-center gap-2 rounded-xl border border-line/70 bg-canvas/60 px-3 py-2 text-[11px] text-muted">
                        <svg class="size-3.5 shrink-0 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>
                        <span dir="ltr" class="truncate font-medium text-ink-soft">{{ $host }}/s/<span x-text="preview || '...'"></span></span>
                    </div>
                    <p class="mt-1.5 text-[11px] leading-5 text-muted/80">اتركيه فارغاً وسنولّد رابطاً إنجليزياً من اسم متجرك.</p>
                    @error('slug')
                        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="whatsapp" class="label">رقم واتساب المتجر</label>
                    <input id="whatsapp" name="whatsapp" type="tel" dir="ltr" inputmode="tel" autocomplete="tel" required
                           value="{{ old('whatsapp') }}" :placeholder="examples[country] || '07 9111 1001'"
                           class="input text-left">
                    <p class="mt-1.5 text-[11px] leading-5 text-muted/80">سيظهر للعملاء للتواصل مع المتجر وتأكيد الطلبات.</p>
                    @error('whatsapp')
                        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="country_code" class="label">الدولة</label>
                        <select id="country_code" name="country_code" x-model="country" class="select" required>
                            @foreach ($countries as $dial => $label)
                                <option value="{{ $dial }}" @selected(old('country_code', '962') === (string) $dial)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('country_code')
                            <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="city" class="label">المدينة</label>
                        <input id="city" name="city" type="text" required value="{{ old('city') }}" class="input" placeholder="مثال: الرياض أو القاهرة">
                        @error('city')
                            <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </section>

        <div>
            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-line/70 bg-elevated/50 px-4 py-3.5 text-xs leading-6 text-muted">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required
                       class="mt-0.5 size-4 shrink-0 rounded border-line text-brand focus:ring-brand/20">
                <span>
                    أوافق على
                    @if (Route::has('terms'))
                        <a href="{{ route('terms') }}" target="_blank" rel="noopener" class="font-bold text-brand underline decoration-brand/30 underline-offset-2">شروط الاستخدام</a>
                    @else
                        <span class="font-bold text-ink-soft">شروط الاستخدام</span>
                    @endif
                    و
                    @if (Route::has('privacy'))
                        <a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="font-bold text-brand underline decoration-brand/30 underline-offset-2">سياسة الخصوصية</a>
                    @else
                        <span class="font-bold text-ink-soft">سياسة الخصوصية</span>
                    @endif
                    ، وأؤكد أن بياناتي صحيحة.
                </span>
            </label>
            @error('terms')
                <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-3 pt-1">
            <x-loading-button label="إنشاء متجر مجاني" loading-label="جارٍ إنشاء المتجر…" class="w-full py-3.5">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            </x-loading-button>
            <p class="text-center text-[11px] leading-5 text-muted/80">{{ (int) config('plans.trial_days', 3) }} أيام تجربة مجانية، بدون بطاقة. يمكنك تغيير كل شيء لاحقاً.</p>
        </div>
    </form>

    <p class="mt-7 text-center text-sm text-muted">
        لديك حساب بالفعل؟
        <a href="{{ route('login') }}" class="font-bold text-brand hover:text-brand-dark">تسجيل الدخول</a>
    </p>
@endsection
