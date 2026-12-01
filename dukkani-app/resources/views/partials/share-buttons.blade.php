@php
    // Reused by the onboarding screen and the dashboard share card. Accepts an
    // optional $storeUrl / $whatsappShareUrl, otherwise derives them.
    $shareUrl = $storeUrl ?? route('storefront.home', $store);
    $whatsappShareUrl = $whatsappShareUrl ?? $store->whatsappLink('تفضلوا بزيارة متجرنا: '.$shareUrl);
@endphp

<div class="mt-3 rounded-2xl border border-line bg-canvas/50 px-3 py-2.5">
    <p class="truncate text-[11px] font-bold text-ink-soft" dir="ltr">{{ $shareUrl }}</p>
</div>

<div class="mt-3 grid grid-cols-2 gap-2">
    {{-- Copy works without JavaScript: the button still submits and stamps
         shared_at; with JS the link is copied first via the click handler. --}}
    <form method="POST" action="{{ route('onboarding.shared') }}">
        @csrf
        <button type="submit"
                @click="navigator.clipboard?.writeText(@js($shareUrl))"
                class="btn-secondary btn-sm w-full">
            نسخ الرابط
        </button>
    </form>

    {{-- A plain form POST opens WhatsApp even with JavaScript disabled: the
         controller stamps shared_at then redirects to the wa.me link. --}}
    <form method="POST" action="{{ route('onboarding.shared') }}" target="_blank">
        @csrf
        <input type="hidden" name="next" value="{{ $whatsappShareUrl }}">
        <button type="submit" class="btn-secondary btn-sm w-full">مشاركة على واتساب</button>
    </form>
</div>
