# حملة «لكل متجر تصميمه» — المنشور والفيديو

## الملفات

| الملف | الاستخدام |
|---|---|
| `post-4x5.png` | منشور Instagram / Facebook — 1080×1350 |
| `video/dukkani-store-styles.mp4` | فيديو التحديث — 1080×1920، 25 ثانية، مع الموسيقى |
| `video/dukkani-store-styles-silent.mp4` | النسخة الصامتة — الأفضل لـ Reels / TikTok مع صوت من التطبيق |
| `post-4x5.html` | مصدر تصميم المنشور |
| `src/promo.html` | مصدر تايملاين الفيديو (25 ثانية) |
| `src/capture.mjs` | التقاط إطارات الفيديو عبر Edge |
| `render-post.mjs` | تصدير صورة المنشور |
| `encode-video.cjs` | ترميز الإطارات إلى MP4 بصوت أو بدونه |

> الرابط في كل النصوص والتصاميم هو `https://dukkani-prod.onrender.com`.
> لا تنشر قبل التأكد أن Render نشر آخر `main`.

---

## الفيديو

الفيديو بنسبة 9:16 وجاهز لـ Reels وStories وTikTok. يعرض:

1. المقدمة: أربعة أنواع متاجر، أربعة تصاميم.
2. الواجهات الأربع: مخبز، أزياء، هدايا، متجر عام.
3. اللونان المستقلان: تغيير لون المتجر ثم لون لوحة التحكم، وكل واحد لا يلمس الثاني.
4. الصور الافتراضية حسب النوع: كيك، فستان، هدية، وصندوق شحن.
5. بطاقة النهاية مع رابط البدء.

النسخة الصامتة هي الافتراضية للحسابات التجارية لأن المنصات قد تكتم الصوت
المرخّص؛ أضف الصوت من مكتبة المنصة. النسخة `dukkani-store-styles.mp4` تحتوي
موسيقى «Inspired» وتحتاج ذكر الترخيص أدناه.

> ملفات `video/frames/` و`video/preview/` مخرجات بناء محلية. لإعادة توليد الفيديو من الجذر:

```bash
node social/store-styles-launch/src/capture.mjs
node social/store-styles-launch/encode-video.cjs
node social/store-styles-launch/render-post.mjs
```

> يتطلب `social/launch-post/tools/ffmpeg.exe` محلياً، وهو غير متعقّب.

## الموسيقى

النسخة `dukkani-store-styles.mp4` تستخدم «Inspired» — Kevin MacLeod (incompetech.com)،
بترخيص [Creative Commons Attribution 4.0](https://creativecommons.org/licenses/by/4.0/).
الترخيص يتطلب ذكراً ظاهراً. أضف في الوصف أو أول تعليق:

> Music: "Inspired" — Kevin MacLeod (incompetech.com)
> Licensed under Creative Commons: By Attribution 4.0

---

## النص العربي — Instagram / Facebook

لكل نوع متجر… تصميم يشبهه. 🎨

جديد في دكّاني:

• أربعة أنواع متاجر — مخبز، أزياء، هدايا، ومتجر عام — كل واحد بواجهة مختلفة فعلاً
• اللون يغيّر الواجهة كاملة: الخلفية، البطاقات، النصوص، الحدود، والأزرار
• لونان مستقلان: لون للمتجر ولون للوحة التحكم — تغيير واحد لا يلمس الثاني
• صور افتراضية تناسب النوع: كيك، فستان، هدية، صندوق شحن
• وإذا ما عندك صورة للمنتج؟ تظهر الصورة المناسبة تلقائياً

جرّبها مجاناً — خطة Starter ثلاثة أيام، بدون بطاقة وبدون عقود.

🔗 https://dukkani-prod.onrender.com

---

## نص مختصر — Story / TikTok / Reel cover

أربعة أنواع متاجر… أربعة تصاميم. 🎨

ولونان مستقلان: للمتجر، ولوحة التحكم.
جرّب دكّاني مجاناً: https://dukkani-prod.onrender.com

---

## English caption — Instagram / LinkedIn

Every store type now gets its own design — not just a palette swap. 🎨

New in Dukkani:

• Four store types — bakery, fashion, gifts, general — each with a genuinely different storefront
• The color drives the full palette: background, cards, text, borders, buttons
• Two independent colors: one for the storefront, one for the dashboard — changing one never touches the other
• Type-aware placeholders: cake, dress, gift box, shipping parcel
• No product photo? The right illustration appears automatically

Try it free — Starter plan for three days, no card and no contracts.

🔗 https://dukkani-prod.onrender.com

---

## الهاشتاقات

```text
#دكاني #متجر_اونلاين #تصميم_متاجر #مشاريع_منزلية #مشاريع_صغيرة #ريادة_الأعمال #الاردن #فلسطين #مصر #السعودية #الامارات #حلويات_بيتية #هدايا #أزياء
```

للاستخدام الإنجليزي:

```text
#Dukkani #HomeBusiness #SmallBusiness #ArabicUX #OnlineStore #StoreDesign #MENA
```

---

## قبل النشر

- [ ] Render نشر آخر `main` وفتح `https://dukkani-prod.onrender.com`.
- [ ] تجربة متجر من كل نوع (مخبز/أزياء/هدايا/عام) والتأكد أن الواجهة مختلفة فعلاً.
- [ ] تغيير لون المتجر فقط، ثم لون لوحة التحكم فقط، والتأكد أن كل واحد بقي مستقلاً.
- [ ] تجربة إعادة تعيين لون واحد والتأكد أن الثاني لم يتأثر.
- [ ] رفع `post-4x5.png` مع النص العربي، أو الفيديو مع النص المختصر.
- [ ] إضافة ذكر الموسيقى إذا استخدمت النسخة التي تحتوي «Inspired».
