import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
SEO_DIR = ROOT / "storage" / "app" / "seo"
PERFORMANCE_DIR = SEO_DIR / "performance"
OUT_DIR = SEO_DIR / "goal-evidence"

TEMPLATE_PATH = PERFORMANCE_DIR / f"search-console-core-web-vitals-template-{EVIDENCE_DATE}.json"
REPORT_PATH = OUT_DIR / f"psfm-cwv-evidence-template-report-{EVIDENCE_DATE}.json"


def main():
    PERFORMANCE_DIR.mkdir(parents=True, exist_ok=True)
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    template = {
        "mobile_status": "",
        "desktop_status": "",
        "mobile_good_urls": 0,
        "desktop_good_urls": 0,
        "mobile_poor_urls": 0,
        "desktop_poor_urls": 0,
        "mobile_needs_improvement_urls": 0,
        "desktop_needs_improvement_urls": 0,
        "source": "Google Search Console > Experience > Core Web Vitals",
        "exported_at": "YYYY-MM-DD",
        "notes": "Fill only from real Google Search Console Core Web Vitals field data. Do not use Lighthouse lab scores here.",
    }
    TEMPLATE_PATH.write_text(json.dumps(template, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    report = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "template": str(TEMPLATE_PATH.relative_to(ROOT)).replace("\\", "/"),
        "real_input_path": "storage/app/seo/performance/search-console-core-web-vitals-latest.json",
        "safety_note": "Template is not proof. Save reviewed Google field data to the real input path only after confirming Mobile and Desktop status in Google Search Console or PageSpeed API field data.",
    }
    REPORT_PATH.write_text(json.dumps(report, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "output": str(REPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "template": report["template"],
        "real_input_path": report["real_input_path"],
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
