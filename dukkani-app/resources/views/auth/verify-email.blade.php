@extends('layouts.auth')

@section('title', 'تأكيد البريد الإلكتروني')

@section('content')
    <div class="mb-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-brand-soft px-3.5 py-1.5 text-[11px] font-bold text-brand-dark">
            <span class="size-1.5 rounded-full bg-brand"></span>
            تأكيد الحساب
        </span>
        <h1 class="mt-5 font-display text-[2.2rem] font-bold leading-tight text-ink">تأكيد البريد الإلكتروني</h1>
        <p class="mt-3 text-sm leading-7 text-muted">
            أرسلنا رابط تأكيد إلى
            <span dir="ltr" class="font-bold text-ink-soft">{{ auth()->user()->email }}</span>.
            يمكن تأكيد البريد بفتح الرسالة والضغط على الرابط.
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

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-primary w-full py-3.5">
            إعادة إرسال رابط التأكيد
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        <a href="{{ route('dashboard') }}" class="font-bold text-brand hover:text-brand-dark">متابعة إلى لوحة التحكم</a>
    </p>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button type="submit" class="w-full text-center text-[11px] font-bold text-muted transition hover:text-danger">
            تسجيل الخروج
        </button>
    </form>
@endsection
