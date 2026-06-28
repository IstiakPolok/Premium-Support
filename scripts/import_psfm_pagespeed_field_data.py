import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
SEO_DIR = ROOT / "storage" / "app" / "seo"
PERFORMANCE_DIR = SEO_DIR / "performance"
OUT_DIR = SEO_DIR / "goal-evidence"

CWV_EXPORT = PERFORMANCE_DIR / "search-console-core-web-vitals-latest.json"
REPORT_PATH = OUT_DIR / f"psfm-pagespeed-field-data-import-report-{EVIDENCE_DATE}.json"


def read_json(path):
    with path.open("r", encoding="utf-8") as handle:
        return json.load(handle)


def field_category(payload):
    for key in ("loadingExperience", "originLoadingExperience"):
        data = payload.get(key)
        if isinstance(data, dict) and data.get("overall_category"):
            return data.get("overall_category"), key
    return None, None


def strategy_from_payload(path, payload):
    config = payload.get("lighthouseResult", {}).get("configSettings", {})
    form_factor = config.get("formFactor") or config.get("emulatedFormFactor")
    if form_factor:
        return str(form_factor).lower()
    name = path.name.lower()
    if "mobile" in name:
        return "mobile"
    if "desktop" in name:
        return "desktop"
    return "unknown"


def good_url_count(payload):
    category, _ = field_category(payload)
    return 1 if category == "FAST" else 0


def poor_url_count(payload):
    category, _ = field_category(payload)
    return 1 if category == "SLOW" else 0


def needs_improvement_count(payload):
    category, _ = field_category(payload)
    return 1 if category == "AVERAGE" else 0


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    candidates = sorted(PERFORMANCE_DIR.glob("pagespeed-api-*.json"))
    imported = []
    ignored = []
    by_strategy = {}

    for path in candidates:
        try:
            payload = read_json(path)
        except json.JSONDecodeError as exc:
            ignored.append({"path": str(path.relative_to(ROOT)).replace("\\", "/"), "reason": f"invalid json: {exc}"})
            continue

        if isinstance(payload, list):
            ignored.append({"path": str(path.relative_to(ROOT)).replace("\\", "/"), "reason": "summary list, not a PageSpeed API response"})
            continue

        category, source = field_category(payload)
        strategy = strategy_from_payload(path, payload)
        if not category:
            ignored.append({"path": str(path.relative_to(ROOT)).replace("\\", "/"), "reason": "no PageSpeed field category"})
            continue

        row = {
            "path": str(path.relative_to(ROOT)).replace("\\", "/"),
            "strategy": strategy,
            "field_category": category,
            "source": source,
            "final_url": payload.get("lighthouseResult", {}).get("finalDisplayedUrl")
                or payload.get("lighthouseResult", {}).get("finalUrl")
                or payload.get("id"),
        }
        imported.append(row)
        by_strategy[strategy] = {
            "status": "Good" if category == "FAST" else ("Needs improvement" if category == "AVERAGE" else "Poor"),
            "good_urls": good_url_count(payload),
            "poor_urls": poor_url_count(payload),
            "needs_improvement_urls": needs_improvement_count(payload),
            "source_file": row["path"],
        }

    mobile = by_strategy.get("mobile", {})
    desktop = by_strategy.get("desktop", {})
    can_write = bool(mobile and desktop)
    missing_strategies = [
        strategy
        for strategy in ("mobile", "desktop")
        if strategy not in by_strategy
    ]
    strategy_status = {
        strategy: by_strategy.get(strategy, {
            "status": "missing",
            "good_urls": 0,
            "poor_urls": 0,
            "needs_improvement_urls": 0,
            "source_file": None,
        })
        for strategy in ("mobile", "desktop")
    }

    if can_write:
        cwv_payload = {
            "mobile_status": mobile.get("status"),
            "desktop_status": desktop.get("status"),
            "mobile_good_urls": mobile.get("good_urls", 0),
            "desktop_good_urls": desktop.get("good_urls", 0),
            "mobile_poor_urls": mobile.get("poor_urls", 0),
            "desktop_poor_urls": desktop.get("poor_urls", 0),
            "mobile_needs_improvement_urls": mobile.get("needs_improvement_urls", 0),
            "desktop_needs_improvement_urls": desktop.get("needs_improvement_urls", 0),
            "source": "Google PageSpeed Insights API field data",
            "source_files": {
                "mobile": mobile.get("source_file"),
                "desktop": desktop.get("source_file"),
            },
            "exported_at": datetime.now(timezone.utc).isoformat(),
        }
        CWV_EXPORT.write_text(json.dumps(cwv_payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    report = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "candidate_count": len(candidates),
        "imported_count": len(imported),
        "ignored_count": len(ignored),
        "status": "wrote_core_web_vitals_export" if can_write else "needs_pagespeed_field_data",
        "wrote_core_web_vitals_export": can_write,
        "core_web_vitals_export": str(CWV_EXPORT.relative_to(ROOT)).replace("\\", "/"),
        "strategy_status": strategy_status,
        "missing_strategies": missing_strategies,
        "requirements": [
            "A real PageSpeed API JSON response with loadingExperience or originLoadingExperience for mobile.",
            "A real PageSpeed API JSON response with loadingExperience or originLoadingExperience for desktop.",
        ],
        "imported": imported,
        "ignored": ignored,
    }
    REPORT_PATH.write_text(json.dumps(report, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": report["status"],
        "output": str(REPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "imported_count": len(imported),
        "missing_strategies": missing_strategies,
        "wrote_core_web_vitals_export": can_write,
    }, indent=2))


if __name__ == "__main__":
    main()
