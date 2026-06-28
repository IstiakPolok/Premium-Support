# PSFM KSA SEO Growth, Conversion, and Authority System

Prepared: 2026-05-09 15:46 Asia/Riyadh

## Executive Decision

- `premium-sa.com` remains the Saudi corporate SEO and CRM authority for facility management, manpower, cleaning, housekeeping, maintenance, HVAC, MEP, electrical, plumbing, civil works, vendor registration, careers, blogs, quotation requests, and Saudi city SEO.
- `psfm-sa.com` remains the on-demand/on-call service portal only for urgent AC/HVAC, plumbing, electrical, cleaning, handyman, emergency maintenance, and short-term service requests.
- No ranking guarantee is made. The system follows Google Search Essentials, people-first content guidance, structured data rules, and spam-policy-safe authority building.
- No thin duplicate pages should be published. The first wave creates the audit, tracker, content roadmap, and page specifications before scale publishing.

## 1. Technical SEO Audit Report

Live checks completed for core public pages, sitemaps, robots files, redirects, public email exposure, GA4, GTM, canonicals, social tags, and JSON-LD presence.

| Area | Result | Action |
| --- | --- | --- |
| premium-sa.com sitemap | 321 URLs, including service, location, blog, vendor/career and Arabic coverage | Keep as corporate authority sitemap |
| psfm-sa.com sitemap | 15 URLs, on-demand only | Keep city/blog corporate pages out |
| GA4 | `G-RK6LWFZMD1` found in live source checks | Keep direct GA4 only |
| GTM | No active GTM found in live source checks | Do not enable until approved |
| Public emails | premium shows domain email; psfm-sa.com now shows `info@psfm-sa.com` | Keep Gmail private |
| Redirect cleanup | https://www.premium-sa.com/services -> 301 https://www.premium-sa.com/service; https://www.premium-sa.com/services/ -> 301 https://www.premium-sa.com/service; https://www.premium-sa.com/service/ -> 301 https://www.premium-sa.com/service; https://www.psfm-sa.com/jeddah-services -> 301 https://www.psfm-sa.com/coverage; https://www.psfm-sa.com/blog -> 301 https://www.premium-sa.com/blog; https://www.psfm-sa.com/cart-user -> 410 | Keep current rules |
| Admin/CRM | Backend templates include noindex policy from existing setup | Keep admin protected and noindexed |

## 2. Service Page Improvement Report

Each core service page should include:

- Commercial H1 and intro for Saudi business buyers.
- What is included, what is not included, best-fit clients, and required quotation information.
- Monthly contract, one-time/project, and emergency support options where relevant.
- Related services, related city pages, FAQ section, quote CTA, WhatsApp CTA, and service enquiry form.
- Service schema, BreadcrumbList, and FAQPage schema only where visible FAQs exist.

Priority services are documented in the workbook: Facility Management, Manpower Supply, Cleaning, Housekeeping, HVAC/AC, MEP, Electrical, Plumbing, Building Maintenance, Civil Works, Painting, Gypsum/Fit-out, Industrial Support, Vendor Registration, and Project Support.

## 3. KSA City Page Strategy

Priority cities:

Jeddah, Riyadh, Dammam, Khobar, Makkah, Madinah, Jubail, Yanbu, Taif, Tabuk, Abha, Qassim, Hail, Jazan, Najran, Al Baha, and NEOM.

Each city page must include city-specific facility context, available services, industries served, common facility challenges, service scope, procurement checklist, quote CTAs, related services, related posts, FAQ, schema, and internal links.

## 4. Service-City Matrix Plan

The workbook includes controlled matrix concepts such as:

- Facility Management in Jeddah
- Cleaning Services in Jeddah
- Manpower Supply in Riyadh
- HVAC Maintenance in Dammam
- MEP Maintenance in Khobar
- Building Maintenance in Makkah
- Housekeeping Services in Madinah
- Civil Works in Jubail

Publishing rule: do not publish any matrix page until unique city/service context is written and approved.

## 5. 300-Blog Roadmap

The workbook contains 300 planned topics with title, target keyword, city/service target, intent, slug, meta title, meta description, internal links, CTA placement, FAQ questions, schema type, priority score, month, and status.

The clusters cover:

- Facility management in Saudi Arabia
- Cleaning and housekeeping
- HVAC and AC maintenance
- Electrical, plumbing, and MEP
- Manpower supply
- Building maintenance
- Civil works and renovation
- Industrial and warehouse support
- Hospitality, malls, offices, factories
- Procurement, RFQ, tender, SLA, and contracts
- City-specific FM guides
- Saudi compliance, safety, supervision, and quality control

## 6. Internal Linking Map

Core linking model:

- Homepage to service index and quote/contact.
- Service pages to city pages, quote form, FAQs, and related services.
- City pages to core services and nearby cities.
- Blog posts to relevant service, city, contact, and quote pages.
- psfm-sa.com to premium-sa.com only for corporate FM contracts, without competing corporate SEO sections.

## 7. Conversion System Report

Conversion paths to maintain:

- Sticky mobile WhatsApp/call/quote CTAs.
- Service-specific enquiry forms.
- City-specific quote CTA.
- Blog-to-service CTA.
- Company profile download CTA.
- Vendor registration and careers CTA.
- CRM source tracking, clean Page URL, CTA click labels, and Full Form Submission labels.

## 8. CRM Tracking Report

Tracking events to preserve:

- WhatsApp click
- Call click
- Email click
- Quote submit
- Contact submit
- Service enquiry submit
- Vendor registration submit
- Blog CTA click
- Company profile download
- psfm-sa.com on-demand booking

Lead storage must happen before queued notification delivery.

## 9. Email Routing Report

Approved public email structure:

| Domain | Public emails | Routing |
| --- | --- | --- |
| premium-sa.com | `info@premium-sa.com`, `sales@premium-sa.com` | General to info; quote/service/sales/vendor/corporate to sales |
| psfm-sa.com | `info@psfm-sa.com` | On-demand leads to info@psfm-sa.com |

Gmail addresses remain private for internal backup/visibility only and must not appear in public HTML, schema, JavaScript, sitemap, or robots files.

## 10. Backlink Strategy

Safe sources:

- Google Business Profile
- Saudi business directories and citations
- Chamber or verified business listings where eligible
- Supplier/vendor directories
- Facility management and construction directories
- LinkedIn company page
- Partner/client references where approved
- Industry guest articles with real operational value

Avoid paid spam links, link farms, private blog networks, fake guest posts, irrelevant backlinks, automated backlink tools, and keyword-stuffed anchors.

## 11. Google Business Profile Plan

- Keep Jeddah NAP consistent with the National Address and official Maps link.
- Publish weekly service updates and monthly project/capability posts.
- Use real project or team images only where approved.
- Request honest reviews after completed work; do not incentivize fake reviews.
- Keep service areas truthful and aligned with actual operational capacity.

## 12. Performance Improvement Report

Priority actions:

- Compress uploaded images to WebP/JPEG and keep explicit dimensions.
- Keep lazy loading for below-fold images.
- Keep Laravel config/route/view caches active in production.
- Keep CDN cache fresh after publishes.
- Avoid heavy animation and duplicate analytics scripts.
- Validate mobile tap targets and sticky CTAs on 320, 390, 430, 768, and desktop widths.

## 13. Remaining SEO Risks

- Google Search Console recrawl requires logged-in console action.
- Mass city/service publication can become thin if unique context is not written.
- Backlink vendors may offer risky spam placements; reject them.
- CMS/admin copy quality may drift; use the publish checklist.
- Mobile performance can regress if large images are uploaded.

## 14. 6-Month Execution Roadmap

| Month | Focus | Output |
| --- | --- | --- |
| Month 1 | Technical SEO, service specs, CRM tracking, conversion paths | Clean QA report and page templates |
| Month 2 | Priority city and top service pages | Improved city/service pages |
| Month 3 | Blog cluster 1-50 | Helpful procurement and service guides |
| Month 4 | Matrix expansion and blog 51-120 | Approved unique service-city pages |
| Month 5 | Blog 121-200 and sector landing pages | Sector authority cluster |
| Month 6 | Blog 201-300, authority, retargeting readiness | Reporting and lead quality optimization |

## 15. Publish-Readiness Checklist

- No ranking guarantee.
- No spammy backlinks.
- No thin duplicate city/service pages.
- Canonicals, redirects, sitemap, robots, and schema verified.
- No public Gmail exposure.
- Admin and CRM pages protected and noindexed.
- CTAs tracked and lead emails use clean Page URLs.
- CRM queue and failed jobs checked after lead QA.
- Google Search Console sitemap submission and URL inspection completed when console access is available.

## Artifact

The workbook contains the 300-blog roadmap, service improvement plan, city strategy, service-city matrix, internal linking map, conversion/CRM tracking, email routing, backlink tracker, GBP plan, performance plan, six-month roadmap, risks, and checklist.
