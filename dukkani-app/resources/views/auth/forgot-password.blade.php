@extends('layouts.auth')

@section('title', 'نسيت كلمة المرور؟')

@section('content')
    <div class="mb-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-brand-soft px-3.5 py-1.5 text-[11px] font-bold text-brand-dark">
            <span class="size-1.5 rounded-full bg-brand"></span>
            استعادة الحساب
        </span>
        <h1 class="mt-5 font-display text-[2.2rem] font-bold leading-tight text-ink">نسيت كلمة المرور؟</h1>
        <p class="mt-3 text-sm leading-7 text-muted">
            سيصلك رابط لإعادة تعيين كلمة المرور على بريدك الإلكتروني.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 dark:border-emerald-400/25 dark:bg-emerald-400/10 dark:text-emerald-200">
            <svg class="mt-0.5 size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-danger/20 bg-danger-soft px-4 py-3.5 text-sm text-danger">
            <svg class="mt-0.5 size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 2.35 17.6A1.5 1.5 0 0 0 3.65 20h16.7a1.5 1.5 0 0 0 1.3-2.4L13.7 3.86a1.5 1.5 0 0 0-2.6 0Z"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4"
          x-data="{ loading: false }" x-on:pageshow.window="loading = false" @submit="loading = true">
        @csrf

        <div>
            <label for="email" class="label">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" dir="ltr" autocomplete="email" required
                   value="{{ old('email') }}" class="input py-3.5 text-left" placeholder="name@example.com">
        </div>

        <x-loading-button label="إرسال رابط إعادة التعيين" loading-label="جارٍ الإرسال…" class="mt-2 w-full py-3.5" />
    </form>

    <p class="mt-7 text-center text-sm text-muted">
        تذكّرت كلمة المرور؟
        <a href="{{ route('login') }}" class="font-bold text-brand hover:text-brand-dark">عودة لتسجيل الدخول</a>
    </p>

    @include('auth.partials.support-fallback')
@endsection
