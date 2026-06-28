# PSFM VPS Production Deployment Checklist

## Production Environment
- Set `APP_ENV=production`, `APP_DEBUG=false`, and the correct `APP_URL=https://www.premium-sa.com`.
- Configure database credentials, run `php artisan migrate --force`, and confirm the CRM tables exist.
- Configure `QUEUE_CONNECTION=database` and run a supervised queue worker for the `default,leads` queues.
- Add the Laravel scheduler cron: `* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1`.
- Install the Supervisor example from `deploy/supervisor/psfm-leads-worker.conf.example` and confirm it restarts automatically.
- Run `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`, and `php artisan event:cache` after deployment.

## Email And Lead Delivery
- Primary SMTP: Postmark or another transactional provider using `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`, `MAIL_FROM_ADDRESS`, and `MAIL_FROM_NAME`.
- Backup SMTP: Google Workspace Gmail using `BACKUP_MAIL_HOST`, `BACKUP_MAIL_PORT`, `BACKUP_MAIL_USERNAME`, `BACKUP_MAIL_PASSWORD`, `BACKUP_MAIL_FROM_ADDRESS`, and `BACKUP_MAIL_FROM_NAME`.
- Set `LEAD_NOTIFY_EMAIL` to the Gmail inbox that should receive lead alerts.
- Set `LEAD_WEBHOOK_URL` only when an external CRM, automation tool, or WhatsApp alert relay is ready.
- Set `LEAD_INGEST_TOKEN` and keep `LEAD_REQUIRE_INGEST_TOKEN=true` before connecting psfm-sa.com.
- Run `php artisan psfm:crm-score-leads --limit=1000` after the first production migration to backfill hot-lead scores and internal quotation drafts.

## Spam Protection
- Create Google reCAPTCHA v3 keys for `premium-sa.com` and add `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY`, and `RECAPTCHA_MIN_SCORE=0.5`.
- Keep honeypot fields enabled on contact, service enquiry, vendor registration, career application, AI assistant, and psfm-sa.com booking forms.
- Review `lead_security_events` weekly for repeated fake lead patterns.
- Add abusive IPs to `blocked_ips` with a reason and optional expiry.

## SEO And Indexing
- Confirm `robots.txt` references `https://www.premium-sa.com/sitemap.xml`.
- Run `php artisan psfm:sitemap-generate` after CMS changes and confirm home, services, locations, blogs, contact, vendor registration, and Arabic priority URLs are present.
- Run `php artisan psfm:seo-title-audit --url=https://www.premium-sa.com/sitemap.xml` before publishing SEO/content changes and keep duplicate title groups at `0`.
- Verify public pages include canonical, hreflang where applicable, Open Graph, Twitter tags, and schema.
- Confirm admin, dashboard, CRM, exports, and internal routes are blocked from indexing by authentication and noindex headers/templates.

## Speed And Caching
- Enable OPcache for PHP.
- Enable gzip or Brotli at the web server or Cloudflare level.
- Serve static assets with long cache headers and cache-busting query strings.
- Use Cloudflare/CDN caching for public assets while bypassing admin, login, forms, and CRM routes.
- Compress uploaded images to WebP/JPEG and keep explicit width/height and lazy loading on public pages.

## Backup And Restore
- Run `php artisan psfm:backup-local` nightly from scheduler.
- Confirm `php artisan psfm:crm-followup-digest --dry-run` runs successfully before enabling the 08:00 reminder digest.
- Store daily database and media backups outside the public web root.
- Keep 7 daily, 30 weekly/monthly working backups, and 90-day strategic retention where storage allows.
- Take a pre-deploy database and media backup before each production release.
- Perform a monthly restore test on a staging server.

## VPS Security
- Enforce HTTPS and canonical www/non-www redirects.
- Protect `.env`, logs, storage fallback lead logs, CRM exports, and backup folders from public access.
- Configure SPF, DKIM, and DMARC for PSFM sending domains.
- Restrict SSH access and use strong admin passwords and 2FA where available.
- Monitor `storage/logs`, failed jobs, lead delivery failures, and server disk space.

## Rollback
- Keep the previous release folder and database backup before deployment.
- If deployment fails, restore files, restore database if migrations changed data, clear caches, and restart queue workers.
