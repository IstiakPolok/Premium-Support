# PSFM Live URL and SEO Structure Check - 2026-06-22

## Scope

- Checked live English and Arabic public SEO structure for `https://www.premium-sa.com`.
- Preserved the current URL model, including Arabic query structure using `?lang=ar`.
- Did not touch CRM records, DNS, Vercel, GitHub, campaign settings, or unrelated site behavior.

## Live Findings

| Area | Result | Notes |
| --- | --- | --- |
| Homepage English and Arabic | Pass with metadata copy action | Status 200, canonical present, hreflang present, Arabic `dir=rtl` present. English meta description is 174 characters and should be tightened. |
| Service index English and Arabic | Pass | Status 200, canonical present, hreflang present, Arabic `dir=rtl` present. |
| Facility management service URL | Pass | Legacy `/service/facility-management` correctly redirects to `/service/facilities-management` with 301. Canonical target returns 200. |
| Jeddah location English and Arabic | Pass | Status 200, canonical present, hreflang present, Arabic `dir=rtl` present. |
| Sitemap and robots | Pass | `sitemap.xml` and `robots.txt` return 200. Sitemap sample checked with no failed URLs. |
| Rendered SEO readability sample | Needs copy tightening only | 16 pages checked. Two meta descriptions exceeded the 90-170 character target by 4 characters. |

## Approved Metadata Copy Fixes

| URL | Current Issue | Recommended Meta Description |
| --- | --- | --- |
| `https://www.premium-sa.com/?lang=en` | English homepage description is 174 characters. | `PSFM supports Saudi businesses with facility management, manpower supply, cleaning, HVAC, MEP, civil works, maintenance, and 24/7 support across key KSA cities.` |
| `https://www.premium-sa.com/contact?lang=ar` | Arabic contact description is 174 characters. | `تواصل مع PSFM في جدة لطلب خدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية في السعودية.` |

## Guardrails

- No URL, slug, canonical, hreflang, redirect, or sitemap structure change is recommended from this check.
- The two actions above are metadata wording changes only.
- The exact live metadata strings were not found in the active local language/config files; they appear to be coming from live admin/database content or a deployment source not present in this local checkout.
- Local `php artisan route:list --path=service` is currently blocked because the checkout references missing auth controllers, starting with `App\Http\Controllers\Auth\EmailVerificationPromptController`. Do not repair that as part of this SEO copy task unless separately approved.

## Evidence

- Rendered live SEO evidence: `storage/app/seo/goal-evidence/psfm-live-rendered-seo-readability-20260622.json`
- Updated local checker: `scripts/check_psfm_live_rendered_seo.py`
- Live pages checked include:
  - `https://www.premium-sa.com/`
  - `https://www.premium-sa.com/?lang=ar`
  - `https://www.premium-sa.com/service`
  - `https://www.premium-sa.com/service?lang=ar`
  - `https://www.premium-sa.com/service/facilities-management`
  - `https://www.premium-sa.com/locations/jeddah`
  - `https://www.premium-sa.com/locations/jeddah?lang=ar`
  - `https://www.premium-sa.com/sitemap.xml`
  - `https://www.premium-sa.com/robots.txt`
