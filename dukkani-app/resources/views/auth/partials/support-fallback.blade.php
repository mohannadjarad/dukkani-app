@php
    $supportNumber = (string) config('plans.support.whatsapp');
    $supportLink = $supportNumber
        ? \App\Support\Phone::whatsappLink($supportNumber, 'مرحباً، أحتاج مساعدة للدخول إلى حسابي في دكّاني.')
        : null;
@endphp

@if ($supportLink)
    <div class="mt-6 rounded-2xl border border-line/70 bg-elevated/50 px-4 py-3.5 text-center text-[11px] leading-6 text-muted">
        تعذّر تسجيل الدخول؟ يمكن المراسلة على
        <a href="{{ $supportLink }}" target="_blank" rel="noopener" class="font-bold text-brand hover:text-brand-dark">واتساب الدعم</a>.
    </div>
@endif
