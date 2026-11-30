<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'دكّاني')</title>
</head>
<body style="margin:0;padding:0;background:#f8f3ea;direction:rtl;text-align:right;font-family:Tahoma,Arial,sans-serif;color:#2b1710;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8f3ea;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid #efe4d4;border-radius:24px;overflow:hidden;">
                    <tr>
                        <td style="padding:22px 28px;border-bottom:1px solid #f1e7d8;">
                            <span style="font-size:20px;font-weight:bold;color:#3a2318;">{{ $brandName ?? 'دكّاني' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 28px 30px;font-size:15px;line-height:1.9;">
                            @yield('content')
                        </td>
                    </tr>
                </table>
                <p style="max-width:560px;margin:16px auto 0;color:#9a8a78;font-size:12px;line-height:1.8;text-align:center;">
                    وصلتك هذه الرسالة من {{ $brandName ?? 'دكّاني' }} — منصة المتاجر المنزلية.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
