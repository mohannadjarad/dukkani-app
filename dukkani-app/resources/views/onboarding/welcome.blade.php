@extends('layouts.dashboard')

@section('title', 'إعداد المتجر')
@section('page-title', $step === 'done' ? 'تم الإعداد' : 'إعداد المتجر')

@section('content')
    @php
        $labels = [
            'store' => 'صورة المتجر',
            'location' => 'موقع المتجر',
            'product' => 'أول منتج',
            'share' => 'شارك الرابط',
        ];
        $isFinal = $step === 'done';
        $currentIndex = $isFinal ? count($steps) : (int) $stepIndex;
        $progress = $isFinal ? 100 : (int) round($currentIndex / count($steps) * 100);
        $firstName = explode(' ', trim(auth()->user()->name))[0];
    @endphp

    <div class="mx-auto max-w-3xl">
        <div class="text-center">
            <span class="inline-flex size-14 items-center justify-center rounded-3xl bg-brand-soft text-2xl">{{ $isFinal ? '✅' : '🎉' }}</span>
            <h1 class="mt-4 font-display text-[1.9rem] font-bold leading-tight text-ink sm:text-[2.25rem]">
                {{ $isFinal ? 'تم إعداد متجرك' : 'متجرك جاهز' }}{{ $firstName ? ' يا '.$firstName : '' }}!
            </h1>
            <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-muted">
                @if ($isFinal)
                    متجر «{{ $store->name }}» جاهز لاستقبال الطلبات، ورابطه الخاص يعمل الآن.
                @else
                    أصبح لمتجر «{{ $store->name }}» رابط خاص. أكمل الخطوات التالية لتبدأ باستقبال أول طلب.
                @endif
            </p>

            <a href="{{ $storeUrl }}" target="_blank" rel="noopener"
               class="mt-4 inline-flex max-w-full items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-[11px] font-bold text-ink-soft transition hover:border-brand/30 hover:text-ink">
                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25"/></svg>
                <span class="truncate" dir="ltr">{{ $storeUrl }}</span>
            </a>
        </div>

        @if ($isFinal)
            {{-- Summary + next actions --}}
            <div class="card mt-6 p-5 sm:p-6">
                <ul class="space-y-3">
                    @foreach ([
                        ['done' => true, 'label' => 'تم إنشاء رابط المتجر'],
                        ['done' => $store->logo_path !== null, 'label' => 'شعار المتجر'],
                        ['done' => filled($store->address), 'label' => 'موقع المتجر وطريقة التواصل'],
                        ['done' => $hasProduct, 'label' => 'إضافة أول منتج'],
                        ['done' => $linkShared, 'label' => 'مشاركة رابط المتجر'],
                    ] as $row)
                        <li class="flex items-center gap-3 text-sm">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full {{ $row['done'] ? 'bg-sage text-white' : 'border border-line bg-surface text-muted' }}">
                                @if ($row['done'])
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                @else
                                    <span class="text-[10px] font-bold">•</span>
                                @endif
                            </span>
                            <span class="{{ $row['done'] ? 'text-ink-soft' : 'text-muted' }}">{{ $row['label'] }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6 grid gap-2 sm:grid-cols-2">
                    <a href="{{ route('dashboard') }}" class="btn-primary py-3">الدخول إلى لوحة التحكم</a>
                    <a href="{{ $storeUrl }}" target="_blank" rel="noopener" class="btn-secondary py-3">عرض المتجر</a>
                </div>

                <a href="{{ route('onboarding.show', ['step' => 'store']) }}" class="mt-3 block text-center text-[11px] font-bold text-muted transition hover:text-ink">
                    العودة لتعديل إعدادات المتجر
                </a>
            </div>
        @else
            {{-- Progress --}}
            <div class="card mt-6 p-4 sm:p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-bold text-muted">الخطوة {{ min($currentIndex + 1, count($steps)) }} من {{ count($steps) }}</p>
                    <span class="text-[11px] font-bold text-brand-dark">{{ $progress }}%</span>
                </div>
                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-canvas">
                    <div class="h-full rounded-full bg-brand transition-all" style="width: {{ $progress }}%"></div>
                </div>
                <ol class="mt-4 flex items-start justify-between gap-1">
                    @foreach ($steps as $index => $key)
                        @php $state = $index < $currentIndex ? 'done' : ($index === $currentIndex ? 'current' : 'todo'); @endphp
                        <li class="flex min-w-0 flex-1 flex-col items-center gap-1.5 text-center">
                            <span class="flex size-7 items-center justify-center rounded-full text-[11px] font-bold {{ $state === 'done' ? 'bg-sage text-white' : ($state === 'current' ? 'bg-brand text-white' : 'border border-line bg-surface text-muted') }}">
                                @if ($state === 'done')
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </span>
                            <span class="text-[10px] font-bold leading-tight {{ $state === 'current' ? 'text-ink' : 'text-muted' }}">{{ $labels[$key] }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Step: store name + picture --}}
            @if ($step === 'store')
                <form method="POST" action="{{ route('onboarding.store') }}" enctype="multipart/form-data" class="card mt-4 p-5 sm:p-6">
                    @csrf

                    <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-start">
                        <x-store-logo :store="$store" size="size-20" radius="rounded-3xl" text="text-3xl" tone="soft" class="shrink-0" />
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-ink">شعار المتجر</p>
                            <p class="mt-1 text-[11px] leading-5 text-muted">صورة مربعة واضحة. اختيارية — يمكنك إضافتها لاحقاً من الإعدادات.</p>
                            <input id="logo_file" name="logo_file" type="file" accept="image/*" class="input mt-3 py-2.5">
                            @error('logo_file')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="name" class="label">اسم المتجر</label>
                        <input id="name" name="name" value="{{ old('name', $store->name) }}" required class="input py-3">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-4">
                        <label for="tagline" class="label">وصف قصير <span class="text-muted/70">(اختياري)</span></label>
                        <input id="tagline" name="tagline" value="{{ old('tagline', $store->tagline) }}" maxlength="160" class="input py-3" placeholder="مثال: حلويات منزلية طازجة كل يوم">
                        @error('tagline')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('dashboard') }}" class="text-center text-[11px] font-bold text-muted transition hover:text-ink sm:text-start">تخطّي الإعداد الآن</a>
                        <button type="submit" class="btn-primary w-full py-3 sm:w-auto sm:px-8">التالي</button>
                    </div>
                </form>
            @endif

            {{-- Step: location + contact --}}
            @if ($step === 'location')
                <form method="POST" action="{{ route('onboarding.location') }}" class="card mt-4 p-5 sm:p-6">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="city" class="label">المدينة</label>
                            <input id="city" name="city" value="{{ old('city', $store->city) }}" required class="input py-3">
                            @error('city')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="address" class="label">العنوان أو الحي <span class="text-muted/70">(اختياري)</span></label>
                            <input id="address" name="address" value="{{ old('address', $store->address) }}" class="input py-3" placeholder="مثال: شارع المدينة، قرب المسجد">
                            @error('address')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="phone" class="label">رقم الهاتف</label>
                            <input id="phone" name="phone" value="{{ old('phone', $store->phone) }}" dir="ltr" required class="input py-3 text-end">
                            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="whatsapp" class="label">رقم واتساب الطلبات</label>
                            <input id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $store->whatsapp) }}" dir="ltr" class="input py-3 text-end">
                            @error('whatsapp')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-5 text-muted">يظهر رقم الواتساب للعميل في زر «تواصل» داخل المتجر.</p>

                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('onboarding.show', ['step' => 'store']) }}" class="text-center text-[11px] font-bold text-muted transition hover:text-ink sm:text-start">السابق</a>
                        <button type="submit" class="btn-primary w-full py-3 sm:w-auto sm:px-8">التالي</button>
                    </div>
                </form>
            @endif

            {{-- Step: first product --}}
            @if ($step === 'product')
                @if (! $hasProduct)
                    <form method="POST" action="{{ route('onboarding.product') }}" enctype="multipart/form-data" class="card mt-4 p-5 sm:p-6">
                        @csrf
                        <input type="hidden" name="step" value="share">

                        <p class="text-sm font-bold text-ink">إضافة أول منتج</p>
                        <p class="mt-1 text-[11px] leading-5 text-muted">كتابة الاسم والسعر — الصورة اختيارية. سيظهر المنتج مباشرة في واجهة المتجر.</p>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="name" class="label">اسم المنتج</label>
                                <input id="name" name="name" value="{{ old('name') }}" required class="input py-3" placeholder="مثال: كيكة عسل">
                                @error('name')<p class="field-error">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="price" class="label">السعر ({{ $store->currencySymbol() }})</label>
                                <input id="price" name="price" type="number" step="0.001" min="0.1" inputmode="decimal" value="{{ old('price') }}" required class="input py-3" placeholder="12">
                                @error('price')<p class="field-error">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="image_file" class="label">صورة <span class="text-muted/70">(اختياري)</span></label>
                                <input id="image_file" name="image_file" type="file" accept="image/*" class="input py-2.5">
                                @error('image_file')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <a href="{{ route('onboarding.show', ['step' => 'location']) }}" class="text-center text-[11px] font-bold text-muted transition hover:text-ink sm:text-start">السابق</a>
                            <button type="submit" class="btn-primary w-full py-3 sm:w-auto sm:px-8">التالي</button>
                        </div>
                    </form>
                @else
                    <div class="card mt-4 p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-2xl bg-sage-soft text-sage">
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-ink">تمت إضافة «{{ $firstProduct?->name }}»</p>
                                <p class="mt-0.5 text-[11px] text-muted">ظاهر الآن في المتجر.</p>
                            </div>
                            <a href="{{ route('products.create') }}" class="btn-secondary btn-sm">إضافة المزيد</a>
                        </div>

                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <a href="{{ route('onboarding.show', ['step' => 'location']) }}" class="text-center text-[11px] font-bold text-muted transition hover:text-ink sm:text-start">السابق</a>
                            <a href="{{ route('onboarding.show', ['step' => 'share']) }}" class="btn-primary w-full py-3 text-center sm:w-auto sm:px-8">التالي</a>
                        </div>
                    </div>
                @endif
            @endif

            {{-- Step: share the link --}}
            @if ($step === 'share')
                <div class="card mt-4 p-5 sm:p-6">
                    <p class="text-sm font-bold text-ink">رابط متجرك</p>
                    <p class="mt-1 text-[11px] leading-5 text-muted">انسخ الرابط أو شاركه مباشرة على واتساب مع عملائك.</p>

                    @include('partials.share-buttons', [
                        'store' => $store,
                        'storeUrl' => $storeUrl,
                        'whatsappShareUrl' => $whatsappShareUrl,
                    ])

                    <form method="POST" action="{{ route('onboarding.shared') }}" class="mt-5">
                        @csrf
                        <input type="hidden" name="step" value="done">
                        <button type="submit" class="btn-primary w-full py-3">التالي</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('onboarding.show', ['step' => 'product']) }}" class="text-[11px] font-bold text-muted transition hover:text-ink">السابق</a>
                    </div>
                </div>
            @endif
        @endif

        @if (! $isFinal)
            <div class="mt-6 text-center">
                <a href="{{ route('dashboard') }}" class="text-[11px] font-bold text-muted transition hover:text-ink">
                    {{ $onboardingComplete ? 'متابعة إلى لوحة التحكم' : 'تخطّي الآن' }}
                </a>
            </div>
        @endif
    </div>
@endsection
