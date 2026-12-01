@extends('layouts.marketing')

@section('title', 'سياسة الخصوصية — دكّاني')
@section('meta_description', 'كيف تجمع منصة دكّاني البيانات وتستخدمها وتحميها، ومع من تشاركها، وما هي حقوق المستخدم.')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 sm:py-16">
        <nav class="text-[11px] font-bold text-muted" aria-label="مسار الصفحة">
            <a href="{{ route('home') }}" class="transition hover:text-brand">الرئيسية</a>
            <span class="mx-1.5">/</span>
            <span class="text-ink-soft">سياسة الخصوصية</span>
        </nav>

        <h1 class="mt-4 text-[2.1rem] font-extrabold leading-[1.25] text-ink sm:text-[2.6rem]">سياسة الخصوصية</h1>
        <p class="mt-2 text-[13px] text-muted">آخر تحديث: {{ \Illuminate\Support\Carbon::parse(config('app.legal_updated_at'))->translatedFormat('j F Y') }}</p>

        @if (config('app.legal_draft', true))
            <div class="mt-6 rounded-2xl border border-gold/30 bg-gold-soft/60 px-4 py-3 text-[12.5px] leading-7 text-gold-ink">
                نسخة أولية — تخضع هذه الصفحة لمراجعة قانونية قبل الإطلاق الرسمي. لأي سؤال عن البيانات، يمكن التواصل معنا.
            </div>
        @endif

        <div class="mt-8 space-y-8 text-[15px] leading-8 text-ink-soft sm:text-base">
            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">١. من نحن</h2>
                <p class="mt-2">
                    دكّاني منصة لإدارة المتاجر المنزلية. نحترم خصوصية المستخدمين، ونجمع الحد الأدنى من البيانات
                    اللازم لتشغيل المتاجر والطلبات. هذه السياسة تشرح ما نجمعه، ولماذا، ومع من نشاركه.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٢. البيانات التي نجمعها</h2>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li><strong>بيانات الحساب:</strong> الاسم، البريد الإلكتروني، كلمة المرور المشفّرة، رقم الواتساب، المدينة، والدولة.</li>
                    <li><strong>بيانات المتجر:</strong> اسم المتجر، الرابط، الشعار، الغلاف، الوصف، ساعات العمل، وبيانات الدفع التي يختار المتجر عرضها.</li>
                    <li><strong>بيانات الطلبات:</strong> اسم العميل، رقم هاتفه، عنوان التوصيل، محتوى الطلب، والملاحظات التي يكتبها.</li>
                    <li><strong>بيانات تقنية:</strong> عنوان IP، نوع المتصفح، سجلات الأخطاء، ووقت آخر دخول — لأغراض الأمان والتشخيص.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٣. لماذا نستخدمها</h2>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li>إنشاء الحساب والمتجر وتشغيل لوحة الطلبات.</li>
                    <li>إرسال رسائل ضرورية: تأكيد البريد، استعادة كلمة المرور، وتنبيه متجر جديد.</li>
                    <li>حماية المنصة من إساءة الاستخدام ومنع الاحتيال.</li>
                    <li>تحسين الخدمة عبر إحصاءات مجمّعة لا تكشف هوية المستخدم.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٤. الأساس القانوني</h2>
                <p class="mt-2">
                    نعالج البيانات لتنفيذ الخدمة التي طلبها المستخدم (إنشاء المتجر وإدارة الطلبات)، وللوفاء
                    بالتزامات قانونية، ولمصالحنا المشروعة في تأمين المنصة وتحسينها. ويمكن سحب الموافقة
                    على الرسائل غير الضرورية في أي وقت.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٥. المشاركة مع مزوّدي الخدمة</h2>
                <p class="mt-2">
                    لا نبيع بيانات المستخدمين. نستعين بمزوّدي خدمة موثوقين لتشغيل المنصة، ولا يصلون إلى بيانات
                    أكثر مما يحتاجون:
                </p>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li><strong>Render</strong> — استضافة التطبيق.</li>
                    <li><strong>Neon</strong> — قاعدة البيانات.</li>
                    <li><strong>Cloudinary</strong> — تخزين الصور وعرضها.</li>
                    <li><strong>Brevo</strong> — إرسال البريد الإلكتروني.</li>
                    <li><strong>واتساب</strong> — عند فتح العميل رابط التواصل مع المتجر.</li>
                </ul>
                <p class="mt-2">قد نكشف البيانات إذا ألزمنا القانون بذلك أو لحماية حقوق المنصة ومستخدميها.</p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٦. ملفات تعريف الارتباط</h2>
                <p class="mt-2">
                    نستخدم ملف ارتباط الجلسة الضروري لبقاء الجلسة نشطة، وملف حماية من طلبات التزوير.
                    لا نستخدم ملفات تتبّع إعلانية. تعطيل هذه الملفات قد يمنع تسجيل الدخول.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٧. مدة الاحتفاظ</h2>
                <p class="mt-2">
                    نحتفظ ببيانات الحساب والمتجر طالما الحساب قائم. تُحذف بيانات الطلبات أو تُخفَّى هويتها
                    بعد المدة اللازمة للمحاسبة وحل النزاعات. يمكن طلب حذف المتجر، وسنحذف بياناته المرتبطة
                    ما لم يوجد التزام قانوني بالاحتفاظ بها.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٨. حقوق المستخدم</h2>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li>الاطلاع على البيانات المحتفظ بها.</li>
                    <li>تصحيح أي بيانات غير دقيقة من إعدادات المتجر.</li>
                    <li>طلب حذف الحساب أو المتجر.</li>
                    <li>الاعتراض على معالجة معيّنة، أو طلب نسخة من البيانات.</li>
                </ul>
                <p class="mt-2">
                    لتنفيذ أي من هذه الحقوق، يمكن المراسلة على
                    <a href="mailto:{{ config('mail.from.address') }}" class="font-bold text-brand underline underline-offset-2" dir="ltr">{{ config('mail.from.address') }}</a>.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٩. الأمان</h2>
                <p class="mt-2">
                    نستخدم اتصالاً مشفّراً (HTTPS)، وتشفير كلمات المرور، وحدوداً على المحاولات المتكررة.
                    لا يمكن لأي نظام ضمان أمان مطلق، لذا تقع مسؤولية حفظ كلمة المرور وعدم مشاركتها على المستخدم.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">١٠. الأطفال</h2>
                <p class="mt-2">
                    الخدمة موجّهة لمن هم في الثامنة عشرة أو أكبر. لا نجمع بيانات الأطفال عن قصد،
                    وإذا اكتشفنا ذلك سنحذف الحساب.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">١١. التعديلات والتواصل</h2>
                <p class="mt-2">
                    قد نحدّث هذه السياسة، وسننشر التاريخ الجديد في أعلى الصفحة. للاستفسارات، يمكن التواصل معنا
                    عبر البريد أو واتساب الدعم.
                </p>
            </section>
        </div>

        <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-line/70 pt-6 text-[12.5px] font-bold">
            <a href="{{ route('terms') }}" class="text-brand hover:text-brand-dark">شروط الاستخدام ←</a>
            <a href="{{ route('home') }}" class="text-muted hover:text-brand">العودة للرئيسية</a>
        </div>
    </div>
@endsection
