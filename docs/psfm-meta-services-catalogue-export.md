# PSFM Meta Services Catalogue Export

## Purpose

- Build a local, refreshable Meta catalogue feed for PSFM services without relying on the expiring Coupler.io trial.
- Use the June 21 catalogue CSVs as the approval and feed source of truth.
- Keep existing PSFM URLs intact and position every service as quotation-based, not fixed-price ecommerce.

## Refresh Command

```bash
php artisan psfm:meta-services-export
```

If Artisan is blocked by unrelated application bootstrap issues, use the Laravel-independent local command:

```bash
php scripts/build_psfm_meta_services_catalogue_feed.php
```

## Default Inputs

- `docs/meta-psfm-services-catalogue-feed-ready-2026-06-21.csv`
- `docs/meta-psfm-services-catalogue-draft-2026-06-21.csv`

## Default Outputs

- `storage/app/meta/psfm-services-catalogue-feed.csv`
- `storage/app/meta/psfm-services-catalogue-feed.manifest.json`

## Operating Notes

- Update the June 21 source CSVs after approved service copy or media changes, then run the command again.
- The export includes only services marked `active` or `approved` in the approval CSV.
- The command validates required Meta columns, PSFM-owned links, SAR pricing format, quotation wording, duplicate IDs, and local media file presence.
- The output keeps the feed source `link` value as-is, so current catalogue URLs are not rewritten.

## Optional Paths

```bash
php artisan psfm:meta-services-export \
  --source=docs/meta-psfm-services-catalogue-feed-ready-2026-06-21.csv \
  --approval-source=docs/meta-psfm-services-catalogue-draft-2026-06-21.csv \
  --output=storage/app/meta/psfm-services-catalogue-feed.csv
```

Equivalent standalone command:

```bash
php scripts/build_psfm_meta_services_catalogue_feed.php \
  --source=docs/meta-psfm-services-catalogue-feed-ready-2026-06-21.csv \
  --approval-source=docs/meta-psfm-services-catalogue-draft-2026-06-21.csv \
  --output=storage/app/meta/psfm-services-catalogue-feed.csv
```
