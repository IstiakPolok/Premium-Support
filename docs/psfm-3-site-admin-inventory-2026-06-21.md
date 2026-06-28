# PSFM 3-Site And Admin Panel Inventory

Date: 2026-06-21  
Purpose: define safe operating boundaries before staging or migration work.

## 1. Site Boundary Map

| Site | Local Source | Current Role | Technology | Production Rule |
| --- | --- | --- | --- | --- |
| Main PSFM site | `C:\Users\alaud\Desktop\premium-sa.com - web` | Live commercial site and admin/CRM source | Laravel 12, PHP 8.2, Vite, Tailwind | Keep live hosting unchanged until staging QA and migration gate pass |
| PSFM on-demand site | `C:\Users\alaud\Desktop\premium-sa.com - web\psfm-sa-on-demand-site` | Separate lightweight public package | Standalone PHP/static package | Do not upload to `premium-sa.com`; target is `https://www.psfm-sa.com` |
| PSFM Bangladesh source | `C:\Users\alaud\Desktop\premium-sa.com - web\psfm-bangladesh-source-recovered` | Source/recovered project, staging candidate | Next.js 16, React 19, TypeScript | Treat as source-only until deployment target is confirmed |

## 2. Main Laravel Site Inventory

| Area | Current Finding |
| --- | --- |
| Framework | Laravel 12 with PHP `^8.2` |
| Frontend build | Vite with Tailwind, Alpine, Axios |
| Admin entry | `/admin/login`, `/admin/dashboard` |
| Admin route count | 270 admin routes from local route list |
| CRM/lead surface | `AdminLeadController`, lead action, notes, export, soft-delete/force-delete routes |
| Automation surface | `AutomationCenterController`, `SeoAutomationController`, `CampaignStudioController` |
| Multi-site surface | `ManagedSiteController` under `/admin/dashboard/multi-site-control` |
| Scheduler/queue assets | `deploy/cron/psfm-scheduler.cron`, `deploy/supervisor/psfm-leads-worker.conf.example` |
| Production database | Must be mapped before staging; DreamHost `sql19806` may be involved |
| File uploads/media | Must be backed up before staging copy or migration |

Required environment groups for staging review:

- App: `APP_ENV`, `APP_URL`, `APP_KEY`, `APP_DEBUG`.
- Database: `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- Queue: `QUEUE_CONNECTION`.
- Mail: primary `MAIL_*` and backup `BACKUP_MAIL_*`.
- Leads: `LEAD_INGEST_TOKEN`, `LEAD_REQUIRE_INGEST_TOKEN`, `LEAD_ALLOWED_ORIGINS`, `LEAD_NOTIFY_EMAIL`.
- Security: `RECAPTCHA_*`.
- Analytics/SEO: `PSFM_GA4_MEASUREMENT_ID`, Search Console verification, Meta Pixel/GTM toggles.
- AI/tools: `OPENAI_API_KEY`, `PSFM_AI_*`, MCP-related `PSFM_MCP_*`.

## 3. On-Demand Site Inventory

| Area | Current Finding |
| --- | --- |
| Source boundary | `psfm-sa-on-demand-site` |
| Target domain | `https://www.psfm-sa.com` |
| Upload target | `/home/psfm1/psfm-sa.com` |
| Critical files | `.htaccess`, `index.php`, `sitemap.xml`, `robots.txt`, `assets/styles.css`, `assets/app.js` |
| Lead integration | `PSFM_CRM_INGEST_URL=https://www.premium-sa.com/api/lead-ingest` |
| Token rule | `LEAD_INGEST_TOKEN` must match the main Laravel site production token |
| Rollback rule | Restore timestamped backup of `/home/psfm1/psfm-sa.com` |

Do not deploy this package to the main `premium-sa.com` Laravel root.

## 4. Bangladesh Source Inventory

| Area | Current Finding |
| --- | --- |
| Source boundary | `psfm-bangladesh-source-recovered` |
| Framework | Next.js 16, React 19, TypeScript |
| Scripts | `npm run build`, `npm run start`, `npm run lint` |
| Current status | Source/recovered project, not approved as live production |
| Staging rule | Use a non-production subdomain only after build and content review |

Suggested staging name:

```text
bd-staging.premium-sa.com
```

## 5. Admin Panel Readiness Gate

Before staging the main Laravel admin panel on the VPS, complete:

- Confirm production database host and database name without exposing credentials.
- Confirm which tables belong to leads, service bookings, vendor registrations, users/admins, blog/content, and settings.
- Export a production database backup.
- Export media/uploads backup.
- Confirm admin login path, super-admin account ownership, and named operator accounts.
- Confirm email settings for lead alerts and backup mail.
- Confirm reCAPTCHA keys and allowed origins for staging.
- Confirm `LEAD_INGEST_TOKEN` strategy for `psfm-sa.com`.

Admin QA scenarios:

- Admin login/logout.
- Dashboard load.
- Leads list, note, status/action, export.
- Service booking list/detail/workflow.
- Contact list/detail/status.
- Vendor registration workflow.
- Job applications and careers.
- Blog/service/page-section create/edit using `QA TEST - DO NOT PUBLISH`, then cleanup.
- SEO automation view only unless explicitly approved.
- Cache/sitemap actions only after backup.

## 6. Staging Deployment Order

Use the VPS only after each item passes its local build/check gate.

| Order | Candidate | Suggested Subdomain | Gate |
| --- | --- | --- | --- |
| 1 | Internal tools / small utility apps | `tools.premium-sa.com` or under `apps.premium-sa.com` | Docker-only, no production data |
| 2 | Main Laravel staging | `staging.premium-sa.com` | DB/media backup and isolated staging env |
| 3 | On-demand staging | `ondemand-staging.premium-sa.com` | Confirm ingest token and CRM endpoint |
| 4 | Bangladesh staging | `bd-staging.premium-sa.com` | Next build/lint and content approval |

## 7. Production Migration Gate

Do not migrate any live site until all are true:

- Staging URL works with HTTPS.
- Admin login and public pages pass smoke QA.
- Contact/lead flows deliver to the expected inbox/CRM.
- Database restore test is documented.
- Media/uploads restore test is documented.
- SEO crawl basics pass: canonical, robots, sitemap, key routes.
- DNS rollback values are recorded.
- Off-peak cutover window is approved.

## 8. Open Items

- Confirm exact production database ownership for `sql19806`.
- Confirm current live hosting path for `premium-sa.com`.
- Confirm current live hosting path and DNS ownership for `psfm-sa.com`.
- Decide whether Bangladesh project should become a public site, internal portfolio, or archive.
- Create named Portainer users for PSFM operators before sharing access.
