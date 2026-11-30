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

## Path A — Email via Brevo (free, recommended)

Brevo's free plan sends **300 emails/day** — enough for early self-serve — and
this project uses it. Email is already wired; only env vars change, no code.

### Step 1 — Right now, without a domain (test to yourself)

You can send real mail today without buying anything, as long as the only
recipient is an address you own.

1. Create a Brevo account and finish the account validation prompt (Brevo may
   ask for a phone or anti-abuse check before the first send).
2. **Senders, Domains & Dedicated IPs → Senders** → add an address you can read
   (e.g. your Gmail) and confirm it via the email Brevo sends.
3. **SMTP & API → SMTP** tab → copy the **login** and the **SMTP key**. The key
   is the password (not your normal account password).
4. Set these on Render (or in `.env` locally). `APP_URL` stays the
   `*.onrender.com` URL until the domain exists:

   ```dotenv
   APP_URL=https://your-app.onrender.com
   MAIL_MAILER=smtp
   MAIL_HOST=smtp-relay.brevo.com
   MAIL_PORT=587
   MAIL_SCHEME=null
   MAIL_USERNAME=your-brevo-login@smtp-brevo.com
   MAIL_PASSWORD=your-smtp-key
   MAIL_FROM_ADDRESS=the-sender-you-verified@gmail.com
   MAIL_FROM_NAME="دكّاني"
   ADMIN_EMAIL=owner@yourdomain
   ```

   Port 587 with STARTTLS is Brevo's default. If it refuses the connection, try
   `MAIL_PORT=465` with `MAIL_SCHEME=smtps`.

5. Send a test to yourself and confirm it lands in the inbox, not spam.

> **Deliverability caveat:** a free sender (gmail.com, outlook.com, …) cannot be
> authenticated with SPF/DKIM, so mail to *other* people — real sellers — may go
> to spam. Sending to yourself is fine for a smoke test; do not use a free sender
> for real signups.

### Step 2 — When the first subscriber arrives (do this once)

1. Buy the domain.
2. **Senders, Domains & Dedicated IPs → Domains** → add the domain. Brevo shows
   **SPF**, **DKIM**, and **DMARC** records — add each at your DNS provider
   (DMARC e.g. `v=DMARC1; p=none; rua=mailto:dmarc@yourdomain`).
3. Wait until Brevo marks the domain **authenticated**.
4. Change `MAIL_FROM_ADDRESS` to `no-reply@yourdomain` and `ADMIN_EMAIL` to the
   owner's real inbox.
5. Send a test to a Gmail **and** an Outlook address and score it at
   mail-tester.com (target **9+/10**). Fix SPF/DKIM/DMARC if it is lower.

Brevo's menu names shift occasionally; the values above are what matter —
`smtp-relay.brevo.com`, port 587, the SMTP login, and the SMTP key.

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

1. **Now:** keep `MAIL_MAILER=log` while building dark — no cost, no domain. Or
   set up Brevo's free sender (Path A, Step 1) to test real mail to yourself.
2. **First subscriber:** finish Path A (buy the domain, authenticate it in Brevo,
   switch `MAIL_FROM_ADDRESS`). That is the whole "M0" list and it makes every
   existing email real. No code changes needed.
3. **Only if sellers ask for it:** add WhatsApp OTP (Path B). It is the most
   expensive and slowest to switch on, and email already covers verification and
   recovery.

Nothing in Path B blocks shipping — the funnel works today with email links
(and, dark, with `MAIL_MAILER=log`).
