/**
 * Build the self-serve launch video source from the studio promo.
 *
 *   node social/launch-post/video-src/make-source.cjs
 *
 * Creates promo.html beside this script. It keeps the studio promo's
 * timeline and motion, but switches the copy to neutral Arabic and the
 * final CTA to self-serve signup.
 */
const fs = require('fs');
const path = require('path');

const DIR = __dirname;
const SOURCE = path.resolve(DIR, '..', '..', 'dukkani-promo', 'src', 'promo.html');
const OUTPUT = path.join(DIR, 'promo.html');

let html = fs.readFileSync(SOURCE, 'utf8');

const replacements = [
  // Icons live with the original promo package; keep the relative path valid.
  ['href="../assets/icons.css"', 'href="../../dukkani-promo/assets/icons.css"'],

  // Launch URL and self-serve CTA.
  ['dukkani-demo.onrender.com', 'dukkani-prod.onrender.com'],
  [' تواصل معنا الآن', ' ابدأ مجاناً الآن'],

  // Neutral Arabic copy.
  ['مكتوبة بالإيد… وبتتنسّى', 'طلبات مكتوبة… قد تُنسى'],
  ['باهتمام بيوصلهم...', 'بعناية تصل إليهم...'],
  ['رابط واحد…<br><span>وكل شي جاهز</span>', 'رابط واحد…<br><span>وكل شيء جاهز</span>'],
  ['دوّري على حلوياتك المفضلة…', 'ابحث عن حلوياتك المفضلة…'],
  ['كل الطلبات… <span>بلوحة وحدة</span>', 'كل الطلبات… <span>في لوحة واحدة</span>'],
  ['+ سجل الزبائن والتقارير', '+ سجل العملاء والتقارير'],
  ['كل طلب جديد…<br><span>بيوصلك إشعار فورًا</span>', 'كل طلب جديد…<br><span>يصلك إشعار فورًا</span>'],
  ['ومعها رسالة واتساب جاهزة للعميلة', 'ومعها رسالة واتساب جاهزة للعميل'],
  ['إنت مشغول بمطبخك…', 'أنت مشغول في مطبخك…'],
  ['و<span>دكاني</span> بيستقبل الطلبات عنك', 'و<span>دكّاني</span> يستقبل الطلبات عنك'],
  ['بتبني <span>ثقة كبيرة</span>', 'تبني <span>ثقة كبيرة</span>'],
  ['متجرك الأونلاين، بالعربي', 'متجرك الإلكتروني، بالعربي'],
  ['بدون عمولة على طلباتك · جاهز من أول يوم', '3 أيام تجربة · بدون بطاقة · بدون عقود'],

  // The closing CTA no longer opens WhatsApp; swap the icon for an arrow.
  [
    /<div class="lcta" id="lcta">[\s\S]*?<\/div>/,
    '<div class="lcta" id="lcta"><svg class="lci" viewBox="0 0 24 24" aria-hidden="true" style="fill:none;stroke:#4fe08a;stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg> ابدأ مجاناً الآن</div>',
  ],
];

for (const [from, to] of replacements) {
  if (!from.test ? !html.includes(from) : !from.test(html)) {
    console.warn('missing:', typeof from === 'string' ? from : from.source);
    continue;
  }
  html = html.replace(from, to);
}

fs.writeFileSync(OUTPUT, html);
console.log('wrote', path.relative(process.cwd(), OUTPUT));
