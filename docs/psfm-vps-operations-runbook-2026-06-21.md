# PSFM VPS Operations Runbook

Date: 2026-06-21  
Environment role: Staging, tools, admin support, and future controlled deployments  
Production rule: Do not migrate or repoint the main `premium-sa.com` website without a separate cutover plan.

## 1. Server Identity

| Item | Value |
| --- | --- |
| Provider | DreamHost Self-Managed VPS |
| VPS label | Docker + Portainer - 208.113.212.56 |
| DreamHost server name | vm590 |
| Region | US East |
| Public IP | 208.113.212.56 |
| Approved tools domain | https://apps.premium-sa.com |
| Direct IP URL | https://208.113.212.56 |
| SSH user | debian |
| SSH key path | `C:\Users\alaud\.ssh\psfm_dreamhost_dh_8hnbj2_ed25519` |
| Portainer edition | Community Edition |
| Docker platform | Standalone Docker |

## 2. Current Purpose

Use this VPS first as a controlled PSFM operations layer:

- Portainer management at `https://apps.premium-sa.com`.
- Docker staging previews and internal tools.
- Admin-support utilities and future automation.
- Safe deployment rehearsal before any production migration.

Do not use it yet as:

- The live `premium-sa.com` production server.
- The live `psfm-sa.com` production server.
- A replacement for DreamHost `sql19806`.
- A destination for unmanaged database migrations.

## 3. Verified Baseline

| Check | Expected State |
| --- | --- |
| DNS | `apps.premium-sa.com` resolves to `208.113.212.56` |
| HTTPS | `https://apps.premium-sa.com` serves with valid SSL |
| SSH | `debian@208.113.212.56` works with the PSFM SSH key |
| Containers | `caddy` and `portainer` running |
| Base stack | `docker-platform` present |
| Published ports | Caddy owns public HTTP/HTTPS ports `80` and `443` |

## 4. Routine Access

SSH:

```powershell
ssh -i "$env:USERPROFILE\.ssh\psfm_dreamhost_dh_8hnbj2_ed25519" debian@208.113.212.56
```

Portainer:

```text
https://apps.premium-sa.com
```

Use the Portainer admin account created during first setup. Do not share the initial `admin` password broadly; create named operator accounts before team handoff.

## 5. Safe Restart Commands

Use container-level restarts first. Avoid full VPS restart unless the server itself is unhealthy.

```bash
docker restart portainer
docker restart caddy
docker ps
```

Full DreamHost server restart is reserved for:

- Docker daemon or host-level failure.
- Kernel/system updates that require reboot.
- DreamHost support instruction.
- A documented maintenance window.

## 6. Forbidden Actions

Do not perform these actions without a dated backup and approval:

- Delete, stop, or recreate the `docker-platform` stack.
- Delete the `caddy` or `portainer` containers.
- Change DNS for `premium-sa.com` root or `www`.
- Modify DreamHost `vps69867` or `sql19806`.
- Import production databases into the VPS without a staging isolation plan.
- Store `.env`, database dumps, CRM exports, or backups in a public web path.

## 7. Weekly Backup Plan

Goal: protect Docker volume data and future staged app state without touching live production data.

Recommended retention:

- 7 daily local snapshots where storage allows.
- 4 weekly snapshots for operational rollback.
- Monthly off-server copy for critical tools after active app deployment begins.

Manual backup command pattern:

```bash
mkdir -p ~/psfm-vps-backups/$(date +%F)
docker ps --format 'table {{.Names}}\t{{.Image}}\t{{.Status}}\t{{.Ports}}' > ~/psfm-vps-backups/$(date +%F)/containers.txt
docker volume ls > ~/psfm-vps-backups/$(date +%F)/volumes.txt
docker inspect caddy portainer > ~/psfm-vps-backups/$(date +%F)/docker-platform-inspect.json
```

Volume backup pattern, to be used only after confirming the target volume name:

```bash
docker run --rm -v VOLUME_NAME:/volume -v ~/psfm-vps-backups/$(date +%F):/backup alpine tar czf /backup/VOLUME_NAME.tgz -C /volume .
```

Restore rule:

- Never restore over a running production-like app.
- Stop the app container first.
- Preserve the failed/current volume before restore.
- Record the restore date, volume, source archive, and validation result.

## 8. Monitoring Checklist

Weekly:

- Confirm `https://apps.premium-sa.com` opens.
- Confirm `docker ps` shows `caddy` and `portainer` running.
- Check disk usage with `df -h`.
- Check Docker storage with `docker system df`.
- Review Caddy and Portainer restart history.

Before adding any new app:

- Confirm which domain/subdomain will be used.
- Confirm no conflict with `premium-sa.com`, `www`, or `psfm-sa.com`.
- Create a rollback note.
- Confirm backup of any persistent volume.

## 9. Production Gate

Before any live site migration to this VPS, require:

- Current production file backup.
- Current production database backup.
- Staging deployment proof.
- Admin login proof.
- Lead/contact form proof.
- SEO/canonical/robots proof.
- DNS rollback values.
- Off-peak cutover window.
- Final approval from PSFM owner.
