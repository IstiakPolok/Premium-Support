# PSFM CTA Tracking Map

This map documents the approved public-frontend tracking layer for premium-sa.com. It is intentionally limited to browser-side engagement attribution and does not change CRM delivery, form contracts, API routes, lead storage, queue handling, or email delivery.

## Approved Events

| Event | Purpose | Typical Locations |
| --- | --- | --- |
| `psfm_cta_interaction` | Tracks public CTA clicks and assistant CTA buttons. | Header/footer CTAs, homepage, service pages, location pages, contact, clients, blog CTAs, vendor registration, assistant footer/follow-up actions. |
| `psfm_growth_conversion` | Mirrors high-intent CTA engagement for growth reporting. | Quote, WhatsApp, call, email, service-card, city-page, assistant, and conversion-path actions. |
| `psfm_form_submit` | Tracks public form submit attempts before the normal form flow continues. | Contact form, service inquiry form, vendor registration form, and other public forms with `data-psfm-event`. |

## Standard Fields

Every tracked event should include the following fields when available:

| Field | Meaning |
| --- | --- |
| `psfm_action` | Existing action name such as `quote_click`, `whatsapp_click`, `call_click`, `email_click`, `service_card_cta_click`, `city_page_click`, or `vendor_registration_submit`. |
| `psfm_cta` | Stable CTA identifier from `data-psfm-cta`, with a safe fallback generated from action and href. |
| `psfm_service` | Service slug from `data-psfm-service`, `data-service`, service URL, or service-related page path. |
| `psfm_city` | City slug from `data-psfm-city`, page/container context, URL, or city-related page path. |
| `psfm_locale` | Current document language or direction fallback. |
| `page_url` | Full current page URL. |
| `page_path` | Current URL path. |
| `psfm_href` | CTA href or form action. |
| `psfm_label` | Visible CTA label trimmed for analytics readability. |

Use `data-psfm-track-only="1"` for navigation or assistant UI interactions that should appear in `window.dataLayer` but should not create a lead-click capture record.

## Page Coverage

| Area | Tracking Notes |
| --- | --- |
| Homepage | Hero, trust, procurement, service-card, phone, WhatsApp, email, quote, review, and final CTA interactions use the shared event layer. |
| Service index | Buying-path cards, service cards, dedicated service routes, quote, WhatsApp, and city-service links carry CTA metadata. |
| Service detail pages | Hero CTAs, contact panel links, service inquiry form, conversion paths, and final CTAs carry service metadata. |
| Location pages | City page links, local contact card actions, related service cards, quote, WhatsApp, call, and related blog links carry city/service context. |
| Contact | General email, sales email, call, WhatsApp, and contact form submits are tracked with contact-specific CTA names. |
| Clients | CTA tracking remains available through the shared click layer if visible CTAs are added later; no unverified partner claims are used. |
| Blog | Related service/location links and support CTAs carry blog-specific CTA names. |
| Vendor registration | Vendor start, call, WhatsApp, email, contact, and submit actions carry vendor-specific CTA names. |
| AI assistant | Launcher, quick service buttons, footer WhatsApp/quote, and follow-up buttons carry assistant-specific CTA metadata. |

## Safety Rules

- Do not rename public routes, service slugs, city slugs, canonical URLs, sitemap entries, or robots rules for tracking.
- Do not alter form fields, request methods, CRM delivery contracts, SMTP settings, queue workers, scheduler jobs, or database schema.
- Do not expose Gmail or personal email addresses publicly.
- GA4 DebugView is useful when account access is available, but deployment readiness should be based first on `window.dataLayer` payload quality and public-page QA.
