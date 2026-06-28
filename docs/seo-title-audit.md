# PSFM SEO Title Audit

Use this before publishing SEO, blog, service, project, or location changes.

## Command

```bash
php artisan psfm:seo-title-audit --url=https://www.premium-sa.com/sitemap.xml
```

For a faster smoke check:

```bash
php artisan psfm:seo-title-audit --limit=120
```

If a local Windows PHP runtime cannot verify the live TLS certificate chain, use this only for local QA:

```bash
php artisan psfm:seo-title-audit --limit=120 --insecure
```

For release gating where warnings should fail the check:

```bash
php artisan psfm:seo-title-audit --fail-on-warnings
```

## Publish Rule

- Duplicate title groups must be `0`.
- Missing public page titles must be `0`.
- English and Arabic titles are audited separately.
- If duplicates appear, update the source `meta_title` for the affected page instead of adding random runtime suffixes.
- Keep `<title>`, `og:title`, and `twitter:title` aligned for each public page.

## Content Guidance

- Services: include the service intent and Saudi market context.
- City pages: include the city/region and service intent.
- Blog pages: use the article topic first, then PSFM/Saudi context.
- Projects: use the project/service type and location where available.
- Avoid generic repeated titles such as `PSFM`, `Services | PSFM`, or `Facility Management | PSFM`.
