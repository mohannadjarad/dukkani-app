@php
    $supportNumber = (string) config('plans.support.whatsapp');
    $supportStore = $store ?? null;
    $supportMessage = $supportStore
        ? 'مرحباً، أحتاج مساعدة في متجر «'.$supportStore->name.'» على دكّاني.'
        : 'مرحباً، أحتاج مساعدة في حسابي على دكّاني.';
    $supportLink = $supportNumber
        ? \App\Support\Phone::whatsappLink($supportNumber, $supportMessage)
        : null;
@endphp

@if ($supportLink)
    <p style="margin:0;padding-top:16px;border-top:1px solid #f1e7d8;font-size:13px;color:#8a7a6a;">
        للمساعدة، يمكن المراسلة على <a href="{{ $supportLink }}" style="color:#8e4425;font-weight:bold;">واتساب الدعم</a>.
    </p>
@endif
