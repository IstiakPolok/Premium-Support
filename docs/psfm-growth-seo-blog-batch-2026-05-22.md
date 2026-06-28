# PSFM Growth SEO Blog Batch - 2026-05-22

## Purpose

Add 20 bilingual public blog posts for `premium-sa.com` using the existing Laravel blog model, route pattern, metadata fields, and optimized blog image component.

## Publish File

- `database/seeders/PsfmGrowthSeoRetailFacilityBlogSeeder.php`

Run only this seeder for this batch:

```bash
php artisan db:seed --class=Database\\Seeders\\PsfmGrowthSeoRetailFacilityBlogSeeder
php artisan view:clear
php artisan cache:clear
```

Do not run migrations, sitemap generation, queue commands, scheduler commands, composer, npm, or route/config rewrites for this release.

## Blog Slugs And Images

| # | Blog slug | Image |
|---|---|---|
| 1 | `retail-store-cleaning-services-saudi-arabia` | `psfm-retail-showroom-cleaning-saudi-arabia.jpg` |
| 2 | `mall-cleaning-showroom-hygiene-checklist-saudi-arabia` | `psfm-mall-showroom-hygiene-checklist.jpg` |
| 3 | `commercial-deep-cleaning-retail-facilities-saudi-arabia` | `psfm-commercial-retail-deep-cleaning.jpg` |
| 4 | `office-cleaning-standards-saudi-businesses` | `psfm-office-cleaning-standards-saudi-businesses.jpg` |
| 5 | `daily-cleaning-vs-periodic-deep-cleaning-commercial-sites` | `psfm-daily-cleaning-vs-deep-cleaning.jpg` |
| 6 | `housekeeping-services-showrooms-hospitality-lounges` | `psfm-showroom-hospitality-lounge-housekeeping.jpg` |
| 7 | `facility-management-retail-malls-riyadh-jeddah-guide` | `psfm-retail-mall-facility-management-riyadh-jeddah.jpg` |
| 8 | `cleaning-supervision-checklist-commercial-facilities` | `psfm-cleaning-supervision-commercial-facilities.jpg` |
| 9 | `manpower-supply-retail-mall-operations-saudi-arabia` | `psfm-retail-mall-manpower-supply-saudi-arabia.jpg` |
| 10 | `janitorial-staff-planning-offices-stores-saudi-arabia` | `psfm-janitorial-staff-planning-offices-stores.jpg` |
| 11 | `washroom-public-area-cleaning-standards-saudi-facilities` | `psfm-washroom-public-area-cleaning-standards.jpg` |
| 12 | `glass-facade-storefront-cleaning-planning-saudi-arabia` | `psfm-glass-storefront-cleaning-saudi-arabia.jpg` |
| 13 | `commercial-cleaning-jeddah-business-sites-guide` | `psfm-commercial-cleaning-jeddah-business-sites.jpg` |
| 14 | `commercial-cleaning-riyadh-retail-offices-guide` | `psfm-commercial-cleaning-riyadh-retail-offices.jpg` |
| 15 | `facility-support-dammam-khobar-business-sites` | `psfm-facility-support-dammam-khobar-business-sites.jpg` |
| 16 | `cleaning-manpower-support-makkah-facilities` | `psfm-cleaning-manpower-support-makkah-facilities.jpg` |
| 17 | `facility-service-planning-madinah-commercial-properties` | `psfm-facility-service-planning-madinah-properties.jpg` |
| 18 | `maintenance-mep-coordination-active-retail-sites-saudi-arabia` | `psfm-maintenance-mep-active-retail-sites.jpg` |
| 19 | `civil-repair-fit-out-support-commercial-premises-saudi-arabia` | `psfm-civil-repair-fit-out-commercial-premises.jpg` |
| 20 | `cleaning-facility-services-quotation-request-guide-saudi-arabia` | `psfm-cleaning-facility-services-quotation-guide.jpg` |

Every image also has a matching `.webp` file in `media/blog`.

## Claim Policy

- Use supplied PSFM field images as generic service visuals only.
- Do not name visible third-party brands.
- Do not imply client, mall, store, or partnership claims.
- Do not expose Gmail or personal email addresses.

## Live Publish Checklist

- Confirm live root is `/home/dh_8hnbj2/premium-sa.com`.
- Back up the live database or at least the `blogs` table before running the seeder.
- Upload only the new seeder and the listed `media/blog` image pairs.
- Run the seeder and clear only runtime/view cache.
- Verify `/blog`, all 20 new blog URLs, `/contact`, `/clients`, `/`, and the six priority city pages return `200`.
