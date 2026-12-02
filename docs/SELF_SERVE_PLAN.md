# Dukkani — Self-Serve Plan

**Date:** 2026-11-25
**Status:** Plan / awaiting approval
**Scope:** Self-serve registration, onboarding, account recovery, email, and sharing for the Dukkani Laravel app.
**Milestones:** see [`SELF_SERVE_MILESTONES.md`](./SELF_SERVE_MILESTONES.md) for the shippable breakdown (M0–M6).

---

## Goal

A new seller can go from the landing page to a **live store with a product and a shareable link**, without manual help. If she forgets her password, she can recover it herself. The platform owner gets notified when a store is created.

**Definition of done:**

> Landing → register in under 2 minutes → store live → first product added → link copied/shared → first order possible. Password reset works end-to-end. Trial starts automatically. No manual step from the owner.

---

## What already exists and can be reused

| Piece | Reuse |
|---|---|
| `StoreProvisioner` | Creates user + store + 7 opening hours in one transaction |
| `PlanService::startTrial()` | 3-day Starter trial already works |
| Product form + `ImageService` | First product can reuse the same logic |
| Storefront `/s/{slug}` | Already public and mobile-first |
| Admin panel `/admin/stores` | New stores already appear there |
| Auth layout + Arabic copy | Registration/login pages can match the existing design |
| Rate limiter pattern | Already used for checkout; same approach for register |
| 143 tests | Extend them, don't rewrite |

---

## Decisions to confirm

| # | Decision | Recommendation | Why |
|---|---|---|---|
| 1 | Login identity | **Email + password** | Already built. No SMS cost. WhatsApp support handles edge cases. |
| 2 | Signup shape | **One page, two sections** (account + store) | Fewer failure points than a multi-step wizard. |
| 3 | Email verification | **Send it, but don't block** | Catches typos and reduces abuse without hurting activation. |
| 4 | Trial start | **Immediately at signup** | Already implemented. |
| 5 | First product | **Compact 2-field form** on the welcome screen (name, price, optional photo) | Much lower friction than the full product editor. |
| 6 | Subscription payment | **Keep manual for beta** (CliQ/bank + WhatsApp receipt) | Don't block launch on a card gateway. |
| 7 | Domain | **Landing at root, app at `app.dukkani.jo`** (or `.app`) | Fastest reliable setup. Store links become `app.dukkani.jo/s/amal-bakes`. |

---

## Device support: old phones first

Dukkani must stay usable on the older, low-end phones many sellers actually carry,
not just current flagships. Treat this as a hard constraint on every screen, not
a nice-to-have:

- **Small screens:** the layout must work from **320px** wide with no horizontal
  scrolling. Watch for off-screen elements (honeypots, dropdowns, wide tables)
  that quietly create page-wide overflow.
- **No-JS core flows:** login, register, recovery, verification, the dashboard,
  and checkout must all work without JavaScript. Alpine/JS is progressive
  enhancement only (live slug preview, password toggle, menus).
- **Light pages:** avoid heavy JS bundles, large images, and complex animations
  that stall an older browser. Prefer server-rendered Blade and inline styles.
- **Readable defaults:** comfortable body text, clear tap targets (~44px), and
  font fallbacks so Arabic renders even if a web font fails to load.
- **Test target:** check new screens at **320px and 360px** widths (headless or on
  a real old device) before calling a milestone done.

---

## The flow

```
Landing page
   ↓  "أنشئي متجرك مجاناً"
/register  (one page: account + store)
   ↓  creates user + store + hours + 3-day trial, logs in
/dashboard/welcome
   ↓  add first product (name + price + photo)
   ↓  copy link / share on WhatsApp
/s/{slug}  → live storefront
   ↓
first order → in-app notification + web push
```

---

## Phase 0 — Ops prerequisites (owner, ~half a day)

> **Deferred to the first subscriber (2026-11-30).** No domain and no paid Render
> instance until a client subscribes. This phase is a **launch gate**, not a build
> dependency — M1–M5 ship dark without it, on the Render `*.onrender.com` URL with
> `MAIL_MAILER=log` for internal testers. See
> [`ENABLE_VERIFICATION.md`](./ENABLE_VERIFICATION.md) for the switch-on steps.

These are not code, but launch is blocked without them:

1. **Domain** — buy `dukkani.jo`, or `dukkani.app` if `.jo` is unavailable/expensive.
2. **DNS** — landing on Netlify at root, app on Render at `app.` subdomain.
3. **Render paid instance** (~$7/month) — free tier sleeps and cold-starts; paying sellers will not accept that.
4. **Email provider** — **Brevo** (free 300/day). Configure SPF, DKIM, DMARC for the domain. Test with mail-tester.com. See [`ENABLE_VERIFICATION.md`](./ENABLE_VERIFICATION.md).
5. **Set `APP_URL`** to the new app URL. Password-reset and verification links depend on it.
6. **Update the landing page CTA** — replace the waitlist as the primary action with "أنشئي متجرك مجاناً" → `/register`. Keep WhatsApp as secondary.

---

## Phase 1 — Data + provisioning (0.5 day)

### Migration

Add to `users`:

- `terms_accepted_at` (nullable timestamp)
- `signup_ip` (nullable string 45)
- `signup_source` (nullable string 80) — UTM/referrer

Add to `stores`:

- `shared_at` (nullable timestamp) — when the seller first copies/shares her link

### Model changes

- `User` implements `MustVerifyEmail`.
- Add the new fields to `$fillable` and casts.
- Keep `email_verified_at` nullable for self-serve.

### `StoreProvisioner` changes

Current code always sets:

- `email_verified_at => now()`
- `onboarding_completed_at => now()`

Add optional flags so existing admin/CLI behaviour stays unchanged:

```php
create(array $data, bool $startTrial = true, bool $verified = true, bool $onboardingCompleted = true)
```

Self-serve passes `false, false`. Admin/CLI keep the defaults, so existing tests stay green.

Also default `whatsapp` to the store phone when it is empty.

### Config

- Add `config('app.self_serve')` from `SELF_SERVE` env, default `false`.
- Add a reserved-slug list: `admin`, `dashboard`, `login`, `register`, `logout`, `s`, `api`, `orders`, `up`, `storage`, `build`, `images`, `terms`, `privacy`, `support`, `pricing`, `app`, `www`, `mail`, `assets`, `vendor`.
- Add a small `StoreSlug` helper:
  - `Str::slug($name, '-', 'ar')` — the installed `portable-ascii` package supports Arabic transliteration.
  - Fallback to `store-xxxxxx` if the result is empty.
  - Append `-2`, `-3` on collision.

### Fix the root route (important)

`routes/web.php` currently sends `/` to the **first active store**. That is wrong for a multi-tenant SaaS.

New behaviour:

- Demo mode → demo storefront (unchanged).
- `DEFAULT_STORE_SLUG` set → that store (single-store deployments).
- Otherwise → `/login` (or a small app landing with login/register).

### Rate limiters

In `AppServiceProvider`:

- `register`: 5 per hour per IP
- `login`: 10 per minute per IP + email
- `forgot-password`: 5 per minute per IP
- `reset-password`: 5 per minute per IP
- `verification-resend`: 3 per minute per user

---

## Phase 2 — Registration (1 day)

### Routes

```php
GET  /register
POST /register
```

Behind `guest` middleware. Return 404 when `SELF_SERVE=false` or demo mode.

### Controller

`app/Http/Controllers/Auth/RegisterController.php`

Validation:

- Owner name: required, 2–120
- Email: required, valid, unique, lowercase
- Password: required, confirmed, min 8, letters + numbers
- Terms: accepted
- Store name: required, 2–120
- Slug: optional, editable, regex, unique, not reserved
- Country: required, one of `config('app.countries')`
- City: required
- WhatsApp: required, 7–30, digits/+/spaces
- Honeypot field: must be empty

Flow:

1. Normalize email and slug.
2. Derive currency and timezone from the country.
3. Call `StoreProvisioner->create(..., startTrial: true, verified: false, onboardingCompleted: false)`.
4. Store `terms_accepted_at`, `signup_ip`, `signup_source`.
5. `Auth::login($user)` + `session()->regenerate()`.
6. Send welcome email, verification email, and admin alert (catch failures; signup must still succeed).
7. Redirect to `/dashboard/welcome`.

### View

`resources/views/auth/register.blade.php` — same auth layout, two visual sections:

- **حسابك:** name, email, password, confirm
- **متجرك:** store name, link preview, WhatsApp, country, city
- Terms checkbox with links
- Button: "أنشئي متجري مجاناً"
- Small note: "3 أيام تجربة كاملة، بدون بطاقة"

### Login page

- Add "ليس لديك حساب؟ أنشئي متجرك" → `/register` (only when self-serve is enabled).
- Add "نسيتِ كلمة المرور؟" → `/forgot-password` (currently plain text).
- Keep demo one-click login in demo mode.

### Demo mode

- No register link, no register route.
- Keep the demo as a sample bakery. Optionally add a banner: "هذا عرض تجريبي — أنشئي متجرك الحقيقي" linking to production.

---

## Phase 3 — Account recovery + verification (1 day)

### Password reset

Routes:

```php
GET  /forgot-password
POST /forgot-password
GET  /reset-password/{token}
POST /reset-password
```

Use Laravel's `Password` facade. The `password_reset_tokens` table already exists.

Views:

- `auth/forgot-password.blade.php`
- `auth/reset-password.blade.php`

Add a WhatsApp support link as a fallback: "لم يصلك البريد؟ راسلينا على واتساب."

### Email verification

Routes:

```php
GET  /email/verify/{id}/{hash}   // signed
POST /email/verification-notification
```

Behaviour:

- Non-blocking. Seller can use the dashboard and storefront immediately.
- Banner in `layouts/dashboard.blade.php`: "أكدي بريدك الإلكتروني" + resend button.
- No `verified` middleware on dashboard or storefront.

### Emails (Arabic, RTL, inline CSS)

- `WelcomeMail` — store link, first-product CTA, support WhatsApp.
- `VerifyEmailMail` — built-in Laravel notification (translate the template).
- `ResetPasswordMail` — built-in Laravel notification (translate).
- `NewStoreMail` — to the owner, with owner name, email, WhatsApp, store link, and signup source.

Send synchronously. **Do not queue mail** — production has `QUEUE_CONNECTION=database` and no worker on Render free. A queued email would sit forever.

---

## Phase 4 — Onboarding + sharing (1 day)

### Welcome screen

`GET /dashboard/welcome` — `OnboardingController`

Shows:

1. "متجرك جاهز" + the live store URL.
2. Copy-link button and "شاركي على واتساب" button.
3. Checklist:
   - أضيفي أول منتج
   - أكدي رقم الواتساب
   - شاركي رابط المتجر
4. Compact first-product form:
   - Name
   - Price
   - Optional photo
   - Creates the product with `is_active=true` and `is_featured=true` so it appears on the storefront home immediately.
5. "تخطي الآن" link to the dashboard.

Mark `shared_at` when either share button is clicked. Mark `onboarding_completed_at` when the first product exists and the link was shared.

### Dashboard

- If onboarding is incomplete, show a compact progress card at the top.
- If onboarding is complete but there are no orders yet, show "شاركي رابط متجرك" card.
- Once the first order arrives, the card disappears.

### Storefront sharing

Add to `layouts/storefront.blade.php`:

- Open Graph tags: `og:title`, `og:description`, `og:image` (cover or logo), `og:url`, `og:type`.
- `twitter:card = summary_large_image`.
- Footer: "مدعوم بواسطة دكّاني" linking to the landing page with UTM.

This matters because every store link is shared on WhatsApp and Instagram. A blank preview looks unprofessional.

### Admin

- New-store email (above).
- Add a "new in last 7 days" badge/count in `/admin/stores`.
- New stores already appear in the table.

---

## Phase 5 — Trust + billing handoff (0.5–1 day)

1. **Terms and privacy pages** in Arabic:
   - `/terms`, `/privacy`
   - What data is collected, why, retention, deletion, contact, governing law.
   - Store `terms_accepted_at` at signup.
   - Add a small consent line at checkout: "بإرسال الطلب توافقين على سياسة الخصوصية."
   - *This is a draft for review, not legal advice.*
2. **Upgrade page polish**:
   - Show the Starter price in the store's currency.
   - Show CliQ/bank details and a "أرسلي إشعار التحويل على واتساب" button with the store name prefilled.
   - Explain: 3-day trial → Free limits → Starter.
3. **Delete account/store** (optional but recommended before public launch):
   - Settings → "حذف المتجر" with password confirmation.
   - Cascades to products, orders, customers.
4. **UTM capture**:
   - Read `utm_source` on `/register`, store it in `signup_source`.
   - This tells the owner whether Instagram, WhatsApp, or referrals work.

---

## Phase 6 — Tests + deploy (1 day)

### New tests

- `RegistrationTest`
  - guest sees register page
  - successful signup creates user, store, 7 hours, active status, 3-day trial
  - logs in and redirects to welcome
  - Arabic store name generates a valid slug
  - duplicate slug gets a suffix
  - reserved slug rejected
  - duplicate email rejected
  - weak password rejected
  - terms required
  - invalid country rejected
  - honeypot blocks
  - rate limit blocks after N attempts
  - 404 when self-serve is disabled
  - welcome/verification/admin emails sent
- `PasswordResetTest`
  - reset email sent
  - valid token resets password and logs in
  - invalid token fails
  - unknown email returns generic success
  - throttled
- `EmailVerificationTest`
  - signed link verifies
  - invalid signature fails
  - resend works and is throttled
- `OnboardingTest`
  - welcome page shows store link
  - checklist reflects product existence
  - first product marks onboarding complete
  - cross-tenant isolation
- Update:
  - `AdminPanelTest`, `CreateStoreCommandTest` for the new provisioner flags
  - `DemoSeparationTest` to assert no registration in demo
  - `LaunchE2ETest` to cover the self-serve path

Run the full suite: `php artisan test`.

### Deployment

Add to `render.yaml` for `dukkani-prod`:

```env
SELF_SERVE=true
APP_URL=https://app.dukkani.jo

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...        # sync: false
MAIL_FROM_ADDRESS=hello@dukkani.jo
MAIL_FROM_NAME=Dukkani

DUKKANI_ADMIN_EMAIL=...
```

Keep `DEMO_MODE=false` and `DEMO_SEED=false` on prod. The demo service is retired; `render.yaml` defines only `dukkani-prod`.

Smoke test on production:

1. Register a real test account.
2. Receive welcome + verification emails.
3. Verify email.
4. Add a product.
5. Open the storefront on mobile.
6. Place a test order.
7. Reset the password.
8. Delete the test store.

---

## Timeline

| Day | Work |
|---|---|
| 0.5 | Domain, DNS, Render paid, email provider, SPF/DKIM |
| 0.5 | Migration, models, provisioner flags, root route, config |
| 1 | Registration controller + view + emails |
| 1 | Password reset + verification + banners |
| 1 | Welcome screen + first product + sharing + OG tags |
| 0.5–1 | Terms/privacy + upgrade page + UTM |
| 1 | Tests + deploy + smoke test |

**Total: 4–6 focused days**, plus DNS/email verification waiting time.

---

## Out of scope for this phase

Do **not** build these now:

- Phone OTP or Google login
- Online card payments / automated subscriptions
- WhatsApp Cloud API automation
- Custom domains per store
- Staff accounts
- English UI
- Native app
- Full 5-step wizard with cover upload
- Marketplace discovery

The goal is a working self-serve funnel for the first 20 sellers, not a finished platform.

---

## Risks to watch

| Risk | Mitigation |
|---|---|
| Email lands in spam | SPF/DKIM/DMARC, warm the domain, test with mail-tester |
| Trial abuse (fake stores) | Rate limits, email verification, admin review, honeypot |
| Arabic store names produce empty slugs | Arabic transliteration + fallback + editable link field |
| Sellers add a product but storefront looks empty | First product is automatically featured |
| Manual payments slow growth | Accept CliQ/bank + WhatsApp receipt for beta; automate later |
| Render cold starts | Paid instance before onboarding paying sellers |
| Legal exposure from customer data | Terms/privacy, consent, deletion path, encrypted transport |

---

## What is needed before starting

1. **Confirm decision 1:** email + password, or phone + password?
2. **Confirm decision 2:** one-page signup, or a 3-step wizard?
3. **Confirm decision 3:** non-blocking email verification, or require it before the storefront goes live?
4. **Domain:** `dukkani.jo`, `dukkani.app`, or another?
5. **Email provider:** Resend, Brevo, or existing SMTP?
6. **Legal drafts:** include terms/privacy drafts in this phase, knowing they need a lawyer's review?

Once confirmed, switch out of Plan mode and start with **Phase 1 (data + provisioning)**, then **Phase 2 (registration)**.
