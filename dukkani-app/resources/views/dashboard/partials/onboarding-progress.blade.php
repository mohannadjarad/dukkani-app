@php
    // Mirrors the four screens of the setup wizard so the dashboard card and
    // the /dashboard/welcome flow always agree on what is left to do.
    $steps = [
        ['done' => $store->logo_path !== null, 'label' => 'صورة المتجر'],
        ['done' => filled($store->address), 'label' => 'موقع المتجر'],
        ['done' => $store->hasProducts(), 'label' => 'أول منتج'],
        ['done' => $store->shared_at !== null, 'label' => 'مشاركة الرابط'],
    ];
    $total = count($steps);
    $done = collect($steps)->where('done', true)->count();
    $percent = $total > 0 ? (int) round($done / $total * 100) : 0;
@endphp

<div class="mt-7 mb-5 rounded-3xl border border-brand/20 bg-brand-soft/40 p-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-bold text-ink">أكمل إعداد متجرك</p>
            <p class="mt-1 text-[11px] leading-5 text-muted">أربع خطوات سريعة: الصورة، الموقع، أول منتج، ومشاركة الرابط.</p>
        </div>
        <span class="shrink-0 rounded-full bg-elevated px-3 py-1 text-[11px] font-bold text-brand-dark">{{ $done }}/{{ $total }}</span>
    </div>

    <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-canvas">
        <div class="h-full rounded-full bg-brand transition-all" style="width: {{ $percent }}%"></div>
    </div>

    <ul class="mt-4 grid gap-2 sm:grid-cols-2">
        @foreach ($steps as $index => $step)
            <li class="flex items-center gap-2.5 rounded-2xl bg-elevated/70 px-3.5 py-2.5 text-[12px]">
                <span class="flex size-5 shrink-0 items-center justify-center rounded-full {{ $step['done'] ? 'bg-sage text-white' : 'bg-brand-soft text-brand-dark' }}">
                    @if ($step['done'])
                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    @else
                        <span class="text-[10px] font-bold">{{ $index + 1 }}</span>
                    @endif
                </span>
                <span class="{{ $step['done'] ? 'text-muted line-through' : 'font-bold text-ink' }}">{{ $step['label'] }}</span>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('onboarding.show') }}" class="btn-primary btn-sm mt-4">إكمال الإعداد</a>
</div>