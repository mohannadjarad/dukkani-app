@extends('emails.layout')

@section('title', 'متجر جديد على دكّاني')

@section('content')
    <h1 style="margin:0 0 12px;font-size:21px;line-height:1.6;color:#2b1710;">متجر جديد على دكّاني 🎉</h1>

    <p style="margin:0 0 18px;">
        تم تسجيل متجر جديد عبر التسجيل الذاتي باسم <strong>{{ $owner->name }}</strong>.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;color:#8a7a6a;width:120px;">المتجر</td>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;font-weight:bold;">{{ $store->name }}</td>
        </tr>
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;color:#8a7a6a;">الرابط</td>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;">
                <a href="{{ route('storefront.home', $store) }}" style="color:#8e4425;">{{ route('storefront.home', $store) }}</a>
            </td>
        </tr>
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;color:#8a7a6a;">البريد</td>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;direction:ltr;text-align:right;">{{ $owner->email }}</td>
        </tr>
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;color:#8a7a6a;">واتساب</td>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;direction:ltr;text-align:right;">{{ $store->whatsapp ?: $store->phone }}</td>
        </tr>
        <tr>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;color:#8a7a6a;">المدينة</td>
            <td style="padding:10px 0;border-bottom:1px solid #f1e7d8;">{{ $store->city }}</td>
        </tr>
        <tr>
            <td style="padding:10px 0;color:#8a7a6a;">المصدر</td>
            <td style="padding:10px 0;">{{ $owner->signup_source ?: 'مباشر' }}</td>
        </tr>
    </table>

    <p style="margin:18px 0 0;">
        <a href="{{ route('admin.stores.index') }}" style="color:#8e4425;font-weight:bold;">فتح قائمة المتاجر في لوحة الإدارة</a>
    </p>

    @include('emails.partials.support')
@endsection
