@extends('layouts.marketing')

@section('title', 'شروط الاستخدام — دكّاني')
@section('meta_description', 'شروط استخدام منصة دكّاني: الحساب، المتجر، الطلبات، الخطط والاشتراك، والمحتوى.')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 sm:py-16">
        <nav class="text-[11px] font-bold text-muted" aria-label="مسار الصفحة">
            <a href="{{ route('home') }}" class="transition hover:text-brand">الرئيسية</a>
            <span class="mx-1.5">/</span>
            <span class="text-ink-soft">شروط الاستخدام</span>
        </nav>

        <h1 class="mt-4 text-[2.1rem] font-extrabold leading-[1.25] text-ink sm:text-[2.6rem]">شروط الاستخدام</h1>
        <p class="mt-2 text-[13px] text-muted">آخر تحديث: {{ \Illuminate\Support\Carbon::parse(config('app.legal_updated_at'))->translatedFormat('j F Y') }}</p>

        @if (config('app.legal_draft', true))
            <div class="mt-6 rounded-2xl border border-gold/30 bg-gold-soft/60 px-4 py-3 text-[12.5px] leading-7 text-gold-ink">
                نسخة أولية — تخضع هذه الصفحة لمراجعة قانونية قبل الإطلاق الرسمي. لأي سؤال، يمكن التواصل معنا قبل إنشاء المتجر.
            </div>
        @endif

        <div class="mt-8 space-y-8 text-[15px] leading-8 text-ink-soft sm:text-base">
            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">١. من نحن</h2>
                <p class="mt-2">
                    دكّاني منصة إلكترونية تساعد أصحاب المشاريع المنزلية على إنشاء متجر إلكتروني برابط خاص،
                    وإدارة المنتجات والطلبات من الهاتف. تُقدَّم الخدمة لمالكي المتاجر في الدول العربية
                    المدعومة عند التسجيل.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٢. قبول الشروط</h2>
                <p class="mt-2">
                    بإنشاء حساب أو استخدام المنصة، تكون الموافقة على هذه الشروط وعلى
                    <a href="{{ route('privacy') }}" class="font-bold text-brand underline underline-offset-2">سياسة الخصوصية</a>.
                    عدم الموافقة على أي بند يعني عدم استخدام الخدمة.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٣. وصف الخدمة</h2>
                <p class="mt-2">
                    توفّر المنصة متجراً إلكترونياً، وصفحة منتجات، وسلة، ونموذج طلب، ولوحة إدارة للطلبات.
                    المنصة أداة تنظيمية؛ ولا تبيع المنتجات بنفسها، ولا تتحمل مسؤولية جودة المنتج أو تنفيذ الطلب.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٤. الحساب والمتجر</h2>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li>يجب أن يكون عمر مالك المتجر ١٨ سنة على الأقل، وأن تكون البيانات المقدّمة صحيحة ومحدّثة.</li>
                    <li>تقع مسؤولية سرية كلمة المرور وكل نشاط يجري من الحساب على مالك المتجر.</li>
                    <li>اسم المتجر والرابط يجب ألا ينتهكا حقوقاً أو علامات تجارية لغير المتجر.</li>
                    <li>يجب أن يكون رقم الواتساب المسجّل صالحاً وقادراً على استقبال الرسائل.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٥. الطلبات والمدفوعات بين المتجر والعميل</h2>
                <p class="mt-2">
                    الطلب يُرسَل من المتجر ويظهر في اللوحة. الدفع مقابل المنتجات يتم بين المتجر والعميل
                    (نقداً، أو تحويلاً، أو أي طريقة يتفقان عليها)، ولا تمرّ أموال الطلبات عبر المنصة.
                    تقع مسؤولية التسعير، والتوصيل، والاستبدال، والضرائب، والتراخيص اللازمة للنشاط على مالك المتجر.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٦. الخطط والاشتراك</h2>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li>تبدأ المتاجر الجديدة بتجربة مجانية لمدة {{ (int) config('plans.trial_days', 3) }} أيام، ثم تنتقل إلى الخطة المجانية بحدودها.</li>
                    <li>خطة Starter اشتراك شهري يُفعّل يدوياً بعد الدفع عبر CliQ أو التحويل البنكي، ولا تتجدّد تلقائياً.</li>
                    <li>الأسعار المعروضة بعملة المتجر المحلية، أو بالدولار الأمريكي عند عدم توفر سعر محلي، وقد تُحدَّث مع إشعار مسبق.</li>
                    <li>عند انتهاء الاشتراك دون تجديد، يعود المتجر إلى حدود الخطة المجانية دون حذف المنتجات أو الطلبات.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٧. المحتوى والملكية</h2>
                <p class="mt-2">
                    يحتفظ مالك المتجر بملكية صوره ومنتجاته وبيانات متجره، ويمنح المنصة ترخيصاً محدوداً لعرض هذا
                    المحتوى داخل المتجر وبما يلزم لتشغيل الخدمة. محتوى المنصة نفسه (التصميم، الشعار، النصوص)
                    مملوك لدكّاني ولا يجوز نسخه أو إعادة استخدامه تجارياً دون إذن.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٨. الاستخدام المحظور</h2>
                <p class="mt-2">يُمنع استخدام المنصة في:</p>
                <ul class="mt-2 list-disc space-y-1.5 pe-5">
                    <li>بيع منتجات محظورة قانوناً أو مغشوشة أو مسروقة.</li>
                    <li>الاحتيال أو انتحال هوية شخص أو متجر آخر.</li>
                    <li>إرسال رسائل مزعجة للعملاء أو جمع بياناتهم بطرق مضلّلة.</li>
                    <li>محاولة اختراق المنصة أو تعطيلها أو تجاوز حدود الخطط.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">٩. التعليق والإنهاء</h2>
                <p class="mt-2">
                    يحق لنا تعليق أو إغلاق أي متجر يخالف هذه الشروط أو يسبب ضرراً للعملاء أو للمنصة،
                    مع إشعار مالك المتجر قدر الإمكان. يمكن التوقف عن استخدام الخدمة في أي وقت، وطلب حذف المتجر
                    عبر قنوات الدعم.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">١٠. حدود المسؤولية</h2>
                <p class="mt-2">
                    تُقدَّم الخدمة «كما هي». نبذل جهداً معقولاً لاستمرارها وأمانها، لكننا لا نضمن انقطاعاً
                    صفرياً أو خلوّها من الأخطاء. لا نتحمل مسؤولية الخسائر غير المباشرة الناتجة عن انقطاع
                    الخدمة أو عن تعاملات المتجر مع العملاء، إلى الحد الذي يسمح به القانون.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">١١. تعديل الشروط</h2>
                <p class="mt-2">
                    قد نحدّث هذه الشروط من وقت لآخر. التغييرات الجوهرية تُعلَن داخل لوحة التحكم أو بالبريد
                    الإلكتروني قبل سريانها. استمرار استخدام المنصة بعد التحديث يعني الموافقة على النسخة الجديدة.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-extrabold text-ink sm:text-2xl">١٢. القانون والتواصل</h2>
                <p class="mt-2">
                    تخضع هذه الشروط للقوانين المعمول بها في البلد الذي تُدار منه المنصة، مع مراعاة القوانين
                    الآمرة في بلد إقامة مالك المتجر. لأي سؤال أو اعتراض، يمكن التواصل عبر
                    <a href="mailto:{{ config('mail.from.address') }}" class="font-bold text-brand underline underline-offset-2" dir="ltr">{{ config('mail.from.address') }}</a>
                    أو واتساب الدعم.
                </p>
            </section>
        </div>

        <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-line/70 pt-6 text-[12.5px] font-bold">
            <a href="{{ route('privacy') }}" class="text-brand hover:text-brand-dark">سياسة الخصوصية ←</a>
            <a href="{{ route('home') }}" class="text-muted hover:text-brand">العودة للرئيسية</a>
        </div>
    </div>
@endsection
