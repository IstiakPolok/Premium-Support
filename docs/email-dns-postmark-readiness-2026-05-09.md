# PSFM Email DNS Hardening And Postmark Readiness Plan

## Scope
- Do not switch production SMTP to Postmark yet.
- Keep DreamHost SMTP stable for production mail.
- Keep Gmail SMTP as backup/internal visibility only unless domain send-as alignment is verified.
- Preserve existing mailbox receiving and forwarding.
- Do not remove working MX, verification TXT, DKIM, or routing records.

## Current Live DNS Audit

### premium-sa.com
| Record Area | Current Result | Status |
|---|---|---|
| Nameservers | `ns1.dreamhost.com`, `ns2.dreamhost.com`, `ns3.dreamhost.com` | DreamHost DNS is authoritative. |
| MX | `0 mx1.mailchannels.net`, `0 mx2.mailchannels.net` | Keep. This supports current DreamHost/MailChannels mail handling. |
| SPF | `v=spf1 include:_spf.google.com ~all` | Needs merge. Currently authorizes Google only, not DreamHost/MailChannels sending. |
| DKIM | `dreamhost._domainkey.premium-sa.com` TXT exists | Keep. DreamHost DKIM is present. |
| Google DKIM | `google._domainkey.premium-sa.com` not found | Add only if Google Workspace sends as `premium-sa.com` and Google Admin provides a key. |
| Postmark DKIM | `pm._domainkey.premium-sa.com` not found | Add later from Postmark dashboard values. |
| Return-Path | `pm-bounces.premium-sa.com` not found | Add later from Postmark dashboard values. |
| DMARC | `_dmarc.premium-sa.com` not found | Add monitor-mode DMARC before Postmark switch. |
| Other TXT | Google site verification, OpenAI verification, SHA256 verification | Keep. Do not delete. |

### psfm-sa.com
| Record Area | Current Result | Status |
|---|---|---|
| Nameservers | `ns1.dreamhost.com`, `ns2.dreamhost.com`, `ns3.dreamhost.com` | DreamHost DNS is authoritative. |
| MX | `1 SMTP.GOOGLE.com` | Do not change in this pass. Verify in Google/DreamHost panel before any receiving change because this is not the usual multi-record Google Workspace MX shape. |
| SPF | `v=spf1 include:_spf.google.com ~all` | Works for Google sending. Merge DreamHost only if DreamHost sends as this domain. |
| DKIM | `google._domainkey.psfm-sa.com` TXT exists | Keep. Google DKIM is present. |
| DreamHost DKIM | `dreamhost._domainkey.psfm-sa.com` not found | Add only if DreamHost hosted mail actively sends as this domain and DreamHost panel provides the record. |
| Postmark DKIM | `pm._domainkey.psfm-sa.com` not found | Add later from Postmark dashboard values only if Postmark will send for this domain. |
| Return-Path | `pm-bounces.psfm-sa.com` not found | Add later from Postmark dashboard values only if Postmark will send for this domain. |
| DMARC | `v=DMARC1; p=none; rua=mailto:info@psfm-sa.com` | Keep. Confirm reporting mailbox receives or forwards. |
| Other TXT | Google verification, OpenAI verification, numeric verification TXT | Keep. Do not delete. |

## Current Sending Configuration
| Area | Current Safe Position |
|---|---|
| Production mailer | Keep DreamHost SMTP stable. No Postmark switch in this pass. |
| Laravel primary SMTP variables | App supports `SMTP_HOST` / `SMTP_PORT` and `MAIL_HOST` / `MAIL_PORT` environment variables. Production values must be verified on the VPS without exposing secrets before any provider switch. |
| Backup SMTP | `BACKUP_MAIL_*` supports Gmail SMTP backup. Keep as backup/internal only unless send-as alignment is verified. |
| On-demand notifications | Keep current internal recipient temporarily. Switch `PSFM_ON_DEMAND_NOTIFY_EMAIL` only after psfm-sa.com domain mailbox forwarding passes live tests. |

## SPF Plan

### premium-sa.com - Add/Replace One SPF Only
Replace the current Google-only SPF with one merged SPF record:

| Host | Type | Value | Action |
|---|---|---|---|
| `@` | TXT | `v=spf1 mx include:netblocks.dreamhost.com include:relay.mailchannels.net include:_spf.google.com ~all` | Replace current SPF. Do not create a second SPF TXT. |

Why:
- Preserves Google Workspace/Gmail backup authorization.
- Adds DreamHost/MailChannels authorization while DreamHost SMTP remains active.
- Uses one SPF record only.
- Keeps `~all` during transition to avoid hard failures while forwarding and provider migration are still being verified.

### psfm-sa.com - Conditional SPF Merge
If psfm-sa.com only sends through Google, keep current SPF:

| Host | Type | Value | Action |
|---|---|---|---|
| `@` | TXT | `v=spf1 include:_spf.google.com ~all` | Keep if Google-only sending remains true. |

If DreamHost SMTP sends as psfm-sa.com, replace with:

| Host | Type | Value | Action |
|---|---|---|---|
| `@` | TXT | `v=spf1 mx include:netblocks.dreamhost.com include:relay.mailchannels.net include:_spf.google.com ~all` | Replace current SPF only after confirming DreamHost sending is used. |

## Postmark Readiness Records

Do not add generic guessed Postmark keys. Create the sending domain in Postmark first, then copy the exact generated values.

### premium-sa.com Postmark Readiness
| Host | Type | Value | Action |
|---|---|---|---|
| `<postmark-selector>._domainkey` | TXT | `<Postmark-generated DKIM TXT value>` | Add after Postmark shows the exact selector/value. |
| `pm-bounces` or Postmark-provided Return-Path host | CNAME | `pm.mtasv.net` or Postmark-provided value | Add after DKIM setup screen confirms the host/value. |
| `_dmarc` | TXT | `v=DMARC1; p=none; rua=mailto:info@premium-sa.com; adkim=r; aspf=r` | Add now if the reporting mailbox receives mail. Otherwise create/forward a dedicated reporting mailbox first. |

### psfm-sa.com Postmark Readiness
Only add Postmark records for psfm-sa.com if Postmark will actually send notifications as `info@psfm-sa.com`, `support@psfm-sa.com`, or another psfm-sa.com address.

| Host | Type | Value | Action |
|---|---|---|---|
| `<postmark-selector>._domainkey` | TXT | `<Postmark-generated DKIM TXT value>` | Add only if Postmark sends for psfm-sa.com. |
| `pm-bounces` or Postmark-provided Return-Path host | CNAME | `pm.mtasv.net` or Postmark-provided value | Add only if Postmark sends for psfm-sa.com. |
| `_dmarc` | TXT | Existing `v=DMARC1; p=none; rua=mailto:info@psfm-sa.com` | Keep. Change reporting address later only after mailbox/forwarding is verified. |

## What To Keep
- Existing MX records unless mailbox receiving is intentionally migrated.
- Existing Google verification TXT records.
- Existing OpenAI verification TXT records.
- Existing `SHA256`/numeric verification records unless their owner confirms removal.
- Existing `dreamhost._domainkey.premium-sa.com`.
- Existing `google._domainkey.psfm-sa.com`.
- Current DreamHost SMTP and Gmail backup SMTP.
- Current forwarding until replacement forwarding is proven with live tests.

## What Not To Delete
- Do not delete `mx1.mailchannels.net` / `mx2.mailchannels.net` records for premium-sa.com.
- Do not delete Google Workspace SPF unless it is merged into a single SPF record.
- Do not delete psfm-sa.com Google DKIM.
- Do not delete verification TXT records.
- Do not delete current psfm-sa.com MX until Google/DreamHost receiving has been verified and a migration plan exists.
- Do not add a second SPF record on either root domain.

## Postmark Switch Readiness Checklist
- Postmark domain created for `premium-sa.com`.
- Postmark DKIM TXT verified.
- Custom Return-Path CNAME verified.
- DMARC exists with `p=none` and reporting mailbox is receiving reports.
- SPF has one merged record only.
- Test message from Postmark passes SPF/DKIM/DMARC alignment.
- Laravel `.env` is backed up before changes.
- `MAIL_MAILER`/`SMTP_HOST` remains unchanged until DNS verification passes.
- One controlled CRM lead notification succeeds through Postmark.
- Forced primary failure still falls back to Gmail backup and logs the delivery attempt.
- `php artisan queue:failed` remains `0`.

## Queue / Supervisor Blocker Plan
| Item | Status | Safe Action |
|---|---|---|
| Supervisor | Requires DreamHost/root support if unavailable to the shell user | Ask DreamHost to enable Supervisor for `dh_8hnbj2`. |
| Worker owner | Must be `dh_8hnbj2` for premium Laravel app | Do not install as `psfm1`. |
| Temporary queue fallback | Safe as a temporary approved option | Keep cron-based `queue:work --stop-when-empty`. |
| Cron fallback command | `* * * * * cd /home/dh_8hnbj2/premium-sa.com && php artisan queue:work database --queue=leads,default --stop-when-empty --sleep=3 --tries=3 --timeout=120 >> storage/logs/queue-cron.log 2>&1` | Keep until Supervisor is confirmed. |

## Final Safe Next Action
1. In DreamHost DNS, update only `premium-sa.com` SPF to the merged DreamHost + Google record.
2. Add `_dmarc.premium-sa.com` with `p=none` after confirming the reporting mailbox receives mail.
3. Do not add Postmark records until the Postmark dashboard gives exact DKIM and Return-Path values.
4. Do not change Laravel SMTP settings.
5. After DNS propagation, send test mail and verify SPF/DKIM/DMARC before any Postmark SMTP switch.
