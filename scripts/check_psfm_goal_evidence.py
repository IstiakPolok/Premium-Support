import json
import csv
import re
from urllib.error import HTTPError, URLError
from urllib.request import Request, urlopen
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE, first_existing_dated_path

ROOT = Path(__file__).resolve().parents[1]
SEO_DIR = ROOT / "storage" / "app" / "seo"
OUT_DIR = SEO_DIR / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-goal-evidence-summary-{EVIDENCE_DATE}.json"
GOOGLE_REVIEW_EVIDENCE_PATH = OUT_DIR / f"live-google-business-review-connection-{EVIDENCE_DATE}.json"
EXTERNAL_GOOGLE_EVIDENCE_PATH = OUT_DIR / f"psfm-external-google-evidence-status-{EVIDENCE_DATE}.json"
LIVE_RENDERED_SEO_EVIDENCE_PATH = first_existing_dated_path(OUT_DIR, "psfm-live-rendered-seo-readability-{date}.json")
GOOGLE_BUSINESS_URL_RESOLUTION_PATH = first_existing_dated_path(OUT_DIR, "psfm-google-business-url-resolution-{date}.json")
LIVE_MOBILE_LCP_GUARD_PATH = first_existing_dated_path(OUT_DIR, "psfm-live-mobile-lcp-resource-guard-{date}.json")


REQUIRED_FILES = {
    "full_sitemap": first_existing_dated_path(SEO_DIR / "full-goal-audits", "live-full-sitemap-metadata-friendly-link-audit-{date}.json"),
    "hreflang_keywords": first_existing_dated_path(SEO_DIR / "full-goal-audits", "live-hreflang-canonical-keyword-audit-{date}.json"),
    "llm_readability": SEO_DIR / "link-audits" / "live-seo-link-readability-audit-20260615-post-meta-expansion.json",
    "live_rendered_seo_readability": LIVE_RENDERED_SEO_EVIDENCE_PATH,
    "ranking_handoff": first_existing_dated_path(SEO_DIR / "ranking", "psfm-ranking-readiness-{date}.md"),
    "ranking_tracker_template": first_existing_dated_path(SEO_DIR / "ranking", "psfm-keyword-ranking-tracker-template-{date}.csv"),
    "ranking_operator_runbook": first_existing_dated_path(SEO_DIR / "ranking", "psfm-search-console-rank-tracking-runbook-{date}.md"),
    "pagespeed_handoff": first_existing_dated_path(SEO_DIR / "performance", "psfm-pagespeed-cwv-evidence-{date}.md"),
    "live_mobile_lcp_resource_guard": LIVE_MOBILE_LCP_GUARD_PATH,
}

LIGHTHOUSE_FILES = {
    "home_en_mobile": "lighthouse-live-home-en-mobile-current-20260615.json",
    "home_en_desktop": "lighthouse-live-home-desktop-robots-fixed-20260615.json",
    "home_ar_mobile": "lighthouse-live-home-ar-mobile-current-20260615.json",
    "home_ar_desktop": "lighthouse-live-home-ar-desktop-20260615.json",
    "service_mobile": "lighthouse-live-service-mobile-after-breadcrumb-preload-20260615.json",
    "rfq_mobile": "lighthouse-live-rfq-mobile-after-breadcrumb-preload-20260615.json",
    "rfq_desktop": "lighthouse-live-rfq-desktop-20260615.json",
    "rfq_ar_mobile": "lighthouse-live-rfq-ar-mobile-20260615.json",
    "contact_mobile": "lighthouse-live-contact-mobile-after-breadcrumb-preload-20260615.json",
    "contact_desktop": "lighthouse-live-contact-desktop-a11y-final-20260615.json",
    "industries_mobile": "lighthouse-live-industries-mobile-after-breadcrumb-preload-20260615.json",
    "industries_desktop": "lighthouse-live-industries-desktop-20260615.json",
    "blog_mobile": "lighthouse-live-blog-mobile-after-breadcrumb-preload-20260615.json",
    "blog_desktop": "lighthouse-live-blog-desktop-data-cache-final-20260615.json",
    "blog_ar_mobile": "lighthouse-live-blog-ar-mobile-current-20260615.json",
    "faqs_mobile": "lighthouse-live-faqs-mobile-after-breadcrumb-preload-20260615.json",
    "faqs_desktop": "lighthouse-live-faqs-desktop-20260615.json",
    "faqs_ar_mobile": "lighthouse-live-faqs-ar-mobile-current-20260615.json",
}


def fetch_url(url, timeout=30):
    request = Request(
        url,
        headers={
            "User-Agent": f"PSFMGoalEvidence/{EVIDENCE_DATE} (+https://www.premium-sa.com)",
            "Accept": "text/html,text/plain,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
        },
    )
    try:
        with urlopen(request, timeout=timeout) as response:
            body = response.read()
            charset = response.headers.get_content_charset() or "utf-8"
            return {
                "status": response.status,
                "url": response.geturl(),
                "body": body.decode(charset, errors="replace"),
                "error": None,
            }
    except HTTPError as exc:
        body = exc.read()
        return {
            "status": exc.code,
            "url": exc.geturl(),
            "body": body.decode("utf-8", errors="replace"),
            "error": str(exc),
        }
    except URLError as exc:
        return {
            "status": None,
            "url": url,
            "body": "",
            "error": str(exc),
        }


def read_json(path):
    with path.open("r", encoding="utf-8") as handle:
        return json.load(handle)


def pct(score):
    return round((score or 0) * 100)


def lighthouse_summary():
    rows = []
    issues = []
    perf_dir = SEO_DIR / "performance"

    for key, filename in LIGHTHOUSE_FILES.items():
        path = perf_dir / filename
        if not path.exists():
            issues.append(f"Missing Lighthouse evidence: {filename}")
            continue

        data = read_json(path)
        categories = data.get("categories", {})
        audits = data.get("audits", {})
        row = {
            "key": key,
            "file": str(path.relative_to(ROOT)).replace("\\", "/"),
            "url": data.get("finalDisplayedUrl") or data.get("finalUrl") or data.get("requestedUrl"),
            "performance": pct(categories.get("performance", {}).get("score")),
            "accessibility": pct(categories.get("accessibility", {}).get("score")),
            "best_practices": pct(categories.get("best-practices", {}).get("score")),
            "seo": pct(categories.get("seo", {}).get("score")),
            "lcp": audits.get("largest-contentful-paint", {}).get("displayValue"),
            "cls": audits.get("cumulative-layout-shift", {}).get("displayValue"),
            "tbt": audits.get("total-blocking-time", {}).get("displayValue"),
        }
        rows.append(row)

        if row["performance"] < 90:
            issues.append(f"{key} performance below 90: {row['performance']}")
        if row["seo"] < 100:
            issues.append(f"{key} SEO below 100: {row['seo']}")
        if row["accessibility"] < 95:
            issues.append(f"{key} accessibility below 95: {row['accessibility']}")

    return rows, issues


def ranking_tracker_summary(path, sitemap_rows=None):
    if not path.exists():
        return {"row_count": 0, "languages": [], "missing_columns": [], "missing_from_sitemap": []}, ["Missing keyword ranking tracker template"]

    required_columns = {
        "keyword",
        "language",
        "market",
        "city_or_region",
        "ranking_intent",
        "canonical_url",
        "priority",
        "search_console_clicks_7d",
        "search_console_impressions_7d",
        "search_console_ctr_7d",
        "search_console_average_position_7d",
        "manual_serp_position",
        "manual_serp_location",
        "manual_check_date",
        "notes",
    }

    with path.open("r", encoding="utf-8-sig", newline="") as handle:
        reader = csv.DictReader(handle)
        rows = list(reader)
        columns = set(reader.fieldnames or [])

    missing_columns = sorted(required_columns - columns)
    languages = sorted({row.get("language", "").strip() for row in rows if row.get("language", "").strip()})
    sitemap_urls = set()
    for row in sitemap_rows or []:
        if row.get("url"):
            sitemap_urls.add(row["url"].rstrip("/"))
        if row.get("canonical"):
            sitemap_urls.add(row["canonical"].rstrip("/"))
    missing_from_sitemap = [
        {"keyword": row.get("keyword"), "canonical_url": row.get("canonical_url")}
        for row in rows
        if sitemap_urls and row.get("canonical_url", "").rstrip("/") not in sitemap_urls
    ]
    issues = []

    if missing_columns:
        issues.append(f"Keyword ranking tracker missing columns: {missing_columns}")
    if len(rows) < 25:
        issues.append(f"Keyword ranking tracker has too few rows: {len(rows)}")
    if "en" not in languages or "ar" not in languages:
        issues.append(f"Keyword ranking tracker must include English and Arabic rows, found: {languages}")
    if any(not row.get("canonical_url", "").startswith("https://www.premium-sa.com") for row in rows):
        issues.append("Keyword ranking tracker has a row without a premium-sa.com canonical URL")
    if missing_from_sitemap:
        issues.append(f"Keyword ranking tracker has URLs missing from sitemap evidence: {missing_from_sitemap[:10]}")

    return {
        "row_count": len(rows),
        "languages": languages,
        "missing_columns": missing_columns,
        "missing_from_sitemap": missing_from_sitemap,
        "high_priority_rows": sum(1 for row in rows if row.get("priority") == "High"),
    }, issues


def google_review_connection_summary():
    urls = {
        "en": "https://www.premium-sa.com/reviews",
        "ar": "https://www.premium-sa.com/reviews?lang=ar",
    }
    rows = []
    issues = []

    for language, url in urls.items():
        result = fetch_url(url)
        body = result["body"]
        google_profile_urls = sorted(set(
            url
            for url in re.findall(r"https://(?:maps\.app\.goo\.gl|g\.page|www\.google\.com)[^\"'<\s]+", body)
            if "recaptcha" not in url
        ))
        row = {
            "language": language,
            "requested_url": url,
            "final_url": result["url"],
            "status": result["status"],
            "has_google_business_panel": "Google Business Profile" in body or "ملف Google التجاري" in body,
            "has_profile_click_tracking": "google_business_profile_click" in body,
            "has_review_click_tracking": "google_review_request_click" in body,
            "has_authenticity_note": "invented ratings" in body or "تقييمات مخترعة" in body,
            "has_schema_same_as": '"sameAs"' in body and "maps.app.goo.gl" in body,
            "has_schema_map": '"hasMap"' in body and "maps.app.goo.gl" in body,
            "google_profile_urls": google_profile_urls,
            "error": result["error"],
        }
        rows.append(row)

        if row["status"] != 200:
            issues.append(f"Google review connection page {language} returned {row['status']}")
        if not row["has_google_business_panel"]:
            issues.append(f"Google review connection page {language} is missing the Google Business panel")
        if not row["has_profile_click_tracking"]:
            issues.append(f"Google review connection page {language} is missing profile click tracking")
        if not row["has_review_click_tracking"]:
            issues.append(f"Google review connection page {language} is missing review click tracking")
        if not row["has_authenticity_note"]:
            issues.append(f"Google review connection page {language} is missing the real-review authenticity note")
        if not row["has_schema_same_as"]:
            issues.append(f"Google review connection page {language} is missing Google profile sameAs schema")
        if not row["has_schema_map"]:
            issues.append(f"Google review connection page {language} is missing Google profile hasMap schema")
        if not row["google_profile_urls"]:
            issues.append(f"Google review connection page {language} has no Google profile or review URL")

    evidence = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "target": "https://www.premium-sa.com/reviews",
        "real_review_policy": "No fake review text, unsupported rating schema, scraping, or copied Google review content is required or verified by this audit.",
        "rows": rows,
        "issues": issues,
    }
    GOOGLE_REVIEW_EVIDENCE_PATH.write_text(json.dumps(evidence, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    return {
        "path": str(GOOGLE_REVIEW_EVIDENCE_PATH.relative_to(ROOT)).replace("\\", "/"),
        "checked_pages": len(rows),
        "issues": issues,
        "rows": rows,
    }, issues


def google_business_url_resolution_summary():
    if not GOOGLE_BUSINESS_URL_RESOLUTION_PATH.exists():
        return {
            "path": str(GOOGLE_BUSINESS_URL_RESOLUTION_PATH.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "issues": ["Google Business URL resolution evidence has not been generated yet."],
        }

    data = read_json(GOOGLE_BUSINESS_URL_RESOLUTION_PATH)

    return {
        "path": str(GOOGLE_BUSINESS_URL_RESOLUTION_PATH.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "urls_checked": data.get("urls_checked", 0),
        "rows": data.get("rows", []),
        "issues": data.get("issues", []),
    }


def external_google_evidence_summary():
    if not EXTERNAL_GOOGLE_EVIDENCE_PATH.exists():
        return {
            "path": str(EXTERNAL_GOOGLE_EVIDENCE_PATH.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "issues": ["External Google/Search Console evidence status has not been generated yet."],
        }

    data = read_json(EXTERNAL_GOOGLE_EVIDENCE_PATH)
    return {
        "path": str(EXTERNAL_GOOGLE_EVIDENCE_PATH.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "issues": data.get("issues", []),
        "expected_inputs": data.get("expected_inputs", {}),
        "tracker": data.get("tracker", {}),
        "core_web_vitals_export": data.get("core_web_vitals_export", {}),
        "pagespeed_api_current": data.get("pagespeed_api_current", {}),
    }


def live_rendered_seo_summary():
    if not LIVE_RENDERED_SEO_EVIDENCE_PATH.exists():
        return {
            "path": str(LIVE_RENDERED_SEO_EVIDENCE_PATH.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "pages_checked": 0,
            "issues": ["Live rendered SEO/readability evidence has not been generated yet."],
        }

    data = read_json(LIVE_RENDERED_SEO_EVIDENCE_PATH)
    return {
        "path": str(LIVE_RENDERED_SEO_EVIDENCE_PATH.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "pages_checked": data.get("pages_checked", 0),
        "llms": data.get("llms", {}),
        "google_reviews": data.get("google_reviews", {}),
        "issues": data.get("issues", []),
    }


def live_mobile_lcp_resource_guard_summary():
    if not LIVE_MOBILE_LCP_GUARD_PATH.exists():
        return {
            "path": str(LIVE_MOBILE_LCP_GUARD_PATH.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "pages_checked": 0,
            "issues": ["Live mobile LCP resource guard evidence has not been generated yet."],
        }

    data = read_json(LIVE_MOBILE_LCP_GUARD_PATH)
    return {
        "path": str(LIVE_MOBILE_LCP_GUARD_PATH.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "pages_checked": data.get("pages_checked", 0),
        "css_checked": data.get("css_checked", 0),
        "issues": data.get("issues", []),
    }


def build_summary():
    issues = []
    file_status = {}

    for key, path in REQUIRED_FILES.items():
        exists = path.exists()
        file_status[key] = {
            "path": str(path.relative_to(ROOT)).replace("\\", "/"),
            "exists": exists,
        }
        if not exists:
            issues.append(f"Missing required evidence file: {key}")

    full_sitemap = read_json(REQUIRED_FILES["full_sitemap"]) if REQUIRED_FILES["full_sitemap"].exists() else {}
    hreflang = read_json(REQUIRED_FILES["hreflang_keywords"]) if REQUIRED_FILES["hreflang_keywords"].exists() else {}
    llm = read_json(REQUIRED_FILES["llm_readability"]) if REQUIRED_FILES["llm_readability"].exists() else {}
    live_rendered_seo = live_rendered_seo_summary()
    if live_rendered_seo.get("status") != "pass":
        issues.append(f"Live rendered SEO/readability audit status is {live_rendered_seo.get('status')}")
    issues.extend(live_rendered_seo.get("issues", []))
    live_mobile_lcp_resource_guard = live_mobile_lcp_resource_guard_summary()
    if live_mobile_lcp_resource_guard.get("status") != "pass":
        issues.append(f"Live mobile LCP resource guard status is {live_mobile_lcp_resource_guard.get('status')}")
    issues.extend(live_mobile_lcp_resource_guard.get("issues", []))
    lighthouse_rows, lighthouse_issues = lighthouse_summary()
    issues.extend(lighthouse_issues)
    google_review_connection, google_review_issues = google_review_connection_summary()
    issues.extend(google_review_issues)
    google_business_url_resolution = google_business_url_resolution_summary()
    if google_business_url_resolution.get("status") != "pass":
        issues.append(f"Google Business URL resolution status is {google_business_url_resolution.get('status')}")
    issues.extend(google_business_url_resolution.get("issues", []))
    external_google_evidence = external_google_evidence_summary()
    ranking_tracker, ranking_tracker_issues = ranking_tracker_summary(
        REQUIRED_FILES["ranking_tracker_template"],
        full_sitemap.get("rows", []),
    )
    issues.extend(ranking_tracker_issues)

    if full_sitemap.get("issueCount") != 0:
        issues.append(f"Full sitemap audit issueCount is {full_sitemap.get('issueCount')}")
    if full_sitemap.get("checkedCount", 0) < 500:
        issues.append(f"Full sitemap audit checkedCount is low: {full_sitemap.get('checkedCount')}")

    hreflang_rows = hreflang.get("rows", [])
    hreflang_bad = [
        row.get("url")
        for row in hreflang_rows
        if row.get("status") != 200
        or row.get("h1Count") != 1
        or not row.get("canonical")
        or not row.get("hasBuyerKeywords")
        or row.get("badLinks")
        or row.get("overflow")
    ]
    if hreflang_bad:
        issues.append(f"Hreflang/canonical/keyword audit has failing URLs: {hreflang_bad[:10]}")

    if llm.get("badPageCount") != 0 or llm.get("badTargetCount") != 0:
        issues.append("LLM readability/friendly-link audit has bad pages or bad targets")
    if llm.get("llms", {}).get("status") != 200:
        issues.append("/llms.txt evidence is not HTTP 200")
    if llm.get("lims", {}).get("status") != 301:
        issues.append("/lims.txt evidence is not HTTP 301")
    if not llm.get("llms", {}).get("hasArabic"):
        issues.append("/llms.txt evidence does not show Arabic")
    if not llm.get("llms", {}).get("hasKeywords"):
        issues.append("/llms.txt evidence does not show keywords")

    on_site_status = "pass" if not issues else "needs_attention"
    full_goal_complete = not issues and external_google_evidence.get("status") == "pass"
    full_goal_status = "complete" if full_goal_complete else "external_evidence_required"
    status = "pass" if full_goal_complete else ("needs_attention" if issues else "external_evidence_required")

    summary = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "site": "https://www.premium-sa.com",
        "status": status,
        "on_site_evidence_status": on_site_status,
        "full_goal_completion_status": full_goal_status,
        "completion_boundary": {
            "on_site_seo": "supported_by_current_live_evidence" if not issues else "needs_attention",
            "google_field_core_web_vitals": "supported_by_external_evidence" if external_google_evidence.get("status") == "pass" else "requires_google_search_console_crux_or_pagespeed_api_field_data",
            "keyword_top_ranking": "supported_by_external_evidence" if external_google_evidence.get("status") == "pass" else "requires_google_search_console_or_serp_rank_tracking_evidence",
        },
        "file_status": file_status,
        "full_sitemap": {
            "sitemap_count": full_sitemap.get("sitemapCount"),
            "checked_count": full_sitemap.get("checkedCount"),
            "html_count": full_sitemap.get("htmlCount"),
            "issue_count": full_sitemap.get("issueCount"),
        },
        "hreflang_keyword_audit": {
            "checked_urls": len(hreflang_rows),
            "failing_urls": hreflang_bad,
        },
        "llm_readability": {
            "page_count": llm.get("pageCount"),
            "sitemap_count": llm.get("sitemapCount"),
            "bad_page_count": llm.get("badPageCount"),
            "bad_target_count": llm.get("badTargetCount"),
            "llms": llm.get("llms"),
            "lims": llm.get("lims"),
        },
        "live_rendered_seo_readability": live_rendered_seo,
        "live_mobile_lcp_resource_guard": live_mobile_lcp_resource_guard,
        "ranking_tracker_template": ranking_tracker,
        "google_business_review_connection": google_review_connection,
        "google_business_url_resolution": google_business_url_resolution,
        "external_google_evidence": external_google_evidence,
        "lighthouse": {
            "checked_reports": len(lighthouse_rows),
            "minimum_performance": min((row["performance"] for row in lighthouse_rows), default=None),
            "minimum_seo": min((row["seo"] for row in lighthouse_rows), default=None),
            "minimum_accessibility": min((row["accessibility"] for row in lighthouse_rows), default=None),
            "rows": lighthouse_rows,
        },
        "issues": issues,
    }
    return summary


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    summary = build_summary()
    OUT_PATH.write_text(json.dumps(summary, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": summary["status"],
        "on_site_evidence_status": summary["on_site_evidence_status"],
        "full_goal_completion_status": summary["full_goal_completion_status"],
        "output": str(OUT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "issues": summary["issues"],
        "external_google_evidence_status": summary["external_google_evidence"].get("status"),
        "external_google_evidence_issues": summary["external_google_evidence"].get("issues", []),
        "lighthouse_reports": summary["lighthouse"]["checked_reports"],
        "minimum_performance": summary["lighthouse"]["minimum_performance"],
    }, indent=2))
    if summary["status"] != "pass":
        raise SystemExit(1)


if __name__ == "__main__":
    main()
