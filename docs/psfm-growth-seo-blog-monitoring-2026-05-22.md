# PSFM Growth SEO Blog Monitoring - 2026-05-22 Batch

## Purpose

Monitor the 20 new bilingual blog URLs published for `premium-sa.com` before approving any additional blog batch.

This is a monitoring and decision-control document only. It does not authorize deleting, unpublishing, redirecting, renaming, overwriting, or restructuring any existing live blog posts.

## Locked Next-Batch Rule

- Keep all old blog posts live.
- Do not remove old blog URLs from the website, sitemap behavior, internal links, or public routing.
- Do not change existing blog slugs, routes, canonical logic, metadata logic, robots rules, sitemap code, database schema, CRM delivery, API routes, admin pages, SMTP, DNS, queue, or scheduler behavior.
- Future blog growth must be additive only: new blog rows, new approved images, and new supporting documentation.
- A new blog batch can start only after the Day 14 or Day 28 review confirms that the current 20-blog batch is technically healthy.

## Monitored URLs

Base URL: `https://www.premium-sa.com/blog/`

| # | Slug | Topic cluster |
|---|---|---|
| 1 | `retail-store-cleaning-services-saudi-arabia` | Retail cleaning |
| 2 | `mall-cleaning-showroom-hygiene-checklist-saudi-arabia` | Mall and showroom hygiene |
| 3 | `commercial-deep-cleaning-retail-facilities-saudi-arabia` | Retail deep cleaning |
| 4 | `office-cleaning-standards-saudi-businesses` | Office cleaning |
| 5 | `daily-cleaning-vs-periodic-deep-cleaning-commercial-sites` | Cleaning planning |
| 6 | `housekeeping-services-showrooms-hospitality-lounges` | Housekeeping |
| 7 | `facility-management-retail-malls-riyadh-jeddah-guide` | Retail facility management |
| 8 | `cleaning-supervision-checklist-commercial-facilities` | Cleaning supervision |
| 9 | `manpower-supply-retail-mall-operations-saudi-arabia` | Manpower supply |
| 10 | `janitorial-staff-planning-offices-stores-saudi-arabia` | Janitorial staffing |
| 11 | `washroom-public-area-cleaning-standards-saudi-facilities` | Public-area cleaning |
| 12 | `glass-facade-storefront-cleaning-planning-saudi-arabia` | Glass and storefront cleaning |
| 13 | `commercial-cleaning-jeddah-business-sites-guide` | Jeddah cleaning |
| 14 | `commercial-cleaning-riyadh-retail-offices-guide` | Riyadh cleaning |
| 15 | `facility-support-dammam-khobar-business-sites` | Dammam and Khobar support |
| 16 | `cleaning-manpower-support-makkah-facilities` | Makkah cleaning and manpower |
| 17 | `facility-service-planning-madinah-commercial-properties` | Madinah facility services |
| 18 | `maintenance-mep-coordination-active-retail-sites-saudi-arabia` | Maintenance and MEP |
| 19 | `civil-repair-fit-out-support-commercial-premises-saudi-arabia` | Civil repair and fit-out |
| 20 | `cleaning-facility-services-quotation-request-guide-saudi-arabia` | Quotation requests |

## Monitoring Fields

Use `docs/psfm-growth-seo-blog-monitoring-tracker-2026-05-22.csv` as the working tracker.

Required fields:

- Live URL status
- Sitemap presence
- Google Search Console URL inspection status
- Indexed status
- First indexed date
- GSC impressions
- GSC clicks
- CTR
- Average position
- Top queries
- GA4 page views
- GA4 engaged sessions
- CTA clicks by type
- High-intent conversion events
- Form submit attempts
- Notes and required action

## Initial Live Baseline

Checked on 2026-05-22:

- 20 of 20 new blog URLs returned `200`.
- Gmail exposure was not found in the rendered HTML for the 20 new blog URLs.
- The fetched live sitemap did not yet include the 20 new blog slugs.
- No sitemap code or generation command was changed as part of this monitoring implementation.

Required follow-up:

- Recheck sitemap presence after the existing scheduled sitemap process runs.
- If Search Console access is available, inspect or submit the 20 new blog URLs without changing public routes or sitemap logic.

## CTA Tracking Checks

Use existing frontend tracking only. Do not change form contracts or lead delivery.

Approved event names:

- `psfm_cta_interaction`
- `psfm_growth_conversion`
- `psfm_form_submit`

For sampled blog pages, confirm the following CTA types appear in GA4 or `window.dataLayer` with the current page URL:

- Quote request
- WhatsApp
- Call
- Email
- Service link
- City link
- Assistant widget quote action
- Assistant widget WhatsApp action

## Review Cadence

| Review point | Target date | Required actions |
|---|---:|---|
| Day 1 baseline | 2026-05-23 | Confirm all 20 URLs return `200`, no Gmail exposure, crawlability sanity, sitemap presence if already generated, and sampled CTA events. |
| Day 7 review | 2026-05-29 | Check GSC inspection status, early indexing status, first impressions, and any URLs with zero visibility. |
| Day 14 review | 2026-06-05 | Compare impressions, CTR, average position, page engagement, CTA clicks, and weak-page action needs. |
| Day 28 decision | 2026-06-19 | Decide whether to approve the next additive blog batch or continue improving internal links/content support. |

## Pass Criteria Before Adding More Blogs

- 20 of 20 new blog URLs return `200`.
- No old blog URLs are broken or removed.
- No Gmail or personal email is visible in rendered public HTML.
- No robots, canonical, noindex, sitemap, or route issue blocks indexing.
- CTA tracking is verified on representative blog pages.
- GSC shows indexing progress or submitted/queued inspection status.
- GA4 shows clean page and CTA attribution for the new blog URLs.
- Mobile 390px and desktop 1440px checks show no horizontal overflow on sampled pages.

## If A URL Underperforms

Do not delete or replace the blog. Use low-risk support actions only:

- Improve internal links from relevant service, city, and blog pages.
- Add clearer CTA context inside the existing blog body if separately approved.
- Improve image alt/context wording only if current wording is weak.
- Request indexing in GSC if account access is available.
- Review query intent and adjust future content topics without changing the current URL.

## No-Go Conditions For Next Batch

Do not add another blog batch if any of the following remains unresolved:

- Any of the 20 new blog URLs returns a non-`200` status.
- Old live blog URLs are missing, redirected unexpectedly, or unpublished.
- Public Gmail exposure is found.
- Canonical, robots, sitemap, or route behavior creates a crawl blocker.
- CTA tracking cannot attribute blog engagement by page URL.
- GSC access is unavailable and there is no alternate documented indexing evidence.
