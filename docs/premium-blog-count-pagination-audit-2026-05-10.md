# Premium Blog Count and Pagination Audit - 2026-05-10

## Summary

- Live `premium-sa.com` currently has 151 blog records.
- All 151 records are active (`status = 1`).
- The public sitemap has 169 blog URLs because it includes localized/Arabic priority blog URLs in addition to canonical English blog URLs.
- No inactive, pending, draft, or hidden blog rows were found in the current live `blogs` table.
- No safe missing historical blog candidates were found in available production JSON backups.
- The visible pagination issue was a rendering problem for multi-digit page numbers, not a missing-content issue.

## Recovery Sources Checked

Available live-host backup JSON files were compared against the current live blog slugs:

- `/home/dh_8hnbj2/premium-sa.com/storage/codex-backups/psfm-seo-authority-20260507-083903/blogs-before-import.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/codex-backups/psfm-final-seo-jeddah-freeze-20260504152227/pre-existing-blogs.json`
- `/home/dh_8hnbj2/psfm-safe-archive/2026-05-03-ksa-authority-platform/db/authority-blog-records-before-image-refresh-20260503-164202.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/app/psfm-file-backups/20260503-112718/blogs-before-seo-meta.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/app/psfm-cleanup-backups/blogs-before-full-polish-20260502175552.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/app/backups/blogs-pre-psfm-final-20260502162811.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/app/backups/blogs-pre-psfm-premium-20260502160054.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/app/backups/blogs-before-ksa-seo-20260502-124814.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/app/backups/blogs-before-additional-location-seed-20260426-185712.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/app/codex-backups/next-growth-20260426-095916/blogs-before.json`
- `/home/dh_8hnbj2/premium-sa.com/.codex-backups/blog-ar-local-seo-20260426-193303/blogs-before.json`
- `/home/dh_8hnbj2/premium-sa.com/storage/codex-backups/blog-seo-20260426104751/blogs-before.json`

## Recovery List

| Missing slug | Source | Recommendation |
| --- | --- | --- |
| None found | Available production JSON backups and known blog seeders | Do not restore. Bulk restore would create duplicate/cannibalized records. |

## Notes

- Older sitemap backups showed 123 blog URLs before the Jeddah SEO expansion, and all of those URLs are present in the current sitemap.
- Current sitemap has 322 total URLs and 169 blog URLs.
- The expected `233+` count was not found in the current live DB or available blog backup files. It may refer to total site URLs, another database snapshot, or an admin count from a previous environment.
