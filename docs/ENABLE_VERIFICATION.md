# Dukkani — Switching on verification (email or WhatsApp)

**Date:** 2026-11-30
**Status:** Reference — nothing here is built yet except email link verification.
**Related:** [`SELF_SERVE_MILESTONES.md`](./SELF_SERVE_MILESTONES.md) (M0, M3, M4)

This answers: *"What do I have to do to activate email OTP or WhatsApp?"*

Today the app already sends **email verification links** and **password-reset
links** (M3). Both fall back to `MAIL_MAILER=log` when no provider is set, so
they are safe to run dark. The steps below switch them on for real, and add a
WhatsApp option if you decide to.

---

## Where the app stands today

| Piece | State | File |
|---|---|---|
| Email verification link | Built, sends via `MAIL_MAILER` | `app/Mail/VerifyEmailMail.php` |
| Password reset link | Built | `app/Mail/ResetPasswordMail.php` |
| Welcome email | Built | `app/Mail/WelcomeMail.php` |
| New-store alert to owner | Built | `app/Mail/NewStoreMail.php` |
| Mail transport | `log` (writes to `storage/logs`) | `config/mail.php` |
| Resend key slot | Present, unused | `config/services.php` |
| WhatsApp / SMS OTP | **Not built** | — |
| "Confirm your WhatsApp" checklist step | **Dropped in M4** (no OTP yet) | `onboarding/welcome.blade.php` |

Everything is sent **synchronously** (no queue worker), so a real provider just
needs env vars — no infrastructure.

---

## Path A — Email verification (recommended, cheapest)

Email is already wired. To deliver for real you need a domain and a provider.

### Prerequisites

1. **A domain** (~USD 10–15/year). Any TLD works; `dukkani.jo` is ideal but not
   required to start. A domain is what lets you authenticate mail — without one
   you can only send from a provider's shared address.
2. **A mail provider.** Both have usable free tiers:
   - **Resend** — free ~100/day, 3,000/month, 3 domains.
   - **Brevo** — free 300/day.
3. **DNS access** for SPF, DKIM, and DMARC.

> Without a domain you can still test to *yourself* only: Resend's
> `onboarding@resend.dev` delivers to the account owner's address; Brevo lets you
> verify a single personal sender but cannot sign SPF/DKIM, so it often lands in
> spam. Fine for a smoke test, not for sellers.

### Steps

1. Add the domain in Resend/Brevo and create the DNS records it shows
   (SPF `TXT`, DKIM `TXT`/`CNAME`, and a `DMARC` `TXT` such as
   `v=DMARC1; p=none; rua=mailto:dmarc@yourdomain`).
2. Wait for the provider to show the domain **verified**.
3. Create an API key.
4. Set these env vars on Render (SMTP works with any provider, no package
   needed):

   ```dotenv
   APP_URL=https://your-app.onrender.com
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.resend.com        # or smtp-relay.brevo.com
   MAIL_PORT=465                    # 465 SSL, or 587 TLS
   MAIL_USERNAME=resend             # Brevo: your login email
   MAIL_PASSWORD=re_xxxxxxxxxxxx    # the API key / SMTP key
   MAIL_FROM_ADDRESS=no-reply@yourdomain
   MAIL_FROM_NAME="دكّاني"
   ADMIN_EMAIL=owner@yourdomain     # new-store alerts
   ```

   Optional: `composer require resend/resend-laravel` lets you use
   `MAIL_MAILER=resend` with `RESEND_API_KEY` instead of SMTP.
5. Send a test to a Gmail **and** an Outlook address, and score it at
   mail-tester.com (target **9+/10**). Fix DMARC/SPF if it is lower.

### Email *OTP* (a 6-digit code) instead of a link

The current flow uses a signed **link** (one tap, fewer steps, already built).
If you specifically want a numeric code:

- Add a `verification_codes` table (user, hashed code, `expires_at`, attempts).
- Send the code in the existing mailable, and add a small "enter code" form.
- Throttle attempts per user/IP.

This is optional polish, not required — the link already verifies and resets.

---

## Path B — WhatsApp OTP (per-message cost, more setup)

WhatsApp one-time passcodes use Meta's **authentication template** — a fixed
message Meta controls: *"<CODE> is your verification code"* with a copy-code
button.

### Hard prerequisites

1. **Meta Business Portfolio, fully verified.** Unverified businesses cannot
   create authentication/OTP templates. Expect to upload business documents and
   wait ~1–5 business days.
2. **A phone number for the business** that is *not* already used by a regular
   WhatsApp app (or migrate that number — you lose personal WhatsApp on it).
3. **WhatsApp Business Cloud API** access. Free directly from Meta, or via a BSP
   (Twilio, 360dialog, Vonage, Infobip) — BSPs add their own fees but less setup.
4. **An authentication template** approved by Meta (fixed text + OTP button).
5. **Billing.** WhatsApp bills **per message**, including authentication
   messages. Rates are set per country and change over time — check the current
   rate for Jordan on Meta's pricing page (order of a few US cents each).

### Code you would add to Dukkani

- Migration: `verification_codes` (or columns on `users`) — hashed code,
  `expires_at`, `attempts`, `sent_at`.
- `WhatsAppOtpService`: `POST https://graph.facebook.com/v<version>/<PHONE_ID>/messages`
  with the approved authentication template and the recipient number.
- `WhatsAppOtpController`: send + verify, throttled; both endpoints work without
  JavaScript like the rest of the app.
- Re-add the "Confirm your WhatsApp" checklist step on the welcome screen,
  gated behind a flag so it stays hidden until a provider is configured.
- Env vars:

  ```dotenv
  WHATSAPP_OTP_ENABLED=false
  WHATSAPP_CLOUD_TOKEN=EAAG...
  WHATSAPP_PHONE_NUMBER_ID=1234567890
  WHATSAPP_OTP_TEMPLATE=dukkani_code
  ```

### Cheaper alternatives to raw Cloud API

- **Twilio Verify** — it generates, sends, and checks the code for you (WhatsApp
  or SMS); quicker to integrate, slightly pricier per message.
- **Local Jordanian SMS gateway** — plain SMS OTP via a local aggregator; no Meta
  business verification, but per-SMS cost and local setup.

---

## Recommendation

1. **Now:** keep `MAIL_MAILER=log` while building dark — no cost, no domain.
2. **First subscriber:** do Path A (domain + Resend/Brevo). That is the whole
   "M0" list and it makes every existing email real. No code changes needed.
3. **Only if sellers ask for it:** add WhatsApp OTP (Path B). It is the most
   expensive and slowest to switch on, and email already covers verification and
   recovery.

Nothing in Path B blocks shipping — the funnel works today with email links
(and, dark, with `MAIL_MAILER=log`).
