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
                    دكّاني منصة لإدارة المتاجر المنزلية، يديرها <strong>مهند جراد</strong> من
                    <strong>مدينة غزة، فلسطين</strong>. نحترم خصوصية المستخدمين، ونجمع الحد الأدنى من البيانات
                    اللازم لتشغيل المتاجر والطلبات. هذه السياسة تشرح ما نجمعه، ولماذا، ومع من نشاركه.
                </p>
                <p class="mt-2">
                    لطلبات الخصوصية:
                    <a href="mailto:{{ config('app.legal_contact_email') }}" class="font-bold text-brand underline underline-offset-2" dir="ltr">{{ config('app.legal_contact_email') }}</a>.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٢. البيانات التي نجمعها</h2>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li><strong>بيانات الحساب:</strong> الاسم، البريد الإلكتروني، كلمة المرور المشفّرة، رقم الواتساب، المدينة، والدولة.</li>
                    <li><strong>بيانات المتجر:</strong> اسم المتجر، الرابط، الشعار، الغلاف، الوصف، ساعات العمل، وبيانات الدفع التي يختار المتجر عرضها.</li>
                    <li><strong>بيانات الطلبات:</strong> اسم العميل، رقم هاتفه، عنوان التوصيل، محتوى الطلب، والملاحظات التي يكتبها.</li>
                    <li><strong>بيانات اشتراك المنصة:</strong> تاريخ الدفع اليدوي والمبلغ والمدة المتفق عليها. لا نجمع بيانات بطاقات الدفع، لأن اشتراك Starter يُدفع بالتحويل البنكي والتواصل عبر واتساب.</li>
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
                    <li>لا نستخدم قرارات آلية قائمة على التقييم الشخصي أو التصنيف تؤثر على المستخدم، ولا نرسل رسائل تسويقية دون موافقة. انتهاء التجربة أو الاشتراك في موعده المتفق عليه، وتطبيق حدود الخطة، إجراءات تعاقدية وليست قرارات آلية من هذا النوع.</li>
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
                <p class="mt-2">
                    <strong>بيانات عملاء المتاجر:</strong> عند إنشاء عميل طلباً في متجر، يكون مالك المتجر هو
                    المراقب لبياناته (الاسم، الهاتف، العنوان، تفاصيل الطلب)، وتعمل دكّاني كمعالج نيابة عنه
                    لتشغيل المتجر وعرض الطلبات. لا تستخدم دكّاني هذه البيانات للتسويق أو تبيعها. على مالك
                    المتجر إعلام عملائه بكيفية استخدام بياناتهم. إذا كنت عميل متجر وترغب في الوصول إلى
                    بياناتك أو حذفها، تواصل مع مالك المتجر أولاً، وسنساعده في تنفيذ الطلب.
                </p>
                <p class="mt-2">
                    <strong>النقل الدولي:</strong> قد تُعالج البيانات أو تُخزَّن لدى مزودي الخدمة خارج فلسطين
                    (مثل الاتحاد الأوروبي والولايات المتحدة). ننقل البيانات فقط لتشغيل الخدمة، ونختار مزودين
                    يطبقون ضمانات أمنية وتعاقدية معقولة.
                </p>
                <p class="mt-2">
                    قد نحدّث قائمة مزوّدي الخدمة، وسننشر التحديث في هذه الصفحة. في حال انتقال نشاط المنصة،
                    قد تنتقل البيانات إلى الجهة الناقلة مع التزامها بهذه السياسة.
                </p>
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
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li>بيانات الحساب والمتجر: طالما الحساب قائم، وتُحذف خلال 30 يوماً من طلب الحذف.</li>
                    <li>بيانات الطلبات والعملاء: 24 شهراً من آخر طلب، ثم تُحذف أو تُخفَّى هويتها.</li>
                    <li>السجلات التقنية: 30 إلى 90 يوماً.</li>
                    <li>النسخ الاحتياطية: تُستبدل دورياً خلال 30 يوماً.</li>
                </ul>
                <p class="mt-2">
                    قد نحتفظ ببعض البيانات لمدة أطول إذا أوجب القانون ذلك أو لحل نزاع قائم. يمكن طلب حذف
                    المتجر، وسنحذف بياناته المرتبطة ما لم يوجد التزام قانوني بالاحتفاظ بها.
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
                    <a href="mailto:{{ config('app.legal_contact_email') }}" class="font-bold text-brand underline underline-offset-2" dir="ltr">{{ config('app.legal_contact_email') }}</a>.
                    نرد على الطلبات خلال 30 يوماً كحد أقصى. إذا كنت عميل متجر، تواصل مع مالك المتجر أولاً
                    بشأن بيانات طلبك، وسنساعده في تنفيذ الطلب. قد نطلب ما يثبت هويتك قبل تنفيذ الطلب،
                    ويحق لك تقديم شكوى إلى الجهة المختصة في بلد إقامتك.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٩. الأمان</h2>
                <p class="mt-2">
                    نستخدم اتصالاً مشفّراً (HTTPS)، وتشفير كلمات المرور، وحدوداً على المحاولات المتكررة.
                    لا يمكن لأي نظام ضمان أمان مطلق، لذا تقع مسؤولية حفظ كلمة المرور وعدم مشاركتها على المستخدم.
                </p>
                <p class="mt-2">
                    إذا حدث اختراق يؤثر على بياناتك، نُبلغ الجهات المختصة والمستخدمين المتأثرين دون تأخير
                    غير مبرر، وفق ما يوجبه القانون.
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
                    عبر
                    <a href="mailto:{{ config('app.legal_contact_email') }}" class="font-bold text-brand underline underline-offset-2" dir="ltr">{{ config('app.legal_contact_email') }}</a>
                    أو واتساب الدعم.
                </p>
            </section>
        </div>

        <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-line/70 pt-6 text-[12.5px] font-bold">
            <a href="{{ route('terms') }}" class="text-brand hover:text-brand-dark">شروط الاستخدام ←</a>
            <a href="{{ route('home') }}" class="text-muted hover:text-brand">العودة للرئيسية</a>
        </div>
    </div>
@endsection
