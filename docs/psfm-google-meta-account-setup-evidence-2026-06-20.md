# PSFM Google and Meta Account Setup Evidence

Prepared: 2026-06-20 Asia/Riyadh
Updated: 2026-06-21 Asia/Riyadh

## Executive Status

- Chrome account automation through the bundled Browser/Chrome runtime is blocked by the local runtime error: `codex/sandbox-state-meta: missing field sandboxPolicy`.
- Account-side read-only audit was completed through PowerShell-controlled Chrome DevTools access.
- No Google or Meta account-side edits were made: no publish, billing, verification, permission, deletion, profile, pixel, dataset, or catalogue changes.
- Public website tracking and SEO endpoint checks were completed for the three PSFM domains.
- Premium live source currently loads GTM and Meta Pixel, while PSFM-SA and PSFMBD remain direct-GA4-only on the homepage.
- Key issue: Premium GA4 stream `G-RK6LWFZMD1` exists, but GA4 reports no data received in the past 48 hours for the Premium streams checked.

## Public Tracking Verification

| Domain | Live GA4 in Source | Live GTM in Source | Live Google Ads Tag | Live Meta Pixel | Result |
| --- | --- | --- | --- | --- | --- |
| `https://www.premium-sa.com/` | None visible directly | `GTM-MS6TGLWB` | None visible | `1630089517701183` | GTM and Meta Pixel active; direct GA4 not visible because GTM is enabled |
| `https://www.psfm-sa.com/` | `G-8QKVHKH1J5` | None | None visible | None | Direct GA4 only; no GTM or Meta Pixel detected |
| `https://www.psfmbd.com/` | `G-28K92FM3RZ` | None | None visible | None | Direct GA4 only; no GTM or Meta Pixel detected |

## Local Premium Tracking Configuration

| Setting | Value |
| --- | --- |
| `PSFM_TRACKING_ENABLED` | `true` |
| `PSFM_GA4_MEASUREMENT_ID` | `G-RK6LWFZMD1` |
| `PSFM_GTM_ENABLED` | `true` |
| `GTM_ID` | `GTM-MS6TGLWB` |
| `PSFM_META_PIXEL_ENABLED` | `true` |
| `PSFM_META_PIXEL_ID` | `1630089517701183` |

## Public Robots and Sitemap Verification

| URL | Status | Finding |
| --- | --- | --- |
| `https://www.premium-sa.com/robots.txt` | 200 | Sitemap reference present |
| `https://www.premium-sa.com/sitemap.xml` | 200 | Valid sitemap XML present |
| `https://www.psfm-sa.com/robots.txt` | 200 | Sitemap reference present |
| `https://www.psfm-sa.com/sitemap.xml` | 200 | Valid sitemap XML present |
| `https://www.psfmbd.com/robots.txt` | 200 | Sitemap reference present |
| `https://www.psfmbd.com/sitemap.xml` | 200 | Valid sitemap XML present |

## Account-Side Audit Findings

### Google Analytics - Premium

| Item | Finding |
| --- | --- |
| Account user visible | `Alauddin Miazy (info@psfm-sa.com)` |
| Account/property context | `Premium Support Facility Management Ltd. شركة بريميوم سبورت فسيليتي منيجمنت المحدودة` / `www.premium-sa.com` |
| Last 7 days active users | `217` |
| Last 7 days event count | `2.3K` |
| Last 30 minutes active users | `0` |
| Last 7 days new users | `211` |
| Last 7 days returning users | `27` |
| Qualified leads | `0` |
| Converted leads | `0` |

Observed top events:

| Event | Count |
| --- | --- |
| `page_view` | `862` |
| `user_engagement` | `526` |
| `session_start` | `271` |
| `first_visit` | `211` |
| `scroll` | `332` |
| `click` | `22` |
| `form_submit` | `31` |

Traffic channels observed:

| Channel | Sessions |
| --- | --- |
| Direct | `187` |
| Organic Search | `52` |
| Referral | `15` |
| Email | `7` |
| AI Assistant | `8` |
| Organic Social | `1` |

### Google Analytics - Premium Data Streams

| Stream Name | Stream URL | Stream ID | Measurement ID | Status |
| --- | --- | --- | --- | --- |
| `PSFM - Website.` | `https://www.premium-sa.com` | `12257513171` | `G-M8VPPWWJKX` | No data received in past 48 hours; connected site tags: 1 |
| `Premium SA Website - Clean GA4` | `https://www.premium-sa.com` | `14838127673` | `G-RK6LWFZMD1` | No data received in past 48 hours; connected site tags: 0 |

Interpretation: expected Premium stream `G-RK6LWFZMD1` is present but inactive. Old or alternate stream `G-M8VPPWWJKX` is also present and should not be mixed into clean Premium measurement without a deliberate decision.

### Google Tag Manager

| Item | Finding |
| --- | --- |
| Container | `GTM-MS6TGLWB` |
| Workspace observed | `Default Workspace` |
| Live/latest version | Version 5, published/modified 5 days ago by `info@psfm-sa.com` |
| Container quality | Needs Attention |
| Main issue | Some pages are not tagged |
| Tag coverage | 382 included pages; 122 tagged; 3 not tagged; 257 no recent data |

Visible untagged examples:

| URL | Status |
| --- | --- |
| `www.premium-sa.com/admin/dashboard/contacts` | Not tagged |
| `www.premium-sa.com/project/9` | Not tagged |
| `www.premium-sa.com/service/visa-travel-processing` | Not tagged |

Observed Default Workspace changes:

| Asset | Type | Workspace State | Last Modified |
| --- | --- | --- | --- |
| `consentmanager.net CMP & Cookie Banner` | Custom Template | Deleted | 2 months ago by `info@psfm-sa.com` |
| `Meta Pixel` | Custom Template | Modified | 2 months ago by `info@psfm-sa.com` |

Control decision: do not publish the Default Workspace. Use or create clean workspace `PSFM Premium Measurement Cleanup - 2026-06-20`, preview one clean Premium pageview, and keep old flagged tags paused unless explicitly approved.

### Search Console

| Domain Property | Search Clicks | Indexed | Not Indexed | Sitemap Status | Manual Actions | Security Issues |
| --- | ---: | ---: | ---: | --- | --- | --- |
| `sc-domain:premium-sa.com` | `1,048` | `341` | `443` | `https://www.premium-sa.com/sitemap.xml` success; last read Jun 17, 2026; 525 discovered pages | No issues detected | No issues detected |
| `sc-domain:psfm-sa.com` | `234` | `30` | `579` | `https://www.psfm-sa.com/sitemap.xml` success; last read Jun 19, 2026; 208 discovered pages. `https://psfm-sa.com/sitemap.xml` also submitted and successful | No issues detected | No issues detected |
| `sc-domain:psfmbd.com` | `32` | `261` | `3` | `https://www.psfmbd.com/sitemap.xml` success; last read May 20, 2026; 446 discovered pages | No issues detected | No issues detected |

Premium indexing reasons visible:

| Reason | Pages | Validation |
| --- | ---: | --- |
| Alternate page with proper canonical tag | `260` | Failed |
| Page with redirect | `29` | Failed |
| Crawled - currently not indexed | `37` | Failed |
| Not found (404) | `12` | Not Started |
| Excluded by `noindex` tag | `7` | Not Started |
| Redirect error | `1` | Not Started |
| Server error (5xx) | `1` | Not Started |
| Blocked by robots.txt | `1` | Not Started |
| Duplicate, Google chose different canonical than user | `5` | Not Started |
| Discovered - currently not indexed | `90` | Passed |

Core Web Vitals:

| Domain | Mobile | Desktop |
| --- | --- | --- |
| `premium-sa.com` | 57 poor URLs | 46 needs improvement URLs; 11 good URLs |
| `psfm-sa.com` | No data | No data |
| `psfmbd.com` | No data | No data |

### Google Business Profile

| Business | Address | Status | Notes |
| --- | --- | --- | --- |
| `Premium Support Facility Management Ltd. شركة بريميوم سبورت فسيليتي منيجمنت المحدودة` | `H5GH+3P3 Al Faisaliyyah, Jeddah, Jeddah 22321` | Verified | Store code `09663220518015855517`; action shown: See your profile |
| `PSFM On Demand & On Call Services` | `Al Faysaliya, Jeddah 22321` | Temporarily closed | Store code `12289677893185832647`; duplicate indicator visible; action shown: Manage profile |

Priority issue: keep the verified corporate GBP clean and review the temporarily closed duplicate only after explicit approval, because duplicate/closure changes are public profile actions.

### Google Ads

- Analytics UI showed a `Google Ads Account` context in the account/property picker.
- Product-link and conversion-readiness detail was not confirmed in this pass because the direct Admin product-links route returned to Analytics Home.
- Do not edit billing, launch campaigns, import conversions, or change conversion goals without separate written confirmation.

### Meta Business Suite

| Item | Finding |
| --- | --- |
| Business portfolio | `Premium Support Facility Management Ltd.` |
| Page context | `Premium Support Facility Management Ltd.` / `@psfm2530` |
| Visible followers | Facebook `9.2K`; Instagram `13.3K` |
| Visible engagement queue | 7 comment follow-ups visible in To-dos |

Datasets and pixels:

| Dataset | ID | Sources | Access | Status |
| --- | --- | --- | --- | --- |
| `Alauddin` | `1423778035625281` | Meta Pixel + Conversions API | 1 full access, 1 partial access, 0 partners | Receiving events |
| `PSFM` | `1506304930387683` | Meta Pixel + Conversions API | 1 full access, 1 partial access, 0 partners | Receiving events |
| `Premium Support Facility Management Ltd.` | Not opened in detail | Conversions API + Meta Pixel | 4 full access, 0 partial access, 0 partners | Listed; detail not opened |

PSFM dataset detail:

| Item | Finding |
| --- | --- |
| Dataset | `PSFM` |
| ID | `1506304930387683` |
| Owner | `Premium Support Facility Management Ltd.` |
| Event status | Dataset is receiving events from Meta Pixel and Conversions API |
| Full access | `IG PSFM` |
| Partial access | `Conversions API System User` with `Use events dataset` access |

Catalogues:

| Catalogue | ID / Detail | Access | Status |
| --- | --- | --- | --- |
| `PSFM Services` | `4402208740100773` | 2 people full access; 0 partial; 0 partners | Owned by PSFM business portfolio; needs product/service upload or at least five products for catalogue ads readiness |
| `Catalogue_Services` | Not opened in detail | 2 people full access; 0 partial; 0 partners | Listed |
| `WhatsApp Product Catalog` | `1251769048644244` when selected | 3 people full access; 0 partial; 0 partners | Listed |

Control decision: do not add catalogue services, connect event sources, or change dataset/pixel settings until the user confirms which catalogue should be the final PSFM Services catalogue.

## Account-Side Work Still Required

- Confirm whether the active Premium website Meta Pixel `1630089517701183` should remain live, or whether the active PSFM dataset ID `1506304930387683` should become the primary corporate dataset.
- Confirm whether `PSFM Services` catalogue `4402208740100773` is the final service catalogue to populate.
- Confirm whether to create the clean GTM workspace `PSFM Premium Measurement Cleanup - 2026-06-20` and rebuild clean native GA4 measurement for `G-RK6LWFZMD1`.
- Confirm whether to prepare a Search Console indexing cleanup sprint for Premium and PSFM-SA.

## Implementation Attempt - 2026-06-21

### GTM Premium Cleanup Draft

Workspace created and edited:

| Item | Status |
| --- | --- |
| Container | `GTM-MS6TGLWB` |
| Workspace | `PSFM Premium Measurement Cleanup - 2026-06-20` |
| Workspace ID visible in URL | `7` |
| New tag added | `Google Tag - Premium GA4 - G-RK6LWFZMD1` |
| New tag type | Google Tag |
| New tag ID | `G-RK6LWFZMD1` |
| New tag trigger | `Initialization - All Pages` |
| Publish status | Not published |

Old flagged tags paused in this cleanup workspace:

| Tag | Action |
| --- | --- |
| `GA4 Configuration Tag` | Paused in workspace |
| `GA4 Page View Tag` | Paused in workspace |
| `Google Tag AW-17828843583` | Paused in workspace |

Preview result:

| Check | Result |
| --- | --- |
| Tag Assistant preview URL | Opened for `GTM-MS6TGLWB` with preview environment `env-38` |
| Test URL | `https://www.premium-sa.com/` |
| Tag Assistant status | Not connected |
| Tag Assistant message | 0 Google tags found; no tags evaluated in this container; timeout attempting to connect |
| Publish decision | Blocked; do not submit/publish until Tag Assistant connects cleanly |

Additional live tracking finding from the test page:

| Script found on `https://www.premium-sa.com/?gtm_debug=x` | Note |
| --- | --- |
| `https://www.googletagmanager.com/gtag/js?id=AW-17828843583...` | Direct Google Ads tag still appears on the page |
| `https://www.googletagmanager.com/gtag/js?id=G-5E8GJD12BT...` | Direct legacy/unknown GA4 tag appears on the page |
| `https://www.googletagmanager.com/gtm.js?id=GTM-MS6TGLWB` | GTM container appears on the page |

Operational conclusion: the GTM workspace draft is ready for validation, but the website still has direct Google scripts outside the clean GTM plan. Website-side tracking cleanup is required before publishing the GTM draft, otherwise duplicate or wrong-stream measurement risk remains.

### Meta Catalogue Attempt

| Item | Status |
| --- | --- |
| Catalogue selected | `PSFM Services` / `4402208740100773` |
| Business portfolio | `Premium Support Facility Management Ltd.` |
| Attempted actions | `Open in Commerce Manager`; `Add products` |
| Result | Both actions remained on Business Settings and did not expose the item editor |
| Dataset/pixel changes | None |
| Catalogue item changes | None confirmed |

Operational conclusion: catalogue item population is blocked by Commerce Manager navigation/access in this browser session. Use the service descriptions below as the approved source copy once the item editor or data-source upload surface is accessible.

### Search Console Cleanup Baseline

Premium page indexing:

| Reason | Pages | Validation |
| --- | ---: | --- |
| Alternate page with proper canonical tag | `260` | Failed |
| Page with redirect | `29` | Failed |
| Crawled - currently not indexed | `37` | Failed |
| Not found (404) | `12` | Not Started |
| Excluded by `noindex` tag | `7` | Not Started |
| Redirect error | `1` | Not Started |
| Server error (5xx) | `1` | Not Started |
| Blocked by robots.txt | `1` | Not Started |
| Duplicate, Google chose different canonical than user | `5` | Not Started |
| Discovered - currently not indexed | `90` | Passed |

PSFM-SA page indexing:

| Reason | Pages | Validation |
| --- | ---: | --- |
| Page with redirect | `33` | Failed |
| Not found (404) | `308` | Not Started |
| Duplicate without user-selected canonical | `25` | Not Started |
| Alternate page with proper canonical tag | `8` | Not Started |
| Redirect error | `1` | Not Started |
| Blocked by robots.txt | `1` | Not Started |
| Blocked due to unauthorized request (401) | `1` | Not Started |
| Crawled - currently not indexed | `188` | Not Started |
| Discovered - currently not indexed | `14` | Started |
| Server error (5xx) | `0` | N/A |

Priority next cleanup order:

1. Premium: resolve the 1 `5xx`, 1 redirect error, 1 robots block, and any important 404s.
2. PSFM-SA: investigate the 308 404s first; this is the largest technical indexing loss.
3. Review canonical and duplicate groups only after hard errors are resolved.
4. Request validation/indexing only after URL-level fixes are confirmed live.

## Ready-to-Copy Meta Service Entries

| Service | Short Description |
| --- | --- |
| Integrated Facility Management | Professional facility management support for Saudi commercial, industrial, hospitality, residential, and project-based facilities, including operations coordination, site supervision, quality control, and maintenance follow-up. |
| Manpower Supply | Reliable skilled, semi-skilled, and general manpower supply for cleaning, housekeeping, maintenance, logistics, project support, and facility operations across Saudi Arabia. |
| Cleaning Services | Supervised commercial, office, industrial, post-construction, and deep cleaning services designed to help maintain clean, safe, and presentable facilities. |
| Housekeeping Services | Housekeeping support for hotels, offices, residential compounds, staff accommodation, and guest-facing spaces with routine supervision and presentation-focused standards. |
| HVAC Maintenance | AC and HVAC maintenance coordination for commercial, hospitality, retail, industrial, and residential facilities, including preventive and corrective support. |
| Electrical Maintenance | Electrical maintenance and technical support for active facilities, including routine inspection, corrective maintenance, and coordinated response for operational continuity. |
| Plumbing Maintenance | Plumbing maintenance support for buildings, offices, accommodation, hospitality facilities, and project sites, including inspection, repair coordination, and responsive service. |
| MEP and Building Maintenance | Mechanical, electrical, plumbing, and building maintenance support for Saudi facilities requiring coordinated technical service, preventive maintenance, and site follow-up. |
| Civil Works | Civil maintenance, repair, finishing, masonry, flooring, and minor construction support for commercial, industrial, residential, and project-based requirements. |
| Renovation and Fit-out Support | Renovation, fit-out, painting, gypsum, partition, flooring, and building improvement support tailored to client scope, timeline, and site requirements. |

## Approval Gates

- Stop before GTM publish, Meta catalogue publish, Pixel/Dataset changes, Google Business Profile public edits, Search Console ownership changes, Ads billing or campaign launch, permissions changes, deletion, CAPTCHA, OTP, or verification method changes.
- Record account name, property/container ID, date/time, status, and proof note after each completed account-side step.

## Completion Update - 2026-06-21

### Premium GTM / GA4 Published

| Item | Result |
| --- | --- |
| Account | `PSFM - Account` / `info@psfm-sa.com` |
| Container | `premium-sa.com - Web` / `GTM-MS6TGLWB` |
| Workspace used | `PSFM Premium Measurement Cleanup - 2026-06-20` |
| Published version | Version `6` |
| Version name | `PSFM Premium GA4 clean measurement repair - 2026-06-20` |
| Published time shown in GTM | `06/21/2026, 1:05 AM` |
| New active tag | `Google Tag - Premium GA4 - G-RK6LWFZMD1` |
| Old flagged tags | `GA4 Configuration Tag`, `GA4 Page View Tag`, and `Google Tag AW-17828843583` remained paused in preview and did not fire during clean preview |

Clean preview proof:

| Check | Result |
| --- | --- |
| Tag Assistant container | `GTM-MS6TGLWB` |
| Container version in preview | Preview |
| Fired tag | `Google Tag - Premium GA4 - G-RK6LWFZMD1` fired 1 time |
| Not fired | `GA4 Configuration Tag` paused |
| Not fired | `GA4 Page View Tag` paused |
| Not fired | `Google Tag AW-17828843583` paused |

Post-publish live proof:

| Check | Result |
| --- | --- |
| Raw live HTML | `GTM-MS6TGLWB` present; no direct `gtag/js`; no `G-5E8GJD12BT`; no `AW-17828843583`; no `G-M8VPPWWJKX` |
| Isolated fresh Chrome context URL | `https://www.premium-sa.com/?isolated_gtm_check=20260621_0116` |
| Runtime scripts | `gtag/js?id=G-RK6LWFZMD1` only for Google measurement |
| GA collect request | `tid=G-RK6LWFZMD1` |
| Wrong/legacy streams | No `G-5E8GJD12BT`, `G-M8VPPWWJKX`, `G-MVRHK1LLSJ`, `G-XYRMPD0KH3`, `AW-17617560810`, `AW-17828843583`, or `AW-18039167140` fired in the isolated post-publish proof |

### Meta PSFM Services Catalogue

| Item | Result |
| --- | --- |
| Business portfolio | `Premium Support Facility Management Ltd.` |
| Catalogue | `PSFM Services` / `4402208740100773` |
| Commerce Manager URL reached | `https://business.facebook.com/commerce/catalogs/4402208740100773/products/editor/?business_id=246502231870468` |
| Dataset/pixel changes | None |
| Catalogue upload status | Stopped before upload because Meta manual product editor requires a public `Price` field |
| Draft content file | `docs/meta-psfm-services-catalogue-draft-2026-06-21.csv` |

Operational conclusion: the catalogue item editor is accessible, but the current product editor is not suitable for PSFM quotation-based services without fixed public pricing. No misleading price was entered and no catalogue item was published. The 10 approved service entries are prepared in the draft CSV for import or manual entry once a service-compatible catalogue setup is confirmed.

### Search Console Indexing Cleanup

Read-only checks captured:

| Domain | Sitemap status | Manual actions | Security issues | Core Web Vitals |
| --- | --- | --- | --- | --- |
| `premium-sa.com` | `https://www.premium-sa.com/sitemap.xml` Success; last read Jun 17, 2026; 525 discovered pages | No issues detected | No issues detected | Mobile: 57 poor URLs; Desktop: 46 need improvement, 11 good |
| `psfm-sa.com` | `https://www.psfm-sa.com/sitemap.xml` Success and `https://psfm-sa.com/sitemap.xml` Success; last read Jun 19/Jun 16, 2026; 208 discovered pages each | No issues detected | No issues detected | Not enough usage data for mobile or desktop |

Priority URL samples:

| Domain | Issue | URL | Live check / decision |
| --- | --- | --- | --- |
| `premium-sa.com` | Server error `5xx` | `https://www.premium-sa.com/contact?location=Makkah&service=Facility Management Company in Makkah&lang=en` | Current live status `200`; likely stale GSC record |
| `premium-sa.com` | Redirect error | `https://www.premium-sa.com/blog/` | Current live status `301` to `/blog`; likely trailing-slash canonicalization |
| `premium-sa.com` | Blocked by robots.txt | `https://www.premium-sa.com/login` | Current live status `200`; login page should remain non-priority for indexing |
| `premium-sa.com` | Important service `404` | `/technical-maintenance-services-saudi-arabia` | Local redirect added to `/service/maintenance-operation-services` |
| `premium-sa.com` | Important service `404` | `/service/housekeeping-hospitality` | Local redirect added to `/service` |
| `premium-sa.com` | Important service `404` | `/service/landscape-outdoor-services-in-saudi-arabia` | Local redirect added to `/service` |
| `premium-sa.com` | Important service `404` | `/service/loading-unloading-labour-in-saudi-arabia` | Local redirect added to `/service` |
| `premium-sa.com` | Important service `404` | `/service/best-facility-management-services-in-saudi-arabia-psfm` | Local redirect added to `/service` |
| `premium-sa.com` | Important service `404` | `/service/all-services-category` | Local redirect added to `/service` |
| `psfm-sa.com` | Redirect error | `https://www.psfm-sa.com/about` | Current live status `404`; requires PSFM-SA package mapping decision |
| `psfm-sa.com` | Robots block | `https://admin.psfm-sa.com/` | Host does not resolve; do not index admin host |
| `psfm-sa.com` | Unauthorized `401` | `http://www.admin.psfm-sa.com/` | Host does not resolve; do not index admin host |
| `psfm-sa.com` | 404 examples | old product/shop/service paths | Mostly stale ecommerce/admin/service URLs; no live PSFM-SA route change made yet |

Local validation after Premium redirect patch:

| Check | Result |
| --- | --- |
| `php -l routes/web.php` | No syntax errors |
| `php artisan route:list --path=technical-maintenance-services-saudi-arabia` | Redirect route registered |
| `php artisan route:list --path=service/housekeeping-hospitality` | Redirect route registered |
| `php artisan route:list --path=service/loading-unloading-labour-in-saudi-arabia` | Redirect route registered |

Deployment and live verification:

| Check | Result |
| --- | --- |
| Production backup gate | Passed after running `php -d memory_limit=1024M artisan psfm:backup-local`; database and media backups created |
| Remote file backup | `/home/dh_8hnbj2/psfm-deploy-backups/search-console-redirect-cleanup-20260621-011833/routes/web.php` |
| Uploaded file | `routes/web.php` only |
| Cache clear | `route:clear`, `config:clear`, `view:clear`, and `cache:clear` completed |
| Live `/technical-maintenance-services-saudi-arabia` | `301` to `/service/maintenance-operation-services`; final page `200` |
| Live `/technical-maintenance-services-saudi-arabia/` | Final page `200`, title `AC & HVAC Maintenance Services in Saudi Arabia | PSFM` |
| Live `/service/housekeeping-hospitality` | `301` to `/service`; final page `200` |
| Live `/service/landscape-outdoor-services-in-saudi-arabia` | `301` to `/service` |
| Live `/service/loading-unloading-labour-in-saudi-arabia` | `301` to `/service` |
| Live `/service/best-facility-management-services-in-saudi-arabia-psfm` | `301` to `/service` |
| Live `/service/all-services-category` | `301` to `/service`; final page `200` |

Search Console note: Premium validation can now be requested for the fixed service-URL 404 group after a final URL Inspection spot check. PSFM-SA validation was not requested because its URL samples still require separate package-level route mapping.

### 2026-06-21 Search Console Continuation

Premium validation actions completed in Search Console:

| Property | Issue | Action | Search Console status |
| --- | --- | --- | --- |
| `https://www.premium-sa.com/` | Server error `5xx` | Validate fix requested | Validation started; started `6/21/26` |
| `https://www.premium-sa.com/` | Redirect error | Validate fix requested | Validation started; started `6/21/26` |

Premium 404 validation was not requested yet because the issue group still includes non-service legacy URLs such as old ecommerce/account paths. The fixed Premium service redirects are live, but the whole 404 bucket should not be validated until the remaining URLs are either mapped, left intentionally as non-indexable, or otherwise confirmed.

PSFM-SA local redirect cleanup prepared:

| URL pattern / sample | Local result | Target / decision |
| --- | --- | --- |
| `/about` | `301` | `/` |
| `/en/services/cleaning-services/` | `301` | `/cleaning-services` |
| `/services/deep-cleaning` | `301` | `/cleaning-services` |
| `/ar/service-areas/` | `301` | `/ar/coverage` |
| `/en/cities/makkah/housekeeping-services/` | `301` | `/makkah-services` |
| `/ar/service-areas/khamis-mushait/manpower-supply/` | `301` | `/khamis-mushait-services` |
| `/en/blog/technical-staff-supply-jeddah-for-fast-track-projects/` | `301` | `/manpower-support` |
| `/product/on/...` | `410` | obsolete ecommerce URL; do not redirect to a service page |
| `/shop/...` | `410` | obsolete ecommerce URL; do not redirect to a service page |

PSFM-SA deployment status: local file `psfm-sa-on-demand-site/index.php` passed syntax and local route checks. Live deployment is pending because the current shell session does not have `DREAMHOST_SFTP_PASSWORD` / `PSFM_SFTP_PASSWORD` set and no `psfm1` SSH key is configured. Public `https://www.psfm-sa.com/...` URL samples still return `404`, so Search Console validation for PSFM-SA has not been requested.

### 2026-06-21 PSFM-SA Live Deployment Completed

Deployment result:

| Item | Result |
| --- | --- |
| Target account | `psfm1` |
| Remote root | `/home/psfm1/psfm-sa.com` |
| Uploaded file | `index.php` only |
| Files uploaded | `1` |
| Files backed up | `1` |
| Remote backup | `/home/psfm1/psfm-deploy-backups/psfm-sa-search-console-redirect-cleanup-20260621-20260621-012938` |
| Local deployment report | `deployment-packages/psfm-sa-live-deploy-file-upload-report-20260621-012938.json` |
| Checksum | `8bc701efbe4b7442d1c44f5b842894f917d29785da9532f008feaa5b9a21c1f9` |

Live PSFM-SA verification:

| URL | Live result |
| --- | --- |
| `https://www.psfm-sa.com/about` | `301` to `/`, final `200` |
| `https://www.psfm-sa.com/en/services/cleaning-services/` | `301` to `/cleaning-services`, final `200` |
| `https://www.psfm-sa.com/services/deep-cleaning` | `301` to `/cleaning-services`, final `200` |
| `https://www.psfm-sa.com/ar/service-areas/` | `301` to `/ar/coverage`, final `200` |
| `https://www.psfm-sa.com/en/cities/makkah/housekeeping-services/` | `301` to `/makkah-services`, final `200` |
| `https://www.psfm-sa.com/ar/service-areas/khamis-mushait/manpower-supply/` | `301` to `/khamis-mushait-services`, final `200` |
| `https://www.psfm-sa.com/en/blog/technical-staff-supply-jeddah-for-fast-track-projects/` | `301` to `/manpower-support`, final `200` |
| `https://www.psfm-sa.com/product/on/high-waisted-trousers/2024120905190484386` | `410` for obsolete ecommerce URL |
| `https://www.psfm-sa.com/shop/home-appliances/nursery` | `410` for obsolete ecommerce URL |
| `https://www.psfm-sa.com/sitemap.xml` | `200`; sitemap reachable |

Search Console note: PSFM-SA live fixes are now visible for the sampled broken URLs. Validation should be requested only for the fixed single-issue groups first; the broad 404 bucket should be handled carefully because it contains many stale ecommerce URLs that are intentionally `410`.

Search Console validation after deployment:

| Property | Issue | Affected URL | Action | Status |
| --- | --- | --- | --- | --- |
| `sc-domain:psfm-sa.com` | Redirect error | `https://www.psfm-sa.com/about` | Validate fix requested | Validation started; started `6/21/26` |

PSFM-SA 404 validation was not requested because the 404 bucket has 308 URLs and includes many stale ecommerce paths now intentionally returning `410`. Validate narrower groups first and review the remaining 404 examples before starting the broad 404 validation.

### 2026-06-21 Meta PSFM Services Catalogue Continuation

Meta Commerce Manager status after the user confirmed the recommended controlled approach:

| Item | Result |
| --- | --- |
| Business portfolio | `Premium Support Facility Management Ltd.` |
| Catalogue | `PSFM Services` / `4402208740100773` |
| Commerce Manager URL | `https://business.facebook.com/commerce/catalogs/4402208740100773/products/editor/?business_id=246502231870468` |
| Services entered in editor | 10 rows: Integrated Facility Management; Manpower Supply; Cleaning Services; Housekeeping Services; HVAC Maintenance; Electrical Maintenance; Plumbing Maintenance; MEP / Building Maintenance; Civil Works; Renovation / Fit-out Support |
| Pricing control | Entered Meta-required placeholder `1.00 SAR` only after user confirmation; descriptions explicitly state quotation enquiry only |
| Public status control | Each visible `Active` switch remained off / false before upload attempt |
| Dataset/pixel changes | None; dataset `1506304930387683` unchanged |
| Upload result | Not uploaded; Meta kept `Upload products` disabled with `aria-disabled="true"` |
| Confirmed blocker | Manual editor has required `Images and videos` column, but no media was attached; upload button remained disabled even after all text, URL, price, brand, content ID, availability, and inactive status fields were populated |
| Evidence screenshots | `docs/meta-commerce-editor-screen-2026-06-21.png`; `docs/meta-commerce-editor-left-2026-06-21.png` |
| Feed-ready draft | `docs/meta-psfm-services-catalogue-feed-ready-2026-06-21.csv` |

Operational conclusion: the 10 PSFM service entries were prepared and entered into the Meta editor in inactive/quotation-based form, but Meta did not allow final upload because product media is required. No catalogue publish, pixel/dataset change, billing action, campaign action, permission change, deletion, verification, OTP, or CAPTCHA step was performed. Next approved action is to use a branded PSFM service image/media asset for each item or upload the feed-ready CSV after confirming that the `1.00 SAR` placeholder will not be shown as public fixed pricing.

### 2026-06-21 Meta PSFM Services Catalogue Image Upload Completed

After the user approved related images for the service entries, PSFM-owned website media was attached to the service rows and the inactive catalogue upload was completed.

| Item | Result |
| --- | --- |
| Catalogue | `PSFM Services` / `4402208740100773` |
| Business portfolio | `Premium Support Facility Management Ltd.` |
| Services uploaded | 10 service entries |
| Image status | Each service row had at least one related PSFM-owned image attached before upload |
| Active/public status | All visible `Active` switches were confirmed `false` before upload |
| Pricing control | Meta-required placeholder `1.00 SAR` remained in place with quotation-only wording in descriptions |
| Dataset/pixel changes | None; dataset `1506304930387683` unchanged |
| Upload result | Commerce Manager left the editor and opened the catalogue Products page |
| Products page evidence | `View and manage all 10 products in your catalog` |
| Products page URL | `https://business.facebook.com/commerce/catalogs/4402208740100773/products?business_id=246502231870468&itemHasManualEdits=false` |
| Evidence screenshot | `docs/meta-commerce-products-10-services-2026-06-21.png` |
| Feed-ready CSV | `docs/meta-psfm-services-catalogue-feed-ready-2026-06-21.csv` |

Image mapping used:

| Service | Related image |
| --- | --- |
| Integrated Facility Management | `media/service/psfm-facility-management-technical-team.jpg` |
| Manpower Supply | `media/service/psfm-manpower-supply-warehouse-team.jpg` |
| Cleaning Services | `media/service/psfm-cleaning-commercial-site.jpg` |
| Housekeeping Services | `media/service/psfm-housekeeping-retail-cleaning.jpg` |
| HVAC Maintenance | `media/project/psfm-project-hvac-maintenance-support-jeddah.jpg` |
| Electrical Maintenance | `media/service/psfm-mep-electrical-team-preparation.jpg` |
| Plumbing Maintenance | `media/blog/reliable-plumbing-services-by-premium-support-facility-management-ltd-premium-sa.com.jpg` |
| MEP / Building Maintenance | `media/service/psfm-mep-electrical-team-preparation.jpg` |
| Civil Works | `media/service/psfm-civil-works-parking-support.jpg` |
| Renovation / Fit-out Support | `media/blog/psfm-civil-repair-fit-out-commercial-premises.jpg` |

Operational conclusion: Meta PSFM Services catalogue population is now completed for the approved 10 service entries, using inactive quotation-based service positioning and related PSFM-owned media. No Meta Pixel/Dataset, billing, campaign, permission, verification, deletion, OTP, or CAPTCHA action was performed.
