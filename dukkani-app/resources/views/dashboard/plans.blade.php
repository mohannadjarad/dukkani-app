@extends('layouts.dashboard')

@php
    $planKey = $planUsage['plan'];
    $onTrial = $planUsage['trial'];
    $onPro = ! $onTrial && $planKey === 'pro';
    $onStarter = ! $onTrial && $planKey === 'starter';
    $onFree = ! $onTrial && ! $onStarter && ! $onPro;

    $steps = [
        [
            'key' => 'trial',
            'title' => 'تجربة Starter',
            'length' => $trialDays.' أيام',
            'desc' => 'مزايا Starter مفتوحة، والمنتجات بحد '.$freeProductLimit.' منتجاً.',
            'active' => $onTrial,
        ],
        [
            'key' => 'free',
            'title' => 'الخطة المجانية',
            'length' => 'دائمة',
            'desc' => 'حتى '.$freeOrderLimit.' طلباً و'.$freeProductLimit.' منتجاً شهرياً.',
            'active' => $onFree,
        ],
        [
            'key' => 'starter',
            'title' => 'Starter',
            'length' => $starterPrice.' '.$symbol.' / شهرياً',
            'desc' => 'طلبات ومنتجات بلا حد، مع سجل الزبائن والتقارير.',
            'active' => $onStarter,
        ],
    ];

    if ($onPro) {
        $steps[] = [
            'key' => 'pro',
            'title' => 'Pro',
            'length' => 'خطة سابقة',
            'desc' => 'كل المزايا مفتوحة. لم تعد Pro معروضة للبيع.',
            'active' => true,
        ];
    }
@endphp

@section('title', 'الخطط والترقية')
@section('page-title', 'الخطط والترقية')

@section('content')
    <div class="mx-auto max-w-3xl space-y-5">
        <div class="card p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="font-display text-xl font-bold text-ink">خطتك الحالية</h1>
                    <p class="mt-1 text-[11px] text-muted">
                        {{ $planUsage['used'] }} طلباً هذا الشهر
                        @if ($planUsage['unlimited'])
                            — بلا حد
                        @else
                            من أصل {{ $planUsage['limit'] }}
                        @endif
                    </p>
                </div>
                <span class="rounded-full bg-brand-soft px-3 py-1 text-[11px] font-bold text-brand-dark">{{ $planUsage['label'] }}</span>
            </div>

            @if ($onTrial)
                <div class="mt-4 rounded-2xl border border-gold/30 bg-gold-soft/70 px-4 py-3 text-[11px] leading-6 text-[#7a5a22]">
                    🎁 الخطة الحالية: تجربة Starter مجاناً — باقي
                    <span class="font-bold">{{ $planUsage['trial_days'] }}</span>
                    {{ $planUsage['trial_days'] === 1 ? 'يوم' : 'أيام' }}.
                    بعدها ينتقل المتجر تلقائياً إلى الخطة المجانية بحدودها، دون حذف أي منتج أو طلب.
                </div>
            @elseif ($onPro)
                <div class="mt-4 rounded-2xl border border-sage/30 bg-sage-soft/70 px-4 py-3 text-[11px] leading-6 text-sage">
                    ✓ خطتك الحالية Pro وكل المزايا مفتوحة. لم تعد هذه الخطة معروضة للبيع،
                    ويمكن البقاء عليها أو الانتقال إلى Starter.
                </div>
            @elseif ($onStarter)
                <div class="mt-4 rounded-2xl border border-sage/30 bg-sage-soft/70 px-4 py-3 text-[11px] leading-6 text-sage">
                    ✓ خطتك مفتوحة بلا حدود. تنتهي في
                    <span class="font-bold">{{ $planUsage['expires_at']?->translatedFormat('j F Y') ?? '—' }}</span>.
                </div>
            @else
                <div class="mt-4 rounded-2xl border border-line/70 bg-canvas/50 px-4 py-3 text-[11px] leading-6 text-muted">
                    المتجر يعمل بحدود الخطة المجانية. الترقية إلى Starter تفتح الطلبات والمنتجات بلا حد
                    وتضيف سجل الزبائن والتقارير.
                </div>
            @endif
        </div>

        {{-- The ladder --}}
        <div class="card p-5 sm:p-6">
            <h2 class="text-sm font-bold text-ink">كيف تتدرّج الخطط؟</h2>
            <p class="mt-1 text-[10px] text-muted">الانتقال تلقائي إلى الخطوة التالية عند انتهاء التجربة أو الاشتراك.</p>

            <ol class="mt-4 grid gap-3 {{ $onPro ? 'sm:grid-cols-2 lg:grid-cols-4' : 'sm:grid-cols-3' }}">
                @foreach ($steps as $index => $step)
                    <li class="rounded-2xl border p-4 {{ $step['active'] ? 'border-brand/40 bg-brand-soft/40' : 'border-line/70 bg-canvas/40' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex size-7 items-center justify-center rounded-full text-[11px] font-bold {{ $step['active'] ? 'bg-brand text-white' : 'bg-surface text-muted ring-1 ring-line' }}">{{ $index + 1 }}</span>
                            @if ($step['active'])
                                <span class="rounded-full bg-brand px-2 py-0.5 text-[9px] font-bold text-white">الخطة الحالية</span>
                            @endif
                        </div>
                        <p class="mt-3 text-[12px] font-bold text-ink">{{ $step['title'] }}</p>
                        <p class="mt-0.5 text-[10px] font-bold text-brand">{{ $step['length'] }}</p>
                        <p class="mt-1.5 text-[10px] leading-5 text-muted">{{ $step['desc'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- Starter offer --}}
        <div class="relative overflow-hidden rounded-[1.75rem] border border-brand/25 bg-gradient-to-bl from-brand-soft/80 via-surface to-gold-soft/40 p-5 shadow-soft sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-display text-xl font-bold text-ink">Starter</h2>
                    <p class="mt-1 text-[11px] text-muted">للمتاجر التي كبرت طلباتها.</p>
                </div>
                <p class="font-display text-2xl font-bold text-ink">{{ $starterPrice }} <span class="font-sans text-xs font-medium text-muted">{{ $symbol }} / شهرياً</span></p>
            </div>

            <ul class="mt-4 grid gap-2 text-[11px] text-ink-soft sm:grid-cols-2">
                <li class="flex items-center gap-2"><span class="text-sage">✓</span> طلبات بلا حد</li>
                <li class="flex items-center gap-2"><span class="text-sage">✓</span> منتجات بلا حد</li>
                <li class="flex items-center gap-2"><span class="text-sage">✓</span> سجل الزبائن</li>
                <li class="flex items-center gap-2"><span class="text-sage">✓</span> التقارير والتحليلات</li>
            </ul>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                @if ($supportLink)
                    <a href="{{ $supportLink }}" target="_blank" rel="noopener" class="btn-primary w-full sm:w-auto">
                        <svg class="size-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                        الترقية عبر واتساب
                    </a>
                @endif
                <a href="{{ route('dashboard') }}" class="btn-secondary w-full sm:w-auto">رجوع للوحة التحكم</a>
            </div>

            <p class="mt-3 text-[10px] leading-5 text-muted">
                التفعيل يدوي بعد الدفع. إرسال إثبات التحويل على واتساب يفتح Starter خلال يوم عمل.
            </p>
        </div>

        {{-- Payment details --}}
        <div class="card p-5 sm:p-6">
            <h2 class="text-sm font-bold text-ink">طرق الدفع</h2>
            <p class="mt-1 text-[10px] text-muted">اختيار الطريقة الأنسب، ثم إرسال الإشعار على واتساب.</p>

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-line/70 bg-canvas/40 p-4">
                    <p class="text-[11px] font-bold text-ink">CliQ — الأردن</p>
                    @if (filled($billing['cliq_alias'] ?? null))
                        <p class="mt-2 text-[11px] text-muted">الاسم المستعار:</p>
                        <p class="mt-0.5 font-bold text-ink" dir="ltr">{{ $billing['cliq_alias'] }}</p>
                    @else
                        <p class="mt-2 text-[11px] leading-6 text-muted">التواصل معنا على واتساب للحصول على اسم CliQ الحالي.</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-line/70 bg-canvas/40 p-4">
                    <p class="text-[11px] font-bold text-ink">تحويل بنكي</p>
                    @if (filled($billing['bank_iban'] ?? null) || filled($billing['bank_name'] ?? null))
                        @if (filled($billing['bank_name'] ?? null))
                            <p class="mt-2 text-[11px] text-muted">البنك: <span class="font-bold text-ink">{{ $billing['bank_name'] }}</span></p>
                        @endif
                        @if (filled($billing['bank_account_name'] ?? null))
                            <p class="mt-1 text-[11px] text-muted">اسم الحساب: <span class="font-bold text-ink">{{ $billing['bank_account_name'] }}</span></p>
                        @endif
                        @if (filled($billing['bank_iban'] ?? null))
                            <p class="mt-1 text-[11px] text-muted">IBAN:</p>
                            <p class="mt-0.5 font-bold text-ink" dir="ltr">{{ $billing['bank_iban'] }}</p>
                        @endif
                    @else
                        <p class="mt-2 text-[11px] leading-6 text-muted">التواصل معنا على واتساب للحصول على تفاصيل التحويل.</p>
                    @endif
                </div>
            </div>

            <p class="mt-4 text-[10px] leading-5 text-muted/80">
                بإتمام الدفع تكون الموافقة على
                <a href="{{ route('terms') }}" class="font-bold text-brand underline underline-offset-2">شروط الاستخدام</a>
                و
                <a href="{{ route('privacy') }}" class="font-bold text-brand underline underline-offset-2">سياسة الخصوصية</a>.
            </p>
        </div>
    </div>
@endsection
