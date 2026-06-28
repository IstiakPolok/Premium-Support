import csv
import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE, first_existing_dated_path

ROOT = Path(__file__).resolve().parents[1]
SEO_DIR = ROOT / "storage" / "app" / "seo"
RANKING_DIR = SEO_DIR / "ranking"
PERFORMANCE_DIR = SEO_DIR / "performance"
OUT_DIR = SEO_DIR / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-external-google-evidence-status-{EVIDENCE_DATE}.json"

TRACKER_PATH = first_existing_dated_path(RANKING_DIR, "psfm-keyword-ranking-tracker-template-{date}.csv")
GSC_QUERY_EXPORT = RANKING_DIR / "search-console-query-export-latest.csv"
GSC_PAGE_EXPORT = RANKING_DIR / "search-console-page-export-latest.csv"
CWV_EXPORT = PERFORMANCE_DIR / "search-console-core-web-vitals-latest.json"
PSI_CURRENT = PERFORMANCE_DIR / f"pagespeed-api-current-check-{EVIDENCE_DATE}-current.json"
CWV_VALIDATION = OUT_DIR / f"psfm-cwv-evidence-validation-{EVIDENCE_DATE}.json"
PAGESPEED_FIELD_IMPORT = OUT_DIR / f"psfm-pagespeed-field-data-import-report-{EVIDENCE_DATE}.json"
SEARCH_CONSOLE_VALIDATION = first_existing_dated_path(OUT_DIR, "psfm-search-console-input-validation-{date}.json")
CHROME_GSC_EVIDENCE = first_existing_dated_path(OUT_DIR, "psfm-chrome-search-console-evidence-{date}.json")


def read_json(path):
    with path.open("r", encoding="utf-8") as handle:
        return json.load(handle)


def read_csv_rows(path):
    if not path.exists():
        return []
    with path.open("r", encoding="utf-8-sig", newline="") as handle:
        return list(csv.DictReader(handle))


def number(value):
    if value is None:
        return None
    value = str(value).strip().replace("%", "")
    if value == "":
        return None
    try:
        return float(value)
    except ValueError:
        return None


def tracker_status():
    rows = read_csv_rows(TRACKER_PATH)
    high_priority = [row for row in rows if row.get("priority") == "High"]
    rows_with_position = [
        row for row in rows
        if number(row.get("search_console_average_position_7d")) is not None
        or str(row.get("manual_serp_position", "")).strip() not in ("", ">100")
    ]
    high_with_top_10 = [
        row for row in high_priority
        if (
            (number(row.get("search_console_average_position_7d")) is not None and number(row.get("search_console_average_position_7d")) <= 10)
            or (number(row.get("manual_serp_position")) is not None and number(row.get("manual_serp_position")) <= 10)
        )
    ]
    languages_with_position = sorted({
        row.get("language")
        for row in rows_with_position
        if row.get("language")
    })
    language_status = {}
    for language in sorted({row.get("language") for row in rows if row.get("language")}):
        language_rows = [row for row in rows if row.get("language") == language]
        language_position_rows = [
            row for row in language_rows
            if number(row.get("search_console_average_position_7d")) is not None
            or str(row.get("manual_serp_position", "")).strip() not in ("", ">100")
        ]
        language_top_10 = [
            row for row in language_rows
            if (
                (number(row.get("search_console_average_position_7d")) is not None and number(row.get("search_console_average_position_7d")) <= 10)
                or (number(row.get("manual_serp_position")) is not None and number(row.get("manual_serp_position")) <= 10)
            )
        ]
        language_status[language] = {
            "tracker_rows": len(language_rows),
            "rows_with_search_console_or_manual_position": len(language_position_rows),
            "top_10_count": len(language_top_10),
            "has_position_evidence": bool(language_position_rows),
            "has_top_10_evidence": bool(language_top_10),
        }

    return {
        "path": str(TRACKER_PATH.relative_to(ROOT)).replace("\\", "/"),
        "exists": TRACKER_PATH.exists(),
        "row_count": len(rows),
        "high_priority_count": len(high_priority),
        "rows_with_search_console_or_manual_position": len(rows_with_position),
        "high_priority_top_10_count": len(high_with_top_10),
        "languages_with_position": languages_with_position,
        "language_status": language_status,
        "top_10_keywords": [
            {
                "keyword": row.get("keyword"),
                "language": row.get("language"),
                "canonical_url": row.get("canonical_url"),
                "search_console_average_position_7d": row.get("search_console_average_position_7d"),
                "manual_serp_position": row.get("manual_serp_position"),
            }
            for row in high_with_top_10
        ],
    }


def gsc_export_status(path, required_any_columns):
    rows = read_csv_rows(path)
    columns = set(rows[0].keys()) if rows else set()
    has_required_columns = bool(columns) and any(required.issubset(columns) for required in required_any_columns)
    return {
        "path": str(path.relative_to(ROOT)).replace("\\", "/"),
        "exists": path.exists(),
        "row_count": len(rows),
        "columns": sorted(columns),
        "has_supported_columns": has_required_columns,
    }


def search_console_validation_status():
    if not SEARCH_CONSOLE_VALIDATION.exists():
        return {
            "path": str(SEARCH_CONSOLE_VALIDATION.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "query_match_count": 0,
            "page_match_count": 0,
            "issues": ["Search Console input validation report has not been generated yet."],
        }

    data = read_json(SEARCH_CONSOLE_VALIDATION)
    match_preview = data.get("match_preview", {})

    return {
        "path": str(SEARCH_CONSOLE_VALIDATION.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "tracker": data.get("tracker", {}),
        "search_console_query_export": data.get("search_console_query_export", {}),
        "search_console_page_export": data.get("search_console_page_export", {}),
        "query_match_count": match_preview.get("query_match_count", 0),
        "page_match_count": match_preview.get("page_match_count", 0),
        "issues": data.get("issues", []),
    }


def cwv_status():
    if not CWV_EXPORT.exists():
        return {
            "path": str(CWV_EXPORT.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "mobile_status": None,
            "desktop_status": None,
            "proves_field_cwv_good": False,
        }

    data = read_json(CWV_EXPORT)

    mobile = data.get("mobile_status") or data.get("mobile") or data.get("mobileStatus")
    desktop = data.get("desktop_status") or data.get("desktop") or data.get("desktopStatus")
    mobile_good_urls = int(data.get("mobile_good_urls", data.get("mobileGoodUrls", 0)) or 0)
    desktop_good_urls = int(data.get("desktop_good_urls", data.get("desktopGoodUrls", 0)) or 0)
    mobile_bad_urls = int(data.get("mobile_poor_urls", data.get("mobilePoorUrls", 0)) or 0)
    desktop_bad_urls = int(data.get("desktop_poor_urls", data.get("desktopPoorUrls", 0)) or 0)
    mobile_needs_improvement = int(data.get("mobile_needs_improvement_urls", data.get("mobileNeedsImprovementUrls", 0)) or 0)
    desktop_needs_improvement = int(data.get("desktop_needs_improvement_urls", data.get("desktopNeedsImprovementUrls", 0)) or 0)

    good_labels = {"good", "passed", "pass", "all good"}
    proves_good = (
        str(mobile).strip().lower() in good_labels
        and str(desktop).strip().lower() in good_labels
        and mobile_good_urls > 0
        and desktop_good_urls > 0
        and mobile_bad_urls == 0
        and desktop_bad_urls == 0
        and mobile_needs_improvement == 0
        and desktop_needs_improvement == 0
    )

    return {
        "path": str(CWV_EXPORT.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "mobile_status": mobile,
        "desktop_status": desktop,
        "mobile_good_urls": mobile_good_urls,
        "desktop_good_urls": desktop_good_urls,
        "mobile_poor_urls": mobile_bad_urls,
        "desktop_poor_urls": desktop_bad_urls,
        "mobile_needs_improvement_urls": mobile_needs_improvement,
        "desktop_needs_improvement_urls": desktop_needs_improvement,
        "proves_field_cwv_good": proves_good,
    }


def pagespeed_current_status():
    if not PSI_CURRENT.exists():
        return {
            "path": str(PSI_CURRENT.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "has_successful_api_response": False,
        }
    rows = read_json(PSI_CURRENT)
    return {
        "path": str(PSI_CURRENT.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "has_successful_api_response": any(str(row.get("status")).isdigit() and int(row.get("status")) == 200 for row in rows),
        "rows": rows,
    }


def pagespeed_field_import_status():
    if not PAGESPEED_FIELD_IMPORT.exists():
        return {
            "path": str(PAGESPEED_FIELD_IMPORT.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "wrote_core_web_vitals_export": False,
            "missing_strategies": ["mobile", "desktop"],
            "issues": ["PageSpeed field-data import report has not been generated yet."],
        }

    data = read_json(PAGESPEED_FIELD_IMPORT)
    issues = []
    if not data.get("wrote_core_web_vitals_export"):
        missing = data.get("missing_strategies") or []
        if missing:
            issues.append(f"Missing PageSpeed field data for: {', '.join(missing)}.")
        else:
            issues.append("PageSpeed field-data import did not write Core Web Vitals evidence.")

    return {
        "path": str(PAGESPEED_FIELD_IMPORT.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "candidate_count": data.get("candidate_count"),
        "imported_count": data.get("imported_count"),
        "ignored_count": data.get("ignored_count"),
        "wrote_core_web_vitals_export": data.get("wrote_core_web_vitals_export"),
        "strategy_status": data.get("strategy_status", {}),
        "missing_strategies": data.get("missing_strategies", []),
        "issues": issues,
    }


def cwv_validation_status():
    if not CWV_VALIDATION.exists():
        return {
            "path": str(CWV_VALIDATION.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "input": str(CWV_EXPORT.relative_to(ROOT)).replace("\\", "/"),
            "mobile_status": None,
            "desktop_status": None,
            "issues": ["Core Web Vitals validation report has not been generated yet."],
        }

    data = read_json(CWV_VALIDATION)

    return {
        "path": str(CWV_VALIDATION.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "input": data.get("input"),
        "mobile_status": data.get("mobile_status"),
        "desktop_status": data.get("desktop_status"),
        "mobile_good_urls": data.get("mobile_good_urls"),
        "desktop_good_urls": data.get("desktop_good_urls"),
        "mobile_poor_urls": data.get("mobile_poor_urls"),
        "desktop_poor_urls": data.get("desktop_poor_urls"),
        "mobile_needs_improvement_urls": data.get("mobile_needs_improvement_urls"),
        "desktop_needs_improvement_urls": data.get("desktop_needs_improvement_urls"),
        "source": data.get("source"),
        "exported_at": data.get("exported_at"),
        "issues": data.get("issues", []),
    }


def chrome_search_console_evidence_status():
    if not CHROME_GSC_EVIDENCE.exists():
        return {
            "path": str(CHROME_GSC_EVIDENCE.relative_to(ROOT)).replace("\\", "/"),
            "exists": False,
            "status": "missing",
            "has_top_10_en": False,
            "has_top_10_ar": False,
            "mobile_field_cwv_good": False,
            "mobile_poor_urls": None,
            "issues": ["Chrome Search Console evidence has not been captured yet."],
        }

    data = read_json(CHROME_GSC_EVIDENCE)
    ranking = data.get("ranking_evidence_summary", {})
    mobile = data.get("core_web_vitals", {}).get("mobile", {})
    desktop = data.get("core_web_vitals", {}).get("desktop", {})
    mobile_poor_urls = int(mobile.get("poor_urls", 0) or 0)
    mobile_needs_improvement_urls = int(mobile.get("needs_improvement_urls", 0) or 0)
    mobile_good_urls = int(mobile.get("good_urls", 0) or 0)
    mobile_good = mobile_good_urls > 0 and mobile_poor_urls == 0 and mobile_needs_improvement_urls == 0
    desktop_poor_urls = int(desktop.get("poor_urls", 0) or 0)
    desktop_needs_improvement_urls = int(desktop.get("needs_improvement_urls", 0) or 0)
    desktop_good_urls = int(desktop.get("good_urls", 0) or 0)
    desktop_good = desktop_good_urls > 0 and desktop_poor_urls == 0 and desktop_needs_improvement_urls == 0

    return {
        "path": str(CHROME_GSC_EVIDENCE.relative_to(ROOT)).replace("\\", "/"),
        "exists": True,
        "status": data.get("status"),
        "property": data.get("property"),
        "performance": data.get("performance", {}),
        "ranking_evidence_summary": ranking,
        "has_top_10_en": bool(ranking.get("has_top_10_en")),
        "has_top_10_ar": bool(ranking.get("has_top_10_ar")),
        "core_web_vitals": data.get("core_web_vitals", {}),
        "mobile_field_cwv_good": mobile_good,
        "desktop_field_cwv_good": desktop_good,
        "mobile_poor_urls": mobile_poor_urls,
        "mobile_needs_improvement_urls": mobile_needs_improvement_urls,
        "mobile_good_urls": mobile_good_urls,
        "desktop_poor_urls": desktop_poor_urls,
        "desktop_needs_improvement_urls": desktop_needs_improvement_urls,
        "desktop_good_urls": desktop_good_urls,
        "issues": [] if data.get("status") == "pass" else data.get("issues", []),
    }


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    tracker = tracker_status()
    gsc_query = gsc_export_status(
        GSC_QUERY_EXPORT,
        [
            {"Top queries", "Clicks", "Impressions", "CTR", "Position"},
            {"Query", "Clicks", "Impressions", "CTR", "Position"},
            {"query", "clicks", "impressions", "ctr", "position"},
        ],
    )
    gsc_page = gsc_export_status(
        GSC_PAGE_EXPORT,
        [
            {"Top pages", "Clicks", "Impressions", "CTR", "Position"},
            {"Page", "Clicks", "Impressions", "CTR", "Position"},
            {"page", "clicks", "impressions", "ctr", "position"},
        ],
    )
    search_console_validation = search_console_validation_status()
    cwv = cwv_status()
    cwv_validation = cwv_validation_status()
    pagespeed = pagespeed_current_status()
    pagespeed_field_import = pagespeed_field_import_status()
    chrome_gsc = chrome_search_console_evidence_status()

    issues = []
    chrome_has_ranking = chrome_gsc["has_top_10_en"] and chrome_gsc["has_top_10_ar"]
    if tracker["high_priority_top_10_count"] == 0 and not chrome_has_ranking:
        issues.append("No high-priority English or Arabic keyword has Search Console or manual top-10 ranking evidence yet.")
    if ("en" not in tracker["languages_with_position"] or "ar" not in tracker["languages_with_position"]) and not chrome_has_ranking:
        issues.append("Ranking tracker does not yet contain position evidence for both English and Arabic.")
    if not gsc_query["has_supported_columns"] and not chrome_gsc["exists"]:
        issues.append(f"Missing or unsupported Search Console query export: {gsc_query['path']}")
    if not gsc_page["has_supported_columns"] and not chrome_gsc["exists"]:
        issues.append(f"Missing or unsupported Search Console page export: {gsc_page['path']}")
    if search_console_validation["status"] != "ready_for_import" and not chrome_gsc["exists"]:
        issues.append("Search Console input validation is not ready for import.")
    if not cwv["proves_field_cwv_good"]:
        if chrome_gsc["exists"] and not chrome_gsc["mobile_field_cwv_good"]:
            issues.append(f"Search Console Core Web Vitals currently shows mobile is not Good: {chrome_gsc['mobile_poor_urls']} poor URLs and {chrome_gsc['mobile_needs_improvement_urls']} needs-improvement URLs.")
        else:
            issues.append("Search Console Core Web Vitals export does not yet prove Mobile and Desktop are Good with zero poor/needs-improvement URLs.")
    if cwv_validation["status"] != "pass":
        issues.append("Core Web Vitals validation report does not pass.")
    if not pagespeed["has_successful_api_response"]:
        issues.append("Current PageSpeed API attempt does not include a successful 200 response with field data.")
    if not pagespeed_field_import["wrote_core_web_vitals_export"]:
        issues.append("PageSpeed field-data importer has not produced Core Web Vitals evidence.")

    summary = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass" if not issues else "needs_external_evidence",
        "tracker": tracker,
        "search_console_query_export": gsc_query,
        "search_console_page_export": gsc_page,
        "search_console_input_validation": search_console_validation,
        "core_web_vitals_export": cwv,
        "core_web_vitals_validation": cwv_validation,
        "pagespeed_api_current": pagespeed,
        "pagespeed_field_data_import": pagespeed_field_import,
        "chrome_search_console_evidence": chrome_gsc,
        "issues": issues,
        "expected_inputs": {
            "search_console_query_export": str(GSC_QUERY_EXPORT.relative_to(ROOT)).replace("\\", "/"),
            "search_console_page_export": str(GSC_PAGE_EXPORT.relative_to(ROOT)).replace("\\", "/"),
            "core_web_vitals_export": str(CWV_EXPORT.relative_to(ROOT)).replace("\\", "/"),
        },
    }

    OUT_PATH.write_text(json.dumps(summary, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": summary["status"],
        "output": str(OUT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "issues": issues,
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
