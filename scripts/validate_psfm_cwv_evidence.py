import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
SEO_DIR = ROOT / "storage" / "app" / "seo"
PERFORMANCE_DIR = SEO_DIR / "performance"
OUT_DIR = SEO_DIR / "goal-evidence"

CWV_PATH = PERFORMANCE_DIR / "search-console-core-web-vitals-latest.json"
REPORT_PATH = OUT_DIR / f"psfm-cwv-evidence-validation-{EVIDENCE_DATE}.json"


def read_json(path):
    with path.open("r", encoding="utf-8") as handle:
        return json.load(handle)


def int_value(data, *keys):
    for key in keys:
        value = data.get(key)
        if value is None or value == "":
            continue
        try:
            return int(value)
        except (TypeError, ValueError):
            return None
    return None


def status_value(data, *keys):
    for key in keys:
        value = data.get(key)
        if value:
            return str(value).strip()
    return ""


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    issues = []
    data = {}

    if not CWV_PATH.exists():
        issues.append(f"Missing Core Web Vitals evidence file: {CWV_PATH.relative_to(ROOT).as_posix()}")
    else:
        try:
            data = read_json(CWV_PATH)
        except json.JSONDecodeError as exc:
            issues.append(f"Core Web Vitals evidence JSON is invalid: {exc}")
            data = {}

    mobile_status = status_value(data, "mobile_status", "mobile", "mobileStatus")
    desktop_status = status_value(data, "desktop_status", "desktop", "desktopStatus")
    mobile_good = int_value(data, "mobile_good_urls", "mobileGoodUrls")
    desktop_good = int_value(data, "desktop_good_urls", "desktopGoodUrls")
    mobile_poor = int_value(data, "mobile_poor_urls", "mobilePoorUrls")
    desktop_poor = int_value(data, "desktop_poor_urls", "desktopPoorUrls")
    mobile_needs = int_value(data, "mobile_needs_improvement_urls", "mobileNeedsImprovementUrls")
    desktop_needs = int_value(data, "desktop_needs_improvement_urls", "desktopNeedsImprovementUrls")
    source = status_value(data, "source")
    exported_at = status_value(data, "exported_at", "exportedAt")

    good_labels = {"good", "passed", "pass", "all good"}
    if CWV_PATH.exists() and data:
        if mobile_status.lower() not in good_labels:
            issues.append(f"Mobile CWV status is not Good: {mobile_status or 'missing'}")
        if desktop_status.lower() not in good_labels:
            issues.append(f"Desktop CWV status is not Good: {desktop_status or 'missing'}")
        if not mobile_good or mobile_good < 1:
            issues.append("Mobile good URL count must be at least 1.")
        if not desktop_good or desktop_good < 1:
            issues.append("Desktop good URL count must be at least 1.")
        if mobile_poor not in (0,):
            issues.append(f"Mobile poor URL count must be 0, found {mobile_poor}.")
        if desktop_poor not in (0,):
            issues.append(f"Desktop poor URL count must be 0, found {desktop_poor}.")
        if mobile_needs not in (0,):
            issues.append(f"Mobile needs-improvement URL count must be 0, found {mobile_needs}.")
        if desktop_needs not in (0,):
            issues.append(f"Desktop needs-improvement URL count must be 0, found {desktop_needs}.")
        if not source:
            issues.append("Core Web Vitals evidence source is missing.")
        if not exported_at:
            issues.append("Core Web Vitals evidence exported_at date is missing.")

    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "pass" if not issues else "needs_inputs",
        "input": str(CWV_PATH.relative_to(ROOT)).replace("\\", "/"),
        "exists": CWV_PATH.exists(),
        "mobile_status": mobile_status or None,
        "desktop_status": desktop_status or None,
        "mobile_good_urls": mobile_good,
        "desktop_good_urls": desktop_good,
        "mobile_poor_urls": mobile_poor,
        "desktop_poor_urls": desktop_poor,
        "mobile_needs_improvement_urls": mobile_needs,
        "desktop_needs_improvement_urls": desktop_needs,
        "source": source or None,
        "exported_at": exported_at or None,
        "issues": issues,
    }
    REPORT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": str(REPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "issues": issues,
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
