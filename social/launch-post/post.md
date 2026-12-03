# حملة إطلاق دكّاني — المنشور والنشر

## الملفات

| الملف | الاستخدام |
|---|---|
| `post-4x5.png` | منشور Instagram / Facebook — 1080×1350 |
| `end-card-9x16.png` | غلاف Story / Reel، أو شاشة أخيرة للفيديو — 1080×1920 |
| `video/dukkani-launch.mp4` | فيديو الإطلاق — 1080×1920، 33 ثانية، مع الموسيقى |
| `video/dukkani-launch-silent.mp4` | النسخة الصامتة — الأفضل لـ Reels / TikTok مع صوت من التطبيق |
| `post-4x5.html` | مصدر التصميم |
| `end-card-9x16.html` | مصدر بطاقة النهاية |
| `video-src/promo.html` | مصدر تايملاين الفيديو (33 ثانية) |
| `video-src/capture-video.mjs` | التقاط الإطارات عبر Edge |
| `video-src/encode-video.cjs` | ترميز الإطارات إلى MP4 بصوت أو بدونه |

> الرابط في كل النصوص والتصاميم هو `https://dukkani-prod.onrender.com`.
> لا تستخدم رابط `dukkani-demo` القديم؛ تم إيقاف خدمة الديمو.

---

## الفيديو

الفيديو بنسبة 9:16 وجاهز لـ Reels وStories وTikTok. النسخة الصامتة هي الافتراضية
للحسابات التجارية لأن المنصات قد تكتم الصوت المرخّص؛ أضف الصوت من مكتبة المنصة.
النسخة `dukkani-launch.mp4` تحتوي موسيقى «Inspired» وتحتاج ذكر الترخيص أدناه.

> ملفات `video/*.mp4` مخرجات بناء محلية ومستثناة من git. لإعادة توليدها من الجذر:

```bash
node social/launch-post/video-src/capture-video.mjs
node social/launch-post/video-src/encode-video.cjs
```

> يتطلب `social/launch-post/tools/ffmpeg.exe` محلياً، وهو أيضاً غير متعقّب.

## الموسيقى

النسخة `dukkani-launch.mp4` تستخدم «Inspired» — Kevin MacLeod (incompetech.com)،
بترخيص [Creative Commons Attribution 4.0](https://creativecommons.org/licenses/by/4.0/).
الترخيص يتطلب ذكراً ظاهراً. أضف في الوصف أو أول تعليق:

> Music: "Inspired" — Kevin MacLeod (incompetech.com)
> Licensed under Creative Commons: By Attribution 4.0

---

## النص العربي — Instagram / Facebook

طلباتك موزّعة بين واتساب والملاحظات والرسائل الصوتية؟ 📝

دكّاني يجمعها في مكان واحد:

• متجر عربي برابط واحد تشاركه مع عملائك
• سلة وإتمام طلب ومواعيد توصيل
• لوحة طلبات واضحة مع إشعارات ورسائل واتساب جاهزة
• تقارير المبيعات والأكثر مبيعاً
• بدون عمولة على طلباتك

ابدأ مجاناً الآن — جرّب خطة Starter ثلاثة أيام، بدون بطاقة وبدون عقود.

🔗 https://dukkani-prod.onrender.com

---

## نص مختصر — Story / TikTok / Reel cover

من رسالة واتساب… إلى طلب منظّم. 🧾

متجر عربي ولوحة طلبات لمشاريع المنزل.
ابدأ مجاناً: https://dukkani-prod.onrender.com

---

## English caption — Instagram / LinkedIn

Orders scattered across WhatsApp, notes and voice messages? 📝

Dukkani brings them into one place:

• One Arabic storefront link to share with customers
• Cart, checkout and delivery time slots
• A clear order desk with notifications and ready WhatsApp messages
• Sales and best-seller reports
• No commission on your orders

Start free — try the Starter plan for three days, no card and no contracts.

🔗 https://dukkani-prod.onrender.com

---

## الهاشتاقات

```text
#دكاني #متجر_اونلاين #مشاريع_منزلية #مشاريع_صغيرة #ريادة_الأعمال #الاردن #فلسطين #مصر #السعودية #الامارات #حلويات_بيتية
```

للاستخدام الإنجليزي:

```text
#Dukkani #HomeBusiness #SmallBusiness #ArabicUX #OnlineStore #MENA
```

---

## قبل النشر — بوابات إلزامية

- [ ] مراجعة المحامي انتهت، وتم ضبط `LEGAL_DRAFT=false` وتحديث `LEGAL_UPDATED_AT`.
- [ ] `/terms` و`/privacy` يعملان على الإنتاج بلا شريط «مسودة».
- [ ] حساب المشرف على الإنتاج مُفعّل، ويمكن تفعيل الاشتراكات يدوياً.
- [ ] رقم دعم واتساب مضبوط في `DUKKANI_SUPPORT_WHATSAPP`.
- [ ] خدمة `dukkani-demo` محذوفة من Render، والـ pinger يعمل 24/7 على `dukkani-prod` فقط.
- [ ] فتح `https://dukkani-prod.onrender.com/register` من متصفح بلا تسجيل دخول والتأكد من ظهور النموذج.
- [ ] تجربة إنشاء متجر جديد ببريد اختباري، ثم حذفه.
- [ ] التأكد من أن رابط المتجر يفتح على الجوال، وأن الطلب التجريبي يصل للوحة.

**لا تنشر المنشور قبل إغلاق البوابات أعلاه.**

---

## خطوات النشر

1. انشر `post-4x5.png` على Instagram وFacebook.
2. انشر `video/dukkani-launch-silent.mp4` كـ Reel على Instagram وFacebook، أو
   `video/dukkani-launch.mp4` مع ذكر الموسيقى أعلاه. استخدم النص المختصر كغلاف.
3. استخدم النص العربي أعلاه، وضع الرابط في البايو على Instagram، وفي أول تعليق مثبّت.
4. انشر `end-card-9x16.png` كـ Story مع ملصق رابط إلى `/register`.
5. ثبّت تعليقاً فيه الرابط، وردّ على الأسئلة من حساب الدعم.
6. راقب التسجيلات الجديدة وأول طلبات تجريبية خلال أول 48 ساعة.

## ملاحظات

- لا تذكر سعراً في المنشور؛ الأسعار تختلف حسب الدولة وتُعرض داخل التطبيق.
- استخدم صيغة محايدة: «ابدأ» و«أنشئ متجرك»، لا «جرّبي» أو «أنشئي».
- الادعاءات المسموحة فقط: متجر عربي، بدون عمولة، تجربة 3 أيام، بدون بطاقة، بدون عقود.
- لا تقل «مجاني للأبد»؛ الخطة المجانية موجودة لكن لها حدود، والترقية اختيارية.
- ارفع الفيديو من التطبيق الأصلي لا عبر واتساب؛ واتساب يعيد ضغطه ويضعف وضوح النص.
- راجع أول 3 ثوانٍ وآخر 3 ثوانٍ قبل النشر: الشعار والرابط يجب أن يظهرا بلا قص.
