# PSFM First SEO Blog Draft Batch - 2026-05-09

Source files used:

- `docs/psfm-30-day-seo-publishing-priority.md`
- `config/psfm_seo_priority.php`
- Existing Laravel blog seeder pattern in `database/seeders/*BlogSeeder.php`

Publishing control:

- Prepared as English-first admin drafts, not active blog posts.
- Seed class: `Database\Seeders\PsfmThirtyDaySeoBlogDraftSeeder`
- Draft status: `0`
- Corporate SEO content remains on `premium-sa.com`.
- No corporate FM, manpower contract, vendor, careers, blog, city SEO, or procurement content is prepared for `psfm-sa.com`.
- No sitemap change is required until management approves and activates each blog.

## Prepared Drafts

| # | Queue topic | Prepared title | Slug | Meta title | Meta description |
|---:|---|---|---|---|---|
| 1 | How to Choose a Facility Management Company in Saudi Arabia | How Saudi Procurement Teams Should Choose a Facility Management Company | `facility-management-company-selection-saudi-procurement-guide` | Choose a Facility Management Company in Saudi Arabia \| PSFM | Compare facility management companies in Saudi Arabia by scope, supervision, safety, response model, and quotation readiness before appointing a partner. |
| 2 | Facility Management RFQ Checklist for Saudi Companies | Facility Management RFQ Checklist for Saudi Companies | `facility-management-rfq-checklist-saudi-companies` | Facility Management RFQ Checklist for Saudi Companies | Prepare a stronger facility management RFQ in Saudi Arabia with scope, site details, manpower, SLA, safety, reporting, and quotation comparison points. |
| 3 | What Is Included in a Monthly Facility Management Contract? | What Is Included in a Monthly Facility Management Contract in Saudi Arabia? | `monthly-facility-management-contract-saudi-arabia` | Monthly Facility Management Contract in Saudi Arabia \| PSFM | Understand monthly facility management contracts in Saudi Arabia, including scope, manpower, cleaning, maintenance, reporting, exclusions, and quotes. |
| 4 | Manpower Supply Checklist for Saudi Commercial and Industrial Sites | Manpower Supply Checklist for Saudi Commercial and Industrial Sites | `manpower-supply-checklist-saudi-commercial-industrial-sites` | Manpower Supply Checklist for Saudi Business Sites \| PSFM | Plan manpower supply in Saudi Arabia with role categories, quantities, shifts, supervision, safety, access, replacement, and quotation details. |
| 5 | How to Request Manpower Supply Services in Jeddah | How to Request Manpower Supply Services in Jeddah | `request-manpower-supply-services-jeddah-buyer-guide` | Request Manpower Supply Services in Jeddah \| PSFM | Learn how Jeddah companies can request manpower supply services with role details, worker count, shifts, site access, supervision, and quotation steps. |
| 6 | Cleaning Services Contract Checklist for Offices and Malls | Cleaning Services Contract Checklist for Offices and Malls | `cleaning-services-contract-checklist-offices-malls-saudi-arabia` | Cleaning Services Contract Checklist for Offices and Malls | Plan cleaning services contracts for Saudi offices and malls with scope, staffing, zones, frequency, materials, supervision, reporting, and CTA steps. |
| 7 | Daily Cleaning vs Deep Cleaning for Saudi Facilities | Daily Cleaning vs Deep Cleaning for Saudi Facilities | `daily-cleaning-vs-deep-cleaning-saudi-facilities` | Daily Cleaning vs Deep Cleaning for Saudi Facilities | Compare daily cleaning and deep cleaning for Saudi facilities, including routines, timing, site types, hygiene priorities, supervision, and quote planning. |
| 8 | Housekeeping Services for Hotels and Compounds in Saudi Arabia | Housekeeping Services for Hotels and Compounds in Saudi Arabia | `housekeeping-services-hotels-compounds-saudi-arabia` | Housekeeping Services for Hotels and Compounds \| PSFM | Plan housekeeping services for Saudi hotels and compounds with staffing, routines, supervision, guest-facing standards, reporting, and quotation steps. |
| 9 | HVAC / AC Preventive Maintenance Checklist for Commercial Buildings | HVAC Preventive Maintenance Checklist for Commercial Buildings | `hvac-preventive-maintenance-checklist-commercial-buildings` | HVAC Preventive Maintenance Checklist for Buildings \| PSFM | Use this HVAC preventive maintenance checklist for Saudi commercial buildings covering asset lists, access, inspections, reporting, safety, and scope. |
| 10 | When Saudi Facilities Need Emergency AC Maintenance | When Saudi Facilities Need Emergency AC Maintenance | `emergency-ac-maintenance-saudi-facilities-response-planning` | Emergency AC Maintenance Planning for Saudi Facilities | Know when Saudi facilities need emergency AC maintenance, what details to prepare, how to manage access, and how to reduce repeated HVAC issues. |

## Internal Link Targets

| Draft | Primary target | Supporting internal links |
|---|---|---|
| Facility management selection guide | `/service/facilities-management` | `/service/manpower-supply-services`, `/service/specialized-cleaning-services`, `/locations/facility-management-services-saudi-arabia`, `/contact` |
| RFQ checklist | `/service/facilities-management` | `/service/maintenance-operation-services`, `/service/mep-contracting`, `/locations/jeddah`, `/contact` |
| Monthly FM contract | `/service/facilities-management` | `/service/maintenance-operation-services`, `/service/soft-services-housekeeping`, `/locations/riyadh`, `/contact` |
| Manpower supply checklist | `/service/manpower-supply-services` | `/service/warehouse-logistics-manpower`, `/service/loading-unloading-labour-ksa`, `/locations/facility-management-services-saudi-arabia`, `/contact` |
| Jeddah manpower request guide | `/locations/manpower-supply-company-jeddah` | `/service/manpower-supply-services`, `/locations/facility-management-company-jeddah`, `/service/specialized-cleaning-services`, `/contact` |
| Cleaning contract checklist | `/service/specialized-cleaning-services` | `/service/soft-services-housekeeping`, `/locations/cleaning-services-jeddah`, `/service/facilities-management`, `/contact` |
| Daily vs deep cleaning | `/service/specialized-cleaning-services` | `/service/carpet-cleaning`, `/locations/cleaning-services-jeddah`, `/service/facilities-management`, `/contact` |
| Housekeeping hotels and compounds | `/service/soft-services-housekeeping` | `/service/specialized-cleaning-services`, `/locations/cleaning-services-makkah`, `/locations/facility-management-company-jeddah`, `/contact` |
| HVAC preventive maintenance | `/service/maintenance-operation-services` | `/service/mep-contracting`, `/service/facilities-management`, `/locations/facility-management-services-saudi-arabia`, `/contact` |
| Emergency AC maintenance | `/service/maintenance-operation-services` | `/service/mep-contracting`, `/service/facilities-management`, `/locations/jeddah`, `/contact` |

## CTA Placement

Each draft uses the same conversion structure:

- Opening paragraph: buyer pain point and procurement context.
- Mid-page CTA after the first two operational sections: quotation review invitation with call, WhatsApp, and contact form links.
- Internal links section before FAQs: service, city, and contact pathways on `premium-sa.com`.
- Final CTA block after FAQs: proposal request for facility management, manpower, cleaning, housekeeping, HVAC, MEP, or maintenance support.

## FAQ Ideas Included

| Draft | FAQ ideas |
|---|---|
| Facility management selection guide | Provider evaluation criteria, price comparison discipline, multi-service PSFM review |
| RFQ checklist | RFQ inputs, why exclusions matter, PSFM requirement review |
| Monthly FM contract | Monthly scope, spare parts handling, monthly vs project-based support |
| Manpower supply checklist | Quotation inputs, combined manpower and facility services, availability claim boundary |
| Jeddah manpower request guide | Required Jeddah request details, urgent requirement review, combined manpower and facility support |
| Cleaning contract checklist | Office contract scope, mall cleaning differences, combined cleaning and FM support |
| Daily vs deep cleaning | Deep cleaning need, scheduling triggers, combined cleaning review |
| Housekeeping hotels and compounds | Housekeeping request inputs, cleaning and maintenance connection, hotel and compound support |
| HVAC preventive maintenance | HVAC checklist items, spare parts treatment, HVAC with broader MEP support |
| Emergency AC maintenance | Urgent AC signs, required request details, moving from emergency response to planned maintenance |

## Manual Review Points Before Publishing

- Confirm each draft in the admin panel after seeding and keep inactive until approved.
- Review HVAC and emergency AC wording carefully because technical and emergency-scope pages require manual review in the 30-day plan.
- Confirm every linked location page is live and intended for indexing before activating the blog.
- Do not create a dedicated `/locations/housekeeping-services-makkah` page unless it has unique hotel, compound, and accommodation housekeeping content; otherwise it risks duplicating or cannibalizing the approved Makkah cleaning page.
- Confirm images render correctly from `media/blog`.
- Decide whether Arabic translations are required before promoting these drafts on Arabic surfaces.
- After activation, regenerate sitemap and submit only approved URLs in Search Console.
- No sitemap regeneration now because the prepared records remain drafts and URLs are not published.
