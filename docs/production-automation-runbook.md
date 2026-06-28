# PSFM Production Automation Runbook

## Role Mapping
- `premium-sa.com`: main CRM, lead delivery, email, security, scoring, quotation draft, follow-up reminder, sitemap, and backup system.
- `psfm-sa.com`: on-demand lead source that submits secure leads to `premium-sa.com`.

## Required Environment Variables
```env
SMTP_HOST=smtp.postmarkapp.com
SMTP_PORT=587
SMTP_USER=POSTMARK_SERVER_TOKEN
SMTP_PASS=POSTMARK_SERVER_TOKEN
MAIL_FROM_ADDRESS=info@premium-sa.com
MAIL_FROM_NAME="Premium Support Facility Management Ltd (PSFM)"

BACKUP_MAIL_HOST=smtp.gmail.com
BACKUP_MAIL_PORT=587
BACKUP_MAIL_USERNAME=PSFM_GOOGLE_WORKSPACE_EMAIL
BACKUP_MAIL_PASSWORD=GOOGLE_WORKSPACE_APP_PASSWORD
BACKUP_MAIL_FROM_ADDRESS=info@premium-sa.com
BACKUP_MAIL_FROM_NAME="Premium Support Facility Management Ltd (PSFM)"

PSFM_CONTACT_RECIPIENT=info@premium-sa.com
PSFM_SALES_RECIPIENT=sales@premium-sa.com
PSFM_CAREERS_RECIPIENT=info@premium-sa.com
PSFM_VENDOR_RECIPIENT=sales@premium-sa.com
PSFM_ON_DEMAND_NOTIFY_EMAIL=info@psfm-sa.com
LEAD_NOTIFY_EMAIL=info@premium-sa.com
LEAD_WEBHOOK_URL=
LEAD_INGEST_TOKEN=GENERATED_LONG_SECRET
LEAD_REQUIRE_INGEST_TOKEN=true
LEAD_ALLOWED_ORIGINS=https://www.premium-sa.com,https://premium-sa.com,https://www.psfm-sa.com,https://psfm-sa.com

RECAPTCHA_ENABLED=true
RECAPTCHA_SITE_KEY=SITE_KEY
RECAPTCHA_SECRET_KEY=SECRET_KEY
RECAPTCHA_MIN_SCORE=0.5

WHATSAPP_ALERT_ENABLED=false
WHATSAPP_ALERT_PROVIDER=
WHATSAPP_ALERT_WEBHOOK_URL=
WHATSAPP_ALERT_TOKEN=
WHATSAPP_ALERT_TO=

QUEUE_CONNECTION=database
APP_TIMEZONE=Asia/Riyadh
```

Generate the shared ingest token on the VPS:
```bash
php -r "echo bin2hex(random_bytes(32)).PHP_EOL;"
```
Use the same value for `premium-sa.com` and `psfm-sa.com`.

`psfm-sa.com` server environment:
```env
PSFM_CRM_INGEST_URL=https://www.premium-sa.com/api/lead-ingest
LEAD_INGEST_TOKEN=GENERATED_LONG_SECRET
RECAPTCHA_SITE_KEY=PSFM_SA_SITE_KEY
```

## VPS Deployment Commands
Confirm the live Laravel root first. Do not run production commands until the selected directory contains `artisan`, `.env`, `app/`, `config/`, `routes/`, and `resources/views/`.

```bash
cd __CONFIRMED_PREMIUM_ROOT__
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan psfm:sitemap-generate
php artisan psfm:crm-score-leads --limit=1000
php artisan schedule:list
```

## Queue Worker

Confirmed production root for `premium-sa.com` is expected to be `/home/dh_8hnbj2/premium-sa.com`, but it must be rechecked before any live mutation. The worker must run as the same hosting account that owns that Laravel root: `dh_8hnbj2`.

```bash
php artisan queue:work database --queue=leads,default --sleep=3 --tries=3 --timeout=120
```

Supervisor example is available at:
`deploy/supervisor/psfm-leads-worker.conf.example`

Before copying the Supervisor file, replace `__CONFIRMED_PREMIUM_ROOT__` with the verified live Laravel root. Do not install this worker as `psfm1`; that is the separate on-demand portal account, not the `premium-sa.com` Laravel owner.

If DreamHost does not provide Supervisor or root-assisted install, keep the safe cron-based queue fallback:

```bash
* * * * * cd /home/dh_8hnbj2/premium-sa.com && php artisan queue:work database --queue=leads,default --stop-when-empty --sleep=3 --tries=3 --timeout=120 >> storage/logs/queue-cron.log 2>&1
```

Supervisor reload:
```bash
sudo cp deploy/supervisor/psfm-leads-worker.conf.example /etc/supervisor/conf.d/psfm-leads-worker.conf
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl restart psfm-leads-worker:*
sudo supervisorctl status
```

## Scheduler Cron
```bash
* * * * * cd __CONFIRMED_PREMIUM_ROOT__ && php artisan schedule:run >> /dev/null 2>&1
```

Scheduled jobs:
- `psfm:sitemap-generate` daily at 02:10.
- `psfm:backup-local` daily at 02:30.
- `psfm:crm-score-leads --limit=250` daily at 03:00 Asia/Riyadh.
- `psfm:crm-followup-digest` daily at 08:00 Asia/Riyadh.

## Composer Availability

If `composer` is missing on the VPS, do not change PHP dependencies directly in production. Use one of these safe paths:
- Ask DreamHost support to enable Composer for the `dh_8hnbj2` shell user.
- Install `composer.phar` under the user account using the official Composer installer and checksum verification.
- Build and test `vendor/` on a trusted build machine, then deploy the tested artifact without changing `composer.lock` on production.

## Lead Flow
```mermaid
flowchart TD
    A["premium-sa.com forms and CTA clicks"] --> B["reCAPTCHA, honeypot, rate/security checks"]
    C["psfm-sa.com on-demand form and CTA clicks"] --> D["Server-side LEAD_INGEST_TOKEN"]
    D --> B
    B --> E["premium-sa.com CRM leads table"]
    E --> F["Opportunity score and internal quotation draft"]
    E --> G["Queued lead delivery job"]
    G --> H["Postmark email"]
    G --> I["Backup Gmail SMTP"]
    G --> J["Webhook / WhatsApp alert if enabled"]
    E --> K["Admin CRM dashboard, notes, assignment, timeline, CSV export"]
    K --> L["Follow-up reminder digest at 08:00"]
```

## CRM Readiness
- Lead list, filters, status, pipeline stage, assignment, notes, timeline, delivery attempts, and CSV export are available in the admin CRM.
- Enterprise pipeline stages are `New Lead`, `Qualified`, `Contacted`, `Site Visit Scheduled`, `Quotation Sent`, `Negotiation`, `Won`, `Operations Started`, `Follow-up`, `Lost`, and `Spam/Fake`.
- Opportunity score and hot lead quick filter are available for sales prioritization.
- Internal quotation draft is generated for review only; it is not automatically sent to clients.
- Follow-up reminders run from the scheduler and send a Gmail inbox digest through the same primary/backup mail setup.

## Growth Readiness
- DataLayer events are available for Google Ads, GA4, GTM, and retargeting:
  - `psfm_cta_interaction`
  - `psfm_form_submit`
  - `psfm_growth_conversion`
- Recommended GTM mapping:
  - `whatsapp_lead` -> WhatsApp conversion.
  - `call_lead` -> call conversion.
  - `email_lead` -> email lead conversion.
  - `quote_lead` -> quote/contact conversion.
  - `service_lead` and `on_demand_booking_lead` -> service booking conversion.

## Security Checklist
- Production `.env` is not public.
- `LEAD_INGEST_TOKEN` is a long random secret and is shared only between `psfm-sa.com` and `premium-sa.com`.
- `LEAD_REQUIRE_INGEST_TOKEN=true` in production.
- Google reCAPTCHA v3 keys are set for both domains.
- Admin and CRM routes remain behind admin authentication and noindex controls.
- Storage fallback lead logs and CRM exports are not web-public.
- SMTP credentials, webhook URLs, WhatsApp tokens, and app passwords are never hardcoded.

## Remaining Production Risks
- Postmark, Google Workspace, reCAPTCHA, and WhatsApp provider credentials must be supplied on the VPS.
- `premium-sa.com` email DNS must be hardened before Postmark cutover. While DreamHost SMTP is active, SPF should include the approved DreamHost/MailChannels sender in addition to Google Workspace. Add DMARC in monitor mode first, then tighten after verified delivery.
- Postmark must not become the primary sender until its DKIM, Return-Path, and sender/domain verification are complete.
- Queue worker and scheduler must be monitored after deployment.
- Backup restore should be tested monthly, not only backup creation.
- GTM/Google Ads conversion labels must be configured inside GTM/Ads after the hooks are deployed.
