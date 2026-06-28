# PSFM Final Hardening And Blocker Resolution

## Executive Summary
- `premium-sa.com` remains the main CRM, admin, lead delivery, scoring, sitemap, backup, email, and security system.
- `psfm-sa.com` remains the on-demand portal only and continues feeding leads into `premium-sa.com`.
- Current priority is stability first. No provider switch, DNS change, or live queue-service replacement should happen until the required support/access items are confirmed.

## Current Verification Snapshot
| Area | Result | Action |
|---|---|---|
| Expected Laravel root | `/home/dh_8hnbj2/premium-sa.com` | Reconfirm before any live mutation. |
| Public route check | `premium-sa.com` homepage, contact, service, `psfm-sa.com` homepage and contact return `200` | Healthy from public HTTP check. |
| Local Composer | Not available on local PATH or as `composer.phar` in this checkout | Avoid dependency changes unless Composer is available on build/VPS. |
| Production queue approach | Cron-based `queue:work --stop-when-empty` is the safe fallback | Keep until Supervisor is enabled by DreamHost/root support. |
| Supervisor config | Worker user must be `dh_8hnbj2` for premium app | Corrected local example. |
| `premium-sa.com` SPF | Currently Google-only: `v=spf1 include:_spf.google.com ~all` | Merge DreamHost/MailChannels only if DreamHost SMTP remains active. |
| `premium-sa.com` DMARC | Missing | Add monitor-mode DMARC before stricter enforcement. |
| Postmark | Planned, not active cutover | Wait for DKIM, Return-Path, SPF/DMARC verification. |
| `psfm-sa.com` notification mailbox | Keep current temporary internal recipient | Switch only after psfm-sa.com domain mailbox forwarding passes live tests. |

## Queue Worker Resolution
### Preferred
- Ask DreamHost/VPS support to install or enable Supervisor.
- Install worker only after confirming the root and making a fresh backup.
- Use account owner `dh_8hnbj2`, not `psfm1`.

### Supervisor Command Target
```bash
php /home/dh_8hnbj2/premium-sa.com/artisan queue:work database --queue=leads,default --sleep=3 --tries=3 --timeout=120
```

### Safe Fallback
If Supervisor is unavailable, keep this cron job:
```bash
* * * * * cd /home/dh_8hnbj2/premium-sa.com && php artisan queue:work database --queue=leads,default --stop-when-empty --sleep=3 --tries=3 --timeout=120 >> storage/logs/queue-cron.log 2>&1
```

## Composer Resolution
- First check `composer --version`.
- If unavailable, check `php composer.phar --version` inside `/home/dh_8hnbj2/premium-sa.com`.
- If still unavailable, do not run dependency updates directly on production.
- Safe options:
  - DreamHost enables Composer for the shell user.
  - Install user-local `composer.phar` with checksum verification.
  - Deploy a tested `vendor/` artifact from a build machine.

## Email Deliverability Resolution
### Keep Now
- DreamHost SMTP remains active.
- Gmail backup SMTP remains active.
- No Postmark cutover yet.

### DNS Work Before Postmark Cutover
- Add or merge SPF for current sender path.
- Add DMARC monitor mode, for example:
```dns
_dmarc.premium-sa.com TXT "v=DMARC1; p=none; rua=mailto:dmarc@premium-sa.com"
```
- Add Postmark DKIM and Return-Path only from the actual Postmark dashboard values.
- Move Postmark to primary only after verification passes and test leads deliver successfully.

## psfm-sa.com On-Demand Recipient
- Keep current internal recipient until the approved domain mailbox is proven.
- Switch `PSFM_ON_DEMAND_NOTIFY_EMAIL` only after:
  - the mailbox exists,
  - forwarding reaches all approved backup inboxes,
  - a live on-demand booking notification is received,
  - failed jobs remain `0`.

## Validation Checklist
- Reconfirm production root markers: `artisan`, `.env`, `app/`, `config/`, `routes/`, `resources/views/`.
- Confirm a fresh pre-change backup exists.
- Run queue health checks: scheduler list, failed jobs, jobs table count, queue cron log, delivery attempts.
- Submit one premium contact QA lead and one psfm on-demand QA lead.
- Confirm CRM record, delivery attempts, email success, admin visibility, and clean page URL.
- Confirm missing reCAPTCHA token is rejected.
- Confirm anonymous `/api/lead-ingest` remains `403`.
- Remove QA leads, linked source records, activities, notes, delivery attempts, security events, and queued jobs.

## DreamHost / Support Request
Send this to DreamHost support:

> Please enable or install Supervisor for the shell user `dh_8hnbj2` so the Laravel queue worker for `/home/dh_8hnbj2/premium-sa.com` can run continuously. The worker command is:
> `php /home/dh_8hnbj2/premium-sa.com/artisan queue:work database --queue=leads,default --sleep=3 --tries=3 --timeout=120`
> If Supervisor cannot be enabled, please confirm that the current cron-based queue fallback is acceptable and confirm whether Composer is available globally or can be installed as user-local `composer.phar`.

## Remaining Risks
- Supervisor requires DreamHost/root support.
- Composer availability still needs VPS confirmation before future dependency changes.
- `premium-sa.com` lacks DMARC and has Google-only SPF in current public DNS.
- Postmark migration remains blocked until Postmark DNS verification is complete.
- psfm-sa.com domain mailbox routing should not be switched until forwarding is proven.
- Google Search Console recrawl remains external if console login is unavailable.
