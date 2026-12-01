@extends('emails.layout')

@section('title', 'إعادة تعيين كلمة المرور')

@section('content')
    <h1 style="margin:0 0 12px;font-size:21px;line-height:1.6;color:#2b1710;">إعادة تعيين كلمة المرور</h1>

    <p style="margin:0 0 14px;">
        أهلاً {{ $user->name }}، وصلنا طلب لإعادة تعيين كلمة المرور. يمكن اختيار كلمة مرور جديدة عبر الزر أدناه.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 10px;">
        <tr>
            <td style="border-radius:14px;background:#8e4425;">
                <a href="{{ $resetUrl }}" style="display:inline-block;padding:12px 22px;color:#ffffff;font-weight:bold;text-decoration:none;font-size:14px;">إعادة تعيين كلمة المرور</a>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 16px;font-size:12px;color:#8a7a6a;">
        الرابط صالح لمدة {{ $expiresInMinutes }} دقيقة ولمرة واحدة. إذا لم يكن هذا الطلب منك، تجاهل الرسالة وكلمة المرور الحالية تبقى كما هي.
    </p>
    <p style="margin:0 0 18px;font-size:12px;color:#8a7a6a;direction:ltr;text-align:right;">{{ $resetUrl }}</p>

    @include('emails.partials.support')
@endsection
