@extends('layouts.auth')

@section('title', 'كلمة مرور جديدة')

@section('content')
    <div class="mb-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-brand-soft px-3.5 py-1.5 text-[11px] font-bold text-brand-dark">
            <span class="size-1.5 rounded-full bg-brand"></span>
            استعادة الحساب
        </span>
        <h1 class="mt-5 font-display text-[2.2rem] font-bold leading-tight text-ink">كلمة مرور جديدة</h1>
        <p class="mt-3 text-sm leading-7 text-muted">
            كلمة المرور الجديدة لحسابك في دكّاني.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-danger/20 bg-danger-soft px-4 py-3.5 text-sm text-danger">
            <svg class="mt-0.5 size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 2.35 17.6A1.5 1.5 0 0 0 3.65 20h16.7a1.5 1.5 0 0 0 1.3-2.4L13.7 3.86a1.5 1.5 0 0 0-2.6 0Z"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}" x-data="{ show: false, loading: false }" x-on:pageshow.window="loading = false" @submit="loading = true" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="label">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" dir="ltr" autocomplete="email" required
                   value="{{ old('email', $email) }}" class="input py-3.5 text-left" placeholder="name@example.com">
        </div>

        <div>
            <label for="password" class="label">كلمة المرور الجديدة</label>
            <div class="relative">
                <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="new-password" required
                       class="input py-3.5 pe-12 ps-4" placeholder="8 أحرف على الأقل، مع رقم">
                <button type="button" @click="show = !show" class="absolute inset-y-0 left-2 my-auto flex size-9 items-center justify-center rounded-full text-muted hover:bg-canvas hover:text-ink" :aria-label="show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'">
                    <svg x-show="!show" class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                    <svg x-show="show" x-cloak class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
            <p class="mt-1.5 text-[10px] leading-5 text-muted/80">8 أحرف على الأقل، وتحتوي على حرف ورقم.</p>
        </div>

        <div>
            <label for="password_confirmation" class="label">تأكيد كلمة المرور</label>
            <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" autocomplete="new-password" required
                   class="input py-3.5" placeholder="تأكيد كلمة المرور">
        </div>

        <x-loading-button label="حفظ كلمة المرور الجديدة" loading-label="جارٍ الحفظ…" class="mt-2 w-full py-3.5" />
    </form>

    <p class="mt-7 text-center text-sm text-muted">
        <a href="{{ route('login') }}" class="font-bold text-brand hover:text-brand-dark">عودة لتسجيل الدخول</a>
    </p>

    @include('auth.partials.support-fallback')
@endsection
