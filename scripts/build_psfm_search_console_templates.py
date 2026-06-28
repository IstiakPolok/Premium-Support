import csv
import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE, first_existing_dated_path

ROOT = Path(__file__).resolve().parents[1]
SEO_DIR = ROOT / "storage" / "app" / "seo"
RANKING_DIR = SEO_DIR / "ranking"
OUT_DIR = SEO_DIR / "goal-evidence"

TRACKER_PATH = first_existing_dated_path(RANKING_DIR, "psfm-keyword-ranking-tracker-template-{date}.csv")
QUERY_TEMPLATE = RANKING_DIR / f"search-console-query-export-template-{EVIDENCE_DATE}.csv"
PAGE_TEMPLATE = RANKING_DIR / f"search-console-page-export-template-{EVIDENCE_DATE}.csv"
REPORT_PATH = OUT_DIR / f"psfm-search-console-template-report-{EVIDENCE_DATE}.json"


def read_tracker():
    with TRACKER_PATH.open("r", encoding="utf-8-sig", newline="") as handle:
        return list(csv.DictReader(handle))


def write_csv(path, fieldnames, rows):
    with path.open("w", encoding="utf-8", newline="") as handle:
        writer = csv.DictWriter(handle, fieldnames=fieldnames)
        writer.writeheader()
        writer.writerows(rows)


def main():
    RANKING_DIR.mkdir(parents=True, exist_ok=True)
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    tracker_rows = read_tracker()
    high_rows = [row for row in tracker_rows if row.get("priority") == "High"]

    query_rows = [
        {
            "Query": row.get("keyword", ""),
            "Clicks": "",
            "Impressions": "",
            "CTR": "",
            "Position": "",
            "PSFM language": row.get("language", ""),
            "PSFM canonical_url": row.get("canonical_url", ""),
            "PSFM note": "Paste real Search Console values only; leave blank if not exported by Google.",
        }
        for row in high_rows
    ]

    seen_pages = set()
    page_rows = []
    for row in high_rows:
        canonical = row.get("canonical_url", "")
        if canonical in seen_pages:
            continue
        seen_pages.add(canonical)
        page_rows.append({
            "Page": canonical,
            "Clicks": "",
            "Impressions": "",
            "CTR": "",
            "Position": "",
            "PSFM language examples": ", ".join(sorted({
                item.get("language", "")
                for item in high_rows
                if item.get("canonical_url") == canonical and item.get("language")
            })),
            "PSFM matching keywords": " | ".join([
                item.get("keyword", "")
                for item in high_rows
                if item.get("canonical_url") == canonical
            ]),
            "PSFM note": "Paste real Search Console page export values only.",
        })

    write_csv(
        QUERY_TEMPLATE,
        ["Query", "Clicks", "Impressions", "CTR", "Position", "PSFM language", "PSFM canonical_url", "PSFM note"],
        query_rows,
    )
    write_csv(
        PAGE_TEMPLATE,
        ["Page", "Clicks", "Impressions", "CTR", "Position", "PSFM language examples", "PSFM matching keywords", "PSFM note"],
        page_rows,
    )

    report = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "tracker": str(TRACKER_PATH.relative_to(ROOT)).replace("\\", "/"),
        "query_template": str(QUERY_TEMPLATE.relative_to(ROOT)).replace("\\", "/"),
        "page_template": str(PAGE_TEMPLATE.relative_to(ROOT)).replace("\\", "/"),
        "high_priority_rows": len(high_rows),
        "query_template_rows": len(query_rows),
        "page_template_rows": len(page_rows),
        "safety_note": "Template files are not importer inputs. Rename/copy reviewed real Google exports to search-console-query-export-latest.csv and search-console-page-export-latest.csv only after adding real Search Console values.",
    }
    REPORT_PATH.write_text(json.dumps(report, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "output": str(REPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "query_template": report["query_template"],
        "page_template": report["page_template"],
        "query_template_rows": len(query_rows),
        "page_template_rows": len(page_rows),
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
