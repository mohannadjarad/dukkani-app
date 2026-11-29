@extends('emails.layout')

@section('title', 'أهلاً بك في دكّاني')

@section('content')
    <h1 style="margin:0 0 12px;font-size:21px;line-height:1.6;color:#2b1710;">أهلاً {{ $user->name }} 👋</h1>

    <p style="margin:0 0 14px;">
        تم إنشاء متجر <strong>«{{ $store->name }}»</strong> بنجاح، وهو الآن جاهز لاستقبال الطلبات.
    </p>
    <p style="margin:0 0 20px;">
        ابدئي بإضافة أول منتج، وشاركي رابط متجرك مع عميلاتك على واتساب.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 8px;">
        <tr>
            <td style="border-radius:14px;background:#8e4425;">
                <a href="{{ route('storefront.home', $store) }}" style="display:inline-block;padding:12px 22px;color:#ffffff;font-weight:bold;text-decoration:none;font-size:14px;">افتحي متجرك</a>
            </td>
        </tr>
    </table>
    <p style="margin:0 0 20px;font-size:12px;color:#8a7a6a;direction:ltr;text-align:right;">{{ route('storefront.home', $store) }}</p>

    <p style="margin:0 0 6px;font-weight:bold;color:#2b1710;">خطوتك التالية</p>
    <p style="margin:0 0 18px;">
        أضيفي أول منتج من لوحة التحكم: <a href="{{ route('products.create') }}" style="color:#8e4425;font-weight:bold;">إضافة منتج</a>.
    </p>

    @include('emails.partials.support')
@endsection
