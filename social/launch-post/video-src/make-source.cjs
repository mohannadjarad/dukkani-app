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
const ROOT = path.resolve(DIR, '..', '..', '..');
const SOURCE = path.resolve(DIR, '..', '..', 'dukkani-promo', 'src', 'promo.html');
const OUTPUT = process.argv[2] ? path.resolve(process.argv[2]) : path.join(DIR, 'promo.html');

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

// ---------------------------------------------------------------------------
// Brand patch. The studio source uses a placeholder "د" in the app header and
// in the closing logo. Pull the real mark/lockup from brand/ so a rebuild keeps
// the approved Dukkani artwork.
// ---------------------------------------------------------------------------
const readBrandSvg = (file) => fs.readFileSync(path.join(ROOT, 'brand', file), 'utf8').trim();

const mark = readBrandSvg('dukkani-mark.svg').replace(
  /^<svg\b[^>]*>/,
  '<svg class="app-logo" viewBox="0 0 64 64" role="img" aria-label="دكّاني">'
);
const lockup = readBrandSvg('dukkani-logo.svg').replace(
  /^<svg\b[^>]*>/,
  '<svg class="lm" id="lm" viewBox="0 0 280 64" direction="ltr" role="img" aria-label="دكّاني">'
);

html = html.replace('<div class="app-logo">د</div>', mark);
html = html.replace(
  /<div class="lm" id="lm">د<\/div>\s*<div class="lname" id="lname">دكاني<\/div>/,
  lockup
);
html = html.replace(
  /\.app-logo \{[^}]*\}/,
  `.app-logo { width: 56px; height: 56px; border-radius: 17px; display: block;
    filter: drop-shadow(0 10px 20px rgba(194,65,12,.24)); }`
);
html = html.replace(
  /\.lm \{[^}]*\}\s*\.lname \{[^}]*\}/,
  `.lm { width: 640px; height: auto; display: block; margin: 0 auto; opacity: 0;
    filter: drop-shadow(0 30px 48px rgba(142,68,37,.14)); }`
);
html = html.replace('.ltag { margin-top: 12px;', '.ltag { margin-top: 30px;');
html = html.replace(
  "const lm = $('lm'), lname = $('lname'), ltag = $('ltag'), lcta = $('lcta'),",
  "const lm = $('lm'), ltag = $('ltag'), lcta = $('lcta'),"
);
html = html.replace(
  /\n  const n = seg\(lt, 0\.25, 0\.8\);\n  lname\.style\.opacity = n; lname\.style\.transform = `translateY\(\$\{lerp\(22, 0, eo\(n\)\)\}px\)`;/,
  ''
);

const latinFaces = [300, 400, 500, 700, 800]
  .map((weight) => `  @font-face { font-family: 'Tajawal'; font-weight: ${weight}; src: url('../../../dukkani-app/resources/fonts/tajawal-${weight}-latin.woff2') format('woff2'); unicode-range: U+0000-00FF; }`)
  .join('\n');
html = html.replace(/(\n\s*):root\s*\{/, `$1${latinFaces}\n\n$1:root {`);

fs.writeFileSync(OUTPUT, html);
console.log('wrote', path.relative(process.cwd(), OUTPUT));
