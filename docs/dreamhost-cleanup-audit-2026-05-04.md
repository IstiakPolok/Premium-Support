# PSFM DreamHost Cleanup Audit - Updated 2026-05-06

## Corrected Status

- Old-brand cleanup was applied to the local working codebase, not only identified in audit mode.
- Source/build references were removed or replaced in local files. A global source scan now returns no legacy brand text hits outside ignored third-party dependencies.
- Local filename scan returns no old-brand filename hits outside ignored third-party dependencies.
- 71 unused old-brand local media artifacts were removed after the local SQLite database showed no references to those files.
- No live-server media deletion is confirmed in this audit update.
- No protected media cleanup is approved until a final live-server reference scan confirms each candidate is unused.

## Live SEO Recheck

Checked on 2026-05-06:

| URL | HTTP | PSFM text detected | Old-brand exposure |
|---|---:|---:|---:|
| `https://www.premium-sa.com/` | 200 | Yes | No |
| `https://www.premium-sa.com/service/manpower-supply-services` | 200 | Yes | No |
| `https://www.premium-sa.com/service/maintenance-operation-services` | 200 | Yes | No |
| `https://www.premium-sa.com/service-area/office-facility-management-services-saudi-arabia` | 200 | Yes | No |
| `https://www.premium-sa.com/service-area/warehouse-facility-management-services-saudi-arabia` | 200 | Yes | No |
| `https://www.premium-sa.com/service-area/shopping-mall-facility-management-saudi-arabia` | 200 | Yes | No |
| `https://www.premium-sa.com/service-area/residential-compound-facility-management-saudi-arabia` | 200 | Yes | No |
| `https://www.premium-sa.com/service-area/factory-facility-management-services-saudi-arabia` | 200 | Yes | No |
| `https://www.premium-sa.com/sitemap.xml` | 200 | Yes | No |

Earlier “no PSFM text detected” findings appear to have been a stale check or false negative. Current live source contains `PSFM` / `Premium Support Facility Management` text.

## Sitemap Status

- Live sitemap contains the five sector URLs.
- All five sector URLs return `200`, so sitemap action is: keep them.
- Live sitemap URL count: 259.
- Live sitemap contains no `localhost`, `127.0.0.1`, or `psfm-sa.com`.

## Media Safety Status

- Do not delete or overwrite files under:
  - `media/service`
  - `media/project`
  - `media/client`
  - `media/review`
  - `media/blog`
- Local check found no old-brand filenames remaining in those protected folders.
- Any future media cleanup must first run a live-server reference scan against database records, rendered pages, and filesystem references.

## Manual Deployment Package Manifest

Prepare/upload only the package created from these files:

| File | Purpose |
|---|---|
| `app/Models/Logo.php` | Keeps legacy logo filenames from rendering while avoiding the old brand string in source. |
| `scripts/rename_legacy_brand_media.php` | Keeps the media rename helper available without hardcoded old-brand exposure. |
| `package-lock.json` | Removes old package lock project name from source scan. |
| `docs/dreamhost-cleanup-audit-2026-05-04.md` | Corrected audit report and live verification record. |

Build artifacts were regenerated with `npm run build`, but the output filenames remained unchanged and no frontend source was changed for this specific audit-report package. Uploading build artifacts is not required for this package.

Do not upload:

- `database/datatable.sql` to production or import it into production. It was cleaned locally for source hygiene only.
- Any `media/*` files.
- `outputs`, `node_modules`, `.env`, `storage`, `vendor`, `bootstrap/cache`, or runtime cache files.

## Validation Completed

- Global source text scan: clean.
- Global filename scan: clean.
- Protected media filename scan: clean.
- PHP syntax checks passed for changed PHP files.
- `npm run build` passed.
- Live page checks passed for homepage, priority service pages, five sector pages, and sitemap.
- Live image check on homepage, priority service pages, and five sector pages found no broken images.

## Remaining Risks

- Live server may still contain unused old media outside the protected folders; do not delete until a live-server reference scan is performed.
- SSH deployment remains unavailable without valid credentials. Use the manual changed-file package for DreamHost upload.
- If production caches are stale after manual upload, clear Laravel application/config/route/view caches through DreamHost shell if available, or remove only generated Laravel cache files through file manager.
