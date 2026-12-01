@extends('layouts.dashboard')

@section('title', 'متجرك جاهز')
@section('page-title', 'متجرك جاهز')

@section('content')
    @php
        $steps = [
            ['done' => $hasProduct, 'label' => 'إضافة أول منتج'],
            ['done' => $linkShared, 'label' => 'مشاركة رابط المتجر'],
        ];
        $doneCount = collect($steps)->where('done', true)->count();
        $percent = (int) round($doneCount / count($steps) * 100);
        $firstName = explode(' ', trim(auth()->user()->name))[0];
    @endphp

    <div class="mx-auto max-w-3xl">
        <div class="text-center">
            <span class="inline-flex size-14 items-center justify-center rounded-3xl bg-brand-soft text-2xl">🎉</span>
            <h1 class="mt-4 font-display text-[2rem] font-bold leading-tight text-ink sm:text-[2.3rem]">
                متجرك جاهز يا {{ $firstName }}!
            </h1>
            <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-muted">
                أصبح لمتجر «{{ $store->name }}» رابط خاص. باقي خطوتان صغيرتان لاكتمال الجاهزية لاستقبال أول طلب.
            </p>
        </div>

        {{-- Progress checklist --}}
        <div class="card mt-6 p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-bold text-ink">خطواتك الأولى</p>
                <span class="text-[11px] font-bold text-muted">{{ $doneCount }}/{{ count($steps) }}</span>
            </div>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-canvas">
                <div class="h-full rounded-full bg-brand transition-all" style="width: {{ $percent }}%"></div>
            </div>
            <ul class="mt-4 space-y-2.5">
                @foreach ($steps as $step)
                    <li class="flex items-center gap-3 text-sm">
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-full {{ $step['done'] ? 'bg-sage text-white' : 'border border-line bg-surface text-muted' }}">
                            @if ($step['done'])
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            @else
                                <span class="text-[10px] font-bold">•</span>
                            @endif
                        </span>
                        <span class="{{ $step['done'] ? 'text-muted line-through' : 'font-bold text-ink' }}">{{ $step['label'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Store link + share --}}
        <div class="card mt-4 p-5">
            <p class="text-sm font-bold text-ink">رابط متجرك</p>
            <p class="mt-1 text-[11px] text-muted">نسخ الرابط أو مشاركته مباشرة على واتساب.</p>
            @include('partials.share-buttons', [
                'store' => $store,
                'storeUrl' => $storeUrl,
                'whatsappShareUrl' => $whatsappShareUrl,
            ])
        </div>

        {{-- First product --}}
        @if (! $hasProduct)
            <div class="card mt-4 p-5">
                <p class="text-sm font-bold text-ink">إضافة أول منتج</p>
                <p class="mt-1 text-[11px] leading-5 text-muted">
                    كتابة الاسم والسعر — الصورة اختيارية. سيظهر المنتج مباشرةً في واجهة المتجر.
                </p>

                <form method="POST" action="{{ route('onboarding.product') }}" enctype="multipart/form-data" class="mt-4 grid gap-3 sm:grid-cols-2">
                    @csrf

                    <div class="sm:col-span-2">
                        <label for="name" class="label">اسم المنتج</label>
                        <input id="name" name="name" value="{{ old('name') }}" required
                               class="input py-3" placeholder="مثال: كيكة عسل">
                        @error('name')<p class="mt-1 text-[11px] font-bold text-danger">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="price" class="label">السعر ({{ $store->currencySymbol() }})</label>
                        <input id="price" name="price" type="number" step="0.001" min="0.1" inputmode="decimal"
                               value="{{ old('price') }}" required class="input py-3" placeholder="12">
                        @error('price')<p class="mt-1 text-[11px] font-bold text-danger">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="image_file" class="label">صورة <span class="text-muted/70">(اختياري)</span></label>
                        <input id="image_file" name="image_file" type="file" accept="image/*" class="input py-2.5">
                        @error('image_file')<p class="mt-1 text-[11px] font-bold text-danger">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="btn-primary w-full py-3">إضافة المنتج</button>
                    </div>
                </form>
            </div>
        @else
            <div class="card mt-4 flex flex-wrap items-center gap-3 p-5">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-2xl bg-sage-soft text-sage">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-ink">تمت إضافة «{{ $firstProduct?->name }}»</p>
                    <p class="mt-0.5 text-[11px] text-muted">ظاهر الآن في المتجر.</p>
                </div>
                <a href="{{ route('storefront.home', $store) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">عرض المتجر</a>
                <a href="{{ route('products.create') }}" class="btn-secondary btn-sm">إضافة المزيد</a>
            </div>
        @endif

        <div class="mt-6 text-center">
            <a href="{{ route('dashboard') }}" class="{{ $onboardingComplete ? 'btn-primary px-6 py-3' : 'text-[11px] font-bold text-muted transition hover:text-ink' }}">
                {{ $onboardingComplete ? 'متابعة إلى لوحة التحكم' : 'تخطي الآن' }}
            </a>
        </div>
    </div>
@endsection
