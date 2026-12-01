@extends('emails.layout')

@section('title', 'تأكيد البريد الإلكتروني')

@section('content')
    <h1 style="margin:0 0 12px;font-size:21px;line-height:1.6;color:#2b1710;">تأكيد البريد الإلكتروني</h1>

    <p style="margin:0 0 14px;">
        أهلاً {{ $user->name }}، يمكن تأكيد البريد الإلكتروني عبر الزر أدناه لضمان وصول رسائل الطلبات المهمة.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 10px;">
        <tr>
            <td style="border-radius:14px;background:#8e4425;">
                <a href="{{ $verifyUrl }}" style="display:inline-block;padding:12px 22px;color:#ffffff;font-weight:bold;text-decoration:none;font-size:14px;">تأكيد البريد الإلكتروني</a>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 16px;font-size:12px;color:#8a7a6a;">
        الرابط صالح لمدة 60 دقيقة. إذا لم يكن هذا الطلب منك، تجاهل الرسالة بأمان.
    </p>
    <p style="margin:0 0 18px;font-size:12px;color:#8a7a6a;direction:ltr;text-align:right;">{{ $verifyUrl }}</p>

    @include('emails.partials.support')
@endsection
