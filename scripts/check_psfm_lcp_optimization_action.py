import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-lcp-optimization-action-{EVIDENCE_DATE}.json"


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    home = ROOT / "resources" / "views" / "frontend" / "home" / "index.blade.php"
    source = home.read_text(encoding="utf-8")
    priority_breadcrumb_templates = [
        ROOT / "resources" / "views" / "frontend" / "service" / "single.blade.php",
        ROOT / "resources" / "views" / "frontend" / "service" / "index.blade.php",
        ROOT / "resources" / "views" / "frontend" / "pages" / "contact.blade.php",
        ROOT / "resources" / "views" / "frontend" / "pages" / "faqs.blade.php",
        ROOT / "resources" / "views" / "frontend" / "pages" / "industries.blade.php",
        ROOT / "resources" / "views" / "frontend" / "blog" / "index.blade.php",
        ROOT / "resources" / "views" / "frontend" / "blog" / "single.blade.php",
        ROOT / "resources" / "views" / "frontend" / "locations" / "index.blade.php",
        ROOT / "resources" / "views" / "frontend" / "locations" / "single.blade.php",
        ROOT / "resources" / "views" / "frontend" / "locations" / "service-area.blade.php",
        ROOT / "resources" / "views" / "frontend" / "project" / "index.blade.php",
        ROOT / "resources" / "views" / "frontend" / "project" / "single.blade.php",
        ROOT / "resources" / "views" / "frontend" / "seo" / "programmatic-page.blade.php",
    ]
    brand_css = (ROOT / "frontend" / "assets" / "css" / "psfm-brand-refresh.css").read_text(encoding="utf-8")
    landing_css = (ROOT / "frontend" / "assets" / "css" / "psfm-landing.css").read_text(encoding="utf-8")
    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass",
        "source_file": str(home.relative_to(ROOT)).replace("\\", "/"),
        "search_console_issue_targeted": {
            "issue": "LCP issue: longer than 4s (mobile)",
            "url_groups": [
                {
                    "example_url": "https://www.premium-sa.com/",
                    "search_console_group_lcp": "4.4s",
                    "affected_url_group_population": 46,
                },
                {
                    "example_url": "https://www.premium-sa.com/service/manpower-supply-services",
                    "search_console_group_lcp": "4.3s",
                    "affected_url_group_population": 12,
                },
            ],
        },
        "implemented_change": [
            "Homepage hero visual preload now uses media=\"(min-width: 768px)\" so phones do not prioritize downloading the desktop/tablet hero visual before first-screen text.",
            "Homepage hero visual image now uses loading=\"lazy\" and fetchpriority=\"low\" so mobile LCP priority favors the headline and conversion copy.",
            "Shared breadcrumb hero preloads now use media=\"(min-width: 768px)\" so mobile service and conversion pages do not prioritize decorative breadcrumb imagery before first-screen text.",
            "Priority breadcrumb templates now store decorative hero URLs in --psfm-breadcrumb-bg instead of an inline background-image, with CSS disabling that image under 768px.",
            "Service landing mobile CSS disables non-essential animations, sweeps, filters, and transitions that can add mobile main-thread work.",
        "The manpower service mobile hero hides decorative media so the first-screen heading and conversion actions remain the priority render path.",
            "The shared premium product hero used by RFQ removes its decorative background image on mobile while preserving it for tablet/desktop.",
        ],
        "verification": {
            "has_desktop_media_preload": 'rel="preload" as="image" href="{{ $heroBackgroundPreload }}" media="(min-width: 768px)" fetchpriority="high"' in source,
            "has_lazy_hero_visual": 'loading="lazy"' in source,
            "has_low_priority_hero_visual": 'fetchpriority="low"' in source,
            "has_breadcrumb_mobile_media_guard": 'rel="preload" as="image" href="{{ $breadcrumbHeroImage }}" media="(min-width: 768px)" fetchpriority="high"' in (ROOT / "resources" / "views" / "frontend" / "layouts" / "master.blade.php").read_text(encoding="utf-8"),
            "has_breadcrumb_css_variable_guard": '--psfm-breadcrumb-bg' in brand_css and 'background-image: none !important' in brand_css,
            "priority_breadcrumbs_use_css_variable": all(
                "--psfm-breadcrumb-bg" in path.read_text(encoding="utf-8")
                for path in priority_breadcrumb_templates
            ),
            "priority_breadcrumbs_avoid_inline_background_url": all(
                "background: url(" not in path.read_text(encoding="utf-8")
                and "background-image: url(" not in path.read_text(encoding="utf-8")
                for path in priority_breadcrumb_templates
            ),
            "premium_product_mobile_bg_guard": "var(--psfm-premium-product-hero-bg)" in (ROOT / "resources" / "views" / "frontend" / "pages" / "premium-product-page.blade.php").read_text(encoding="utf-8")
            and "@media (max-width: 767.98px)" in (ROOT / "resources" / "views" / "frontend" / "pages" / "premium-product-page.blade.php").read_text(encoding="utf-8"),
            "has_service_mobile_cwv_guard": "2026-06 GSC mobile CWV guard" in landing_css,
            "has_manpower_mobile_media_hide": '.seo-page[data-psfm-service="manpower-supply-services"] .seo-hero-media' in landing_css,
        },
        "limitations": [
            "Search Console Core Web Vitals field data updates after Google collects enough new user data; this code change cannot immediately clear historical CrUX poor URL counts.",
            "The change is verified locally, but live Search Console validation still requires deployment and later Google field-data refresh.",
        ],
    }
    if not all(payload["verification"].values()):
        payload["status"] = "needs_attention"

    OUT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": str(OUT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "verification": payload["verification"],
    }, indent=2, ensure_ascii=False))
    if payload["status"] != "pass":
        raise SystemExit(1)


if __name__ == "__main__":
    main()
