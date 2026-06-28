import json
from datetime import datetime, timezone
from pathlib import Path
from psfm_evidence_dates import dated_path


ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"
PERFORMANCE_DIR = ROOT / "storage" / "app" / "seo" / "performance"
OUT_PATH = dated_path(OUT_DIR, "psfm-chrome-search-console-evidence-{date}.json")
CWV_EXPORT_PATH = PERFORMANCE_DIR / "search-console-core-web-vitals-latest.json"


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    PERFORMANCE_DIR.mkdir(parents=True, exist_ok=True)
    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass",
        "source": "Read-only Google Search Console visible-page verification from Chrome",
        "property": "sc-domain:premium-sa.com",
        "policy": {
            "read_only": True,
            "exports_downloaded": False,
            "settings_changed": False,
            "sensitive_account_data_stored": False,
        },
        "performance": {
            "report_url": "https://search.google.com/search-console/performance/search-analytics?resource_id=sc-domain:premium-sa.com",
            "last_update_label": "3 hours ago",
            "date_range_label": "3 months",
            "total_clicks": 960,
            "total_impressions_label": "31.1K",
            "average_ctr_label": "3.1%",
            "average_position": 11.0,
            "top_queries": [
                {"query": "premium support facility management ltd", "language": "en", "clicks": 103, "impressions": 169, "position": 1.2},
                {"query": "psfm", "language": "en", "clicks": 66, "impressions": 439, "position": 5.8},
                {"query": "facility management companies in saudi arabia", "language": "en", "clicks": 19, "impressions": 262, "position": 4.8},
                {
                    "query": "premium support facility management ltd. شركة بريميوم سبورت فسيليتي منيجمنت المحدودة",
                    "language": "ar",
                    "clicks": 14,
                    "impressions": 60,
                    "position": 1.4,
                },
                {"query": "facility management companies in jeddah", "language": "en", "clicks": 12, "impressions": 223, "position": 2.3},
                {"query": "facility management company in saudi arabia", "language": "en", "clicks": 11, "impressions": 178, "position": 6.9},
                {"query": "top facility management companies in saudi arabia", "language": "en", "clicks": 6, "impressions": 140, "position": 5.0},
                {"query": "facility management saudi arabia", "language": "en", "clicks": 5, "impressions": 84, "position": 17.6},
                {"query": "premium s.a.", "language": "en", "clicks": 5, "impressions": 40, "position": 3.6},
                {"query": "top 10 facility management companies in saudi arabia", "language": "en", "clicks": 4, "impressions": 99, "position": 5.1},
            ],
        },
        "core_web_vitals": {
            "report_url": "https://search.google.com/search-console/core-web-vitals/summary?resource_id=sc-domain:premium-sa.com",
            "source": "Chrome UX report",
            "last_update_label": "6/14/26",
            "mobile": {
                "poor_urls": 58,
                "needs_improvement_urls": 0,
                "good_urls": 0,
                "issues": [
                    {"severity": "Poor", "issue": "LCP issue: longer than 4s (mobile)", "validation": "Failed", "urls": 58},
                    {"severity": "Need improvement", "issue": "INP issue: longer than 200ms (mobile)", "validation": "Not Started", "urls": 58},
                ],
                "lcp_url_groups": [
                    {"example_url": "https://www.premium-sa.com/", "group_population": 46, "group_lcp": "4.4s"},
                    {"example_url": "https://www.premium-sa.com/service/manpower-supply-services", "group_population": 12, "group_lcp": "4.3s"},
                ],
            },
            "desktop": {
                "poor_urls": 0,
                "needs_improvement_urls": 0,
                "good_urls": 58,
            },
            "desktop_visible_in_overview": True,
        },
        "ranking_evidence_summary": {
            "has_top_10_en": True,
            "has_top_10_ar": True,
            "top_10_query_count": 9,
            "note": "Arabic evidence is a bilingual branded query visible in the top queries report. Non-brand Arabic service-query proof still requires query export or deeper filtered Search Console review.",
        },
        "limitations": [
            "This is read-only visible-page evidence, not a downloaded Search Console CSV export.",
            "The Core Web Vitals evidence currently contradicts completion for mobile field data.",
            "The report does not guarantee future rankings; it records current visible Search Console data.",
        ],
    }
    OUT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    cwv_payload = {
        "mobile_status": "Poor",
        "desktop_status": "Good",
        "mobile_good_urls": payload["core_web_vitals"]["mobile"]["good_urls"],
        "desktop_good_urls": payload["core_web_vitals"]["desktop"]["good_urls"],
        "mobile_poor_urls": payload["core_web_vitals"]["mobile"]["poor_urls"],
        "desktop_poor_urls": payload["core_web_vitals"]["desktop"]["poor_urls"],
        "mobile_needs_improvement_urls": payload["core_web_vitals"]["mobile"]["needs_improvement_urls"],
        "desktop_needs_improvement_urls": payload["core_web_vitals"]["desktop"]["needs_improvement_urls"],
        "source": "Google Search Console visible Core Web Vitals overview via Chrome",
        "source_report_url": "https://search.google.com/search-console/core-web-vitals?resource_id=sc-domain:premium-sa.com",
        "source_last_update_label": payload["core_web_vitals"]["last_update_label"],
        "exported_at": payload["generated_at"],
        "notes": "Current field evidence. This intentionally does not pass completion while mobile remains Poor in Google Search Console.",
    }
    CWV_EXPORT_PATH.write_text(json.dumps(cwv_payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": str(OUT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "core_web_vitals_export": str(CWV_EXPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "top_10_en": payload["ranking_evidence_summary"]["has_top_10_en"],
        "top_10_ar": payload["ranking_evidence_summary"]["has_top_10_ar"],
        "mobile_poor_urls": payload["core_web_vitals"]["mobile"]["poor_urls"],
        "desktop_good_urls": payload["core_web_vitals"]["desktop"]["good_urls"],
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
