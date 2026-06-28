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
QUERY_EXPORT = RANKING_DIR / "search-console-query-export-latest.csv"
PAGE_EXPORT = RANKING_DIR / "search-console-page-export-latest.csv"
REPORT_PATH = OUT_DIR / f"psfm-search-console-import-report-{EVIDENCE_DATE}.json"


def normalize_key(value):
    return (value or "").strip().lower().replace(" ", "_")


def normalize_url(value):
    value = (value or "").strip()
    if not value:
        return ""
    return value[:-1] if value.endswith("/") and value != "https://www.premium-sa.com/" else value


def normalize_query(value):
    return " ".join((value or "").strip().lower().split())


def parse_number(value):
    value = (value or "").strip().replace("%", "").replace(",", "")
    if value == "":
        return ""
    try:
        parsed = float(value)
    except ValueError:
        return ""
    if parsed.is_integer():
        return str(int(parsed))
    return f"{parsed:.2f}".rstrip("0").rstrip(".")


def read_csv(path):
    if not path.exists():
        return [], []
    with path.open("r", encoding="utf-8-sig", newline="") as handle:
        reader = csv.DictReader(handle)
        return list(reader), reader.fieldnames or []


def get_value(row, candidates):
    normalized = {normalize_key(key): value for key, value in row.items()}
    for candidate in candidates:
        key = normalize_key(candidate)
        if key in normalized:
            return normalized[key]
    return ""


def query_export_lookup():
    rows, columns = read_csv(QUERY_EXPORT)
    lookup = {}
    for row in rows:
        query = normalize_query(get_value(row, ["query", "top queries", "queries"]))
        if not query:
            continue
        lookup[query] = {
            "clicks": parse_number(get_value(row, ["clicks"])),
            "impressions": parse_number(get_value(row, ["impressions"])),
            "ctr": parse_number(get_value(row, ["ctr"])),
            "position": parse_number(get_value(row, ["position", "average position"])),
        }
    return lookup, columns, len(rows)


def page_export_lookup():
    rows, columns = read_csv(PAGE_EXPORT)
    lookup = {}
    for row in rows:
        page = normalize_url(get_value(row, ["page", "top pages", "pages"]))
        if not page:
            continue
        lookup[page] = {
            "clicks": parse_number(get_value(row, ["clicks"])),
            "impressions": parse_number(get_value(row, ["impressions"])),
            "ctr": parse_number(get_value(row, ["ctr"])),
            "position": parse_number(get_value(row, ["position", "average position"])),
        }
    return lookup, columns, len(rows)


def merge_note(existing, addition):
    existing = (existing or "").strip()
    if not addition:
        return existing
    if addition in existing:
        return existing
    return f"{existing}; {addition}" if existing else addition


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    tracker_rows, tracker_columns = read_csv(TRACKER_PATH)
    query_lookup, query_columns, query_count = query_export_lookup()
    page_lookup, page_columns, page_count = page_export_lookup()

    updated_rows = []
    query_matches = 0
    page_matches = 0

    for row in tracker_rows:
        keyword = normalize_query(row.get("keyword"))
        canonical = normalize_url(row.get("canonical_url"))
        matched_sources = []

        query_data = query_lookup.get(keyword)
        if query_data:
            row["search_console_clicks_7d"] = query_data["clicks"]
            row["search_console_impressions_7d"] = query_data["impressions"]
            row["search_console_ctr_7d"] = query_data["ctr"]
            row["search_console_average_position_7d"] = query_data["position"]
            matched_sources.append("query")
            query_matches += 1

        page_data = page_lookup.get(canonical)
        if page_data:
            if not row.get("search_console_clicks_7d"):
                row["search_console_clicks_7d"] = page_data["clicks"]
            if not row.get("search_console_impressions_7d"):
                row["search_console_impressions_7d"] = page_data["impressions"]
            if not row.get("search_console_ctr_7d"):
                row["search_console_ctr_7d"] = page_data["ctr"]
            if not row.get("search_console_average_position_7d"):
                row["search_console_average_position_7d"] = page_data["position"]
            matched_sources.append("page")
            page_matches += 1

        if matched_sources:
            row["notes"] = merge_note(row.get("notes"), f"Search Console import matched by {'+'.join(matched_sources)} on {EVIDENCE_DATE}")

        updated_rows.append(row)

    should_write_tracker = tracker_rows and tracker_columns and (query_matches + page_matches) > 0

    if should_write_tracker:
        backup_path = TRACKER_PATH.with_suffix(f".before-search-console-import-{EVIDENCE_DATE}.csv")
        if not backup_path.exists():
            backup_path.write_text(TRACKER_PATH.read_text(encoding="utf-8-sig"), encoding="utf-8")
        with TRACKER_PATH.open("w", encoding="utf-8", newline="") as handle:
            writer = csv.DictWriter(handle, fieldnames=tracker_columns)
            writer.writeheader()
            writer.writerows(updated_rows)

    report = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "tracker": str(TRACKER_PATH.relative_to(ROOT)).replace("\\", "/"),
        "query_export": {
            "path": str(QUERY_EXPORT.relative_to(ROOT)).replace("\\", "/"),
            "exists": QUERY_EXPORT.exists(),
            "rows": query_count,
            "columns": query_columns,
            "matches": query_matches,
        },
        "page_export": {
            "path": str(PAGE_EXPORT.relative_to(ROOT)).replace("\\", "/"),
            "exists": PAGE_EXPORT.exists(),
            "rows": page_count,
            "columns": page_columns,
            "matches": page_matches,
        },
        "updated_tracker_rows": query_matches + page_matches,
        "tracker_written": bool(should_write_tracker),
        "backup_path": str(TRACKER_PATH.with_suffix(f".before-search-console-import-{EVIDENCE_DATE}.csv").relative_to(ROOT)).replace("\\", "/"),
    }
    REPORT_PATH.write_text(json.dumps(report, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "output": str(REPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "query_matches": query_matches,
        "page_matches": page_matches,
        "updated_tracker_rows": query_matches + page_matches,
    }, indent=2))


if __name__ == "__main__":
    main()
