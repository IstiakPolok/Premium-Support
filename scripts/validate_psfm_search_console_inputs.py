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
REPORT_PATH = OUT_DIR / f"psfm-search-console-input-validation-{EVIDENCE_DATE}.json"


def normalize_key(value):
    return (value or "").strip().lower().replace(" ", "_")


def normalize_query(value):
    return " ".join((value or "").strip().lower().split())


def normalize_url(value):
    value = (value or "").strip()
    if not value:
        return ""
    return value[:-1] if value.endswith("/") and value != "https://www.premium-sa.com/" else value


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


def number(value):
    value = (value or "").strip().replace("%", "").replace(",", "")
    if value == "":
        return None
    try:
        return float(value)
    except ValueError:
        return None


def duplicate_values(values):
    seen = set()
    duplicates = set()
    for value in values:
        if not value:
            continue
        if value in seen:
            duplicates.add(value)
        seen.add(value)
    return sorted(duplicates)


def export_status(path, kind):
    rows, columns = read_csv(path)
    if kind == "query":
        key_candidates = ["query", "top queries", "queries"]
    else:
        key_candidates = ["page", "top pages", "pages"]

    normalized_columns = {normalize_key(column) for column in columns}
    required_metric_groups = [
        {"clicks", "impressions", "ctr", "position"},
        {"clicks", "impressions", "ctr", "average_position"},
    ]
    has_key = any(normalize_key(candidate) in normalized_columns for candidate in key_candidates)
    has_metrics = any(group.issubset(normalized_columns) for group in required_metric_groups)

    keys = [
        normalize_query(get_value(row, key_candidates)) if kind == "query"
        else normalize_url(get_value(row, key_candidates))
        for row in rows
    ]
    rows_with_position = sum(
        1
        for row in rows
        if number(get_value(row, ["position", "average position"])) is not None
    )

    return {
        "path": str(path.relative_to(ROOT)).replace("\\", "/"),
        "exists": path.exists(),
        "row_count": len(rows),
        "columns": columns,
        "has_supported_key_column": has_key,
        "has_supported_metric_columns": has_metrics,
        "rows_with_position": rows_with_position,
        "duplicate_keys": duplicate_values(keys)[:25],
        "keys": set(keys),
    }


def tracker_status():
    rows, columns = read_csv(TRACKER_PATH)
    keyword_keys = {normalize_query(row.get("keyword")) for row in rows}
    canonical_keys = {normalize_url(row.get("canonical_url")) for row in rows}
    languages = sorted({row.get("language") for row in rows if row.get("language")})
    high_priority = [row for row in rows if row.get("priority") == "High"]

    return {
        "path": str(TRACKER_PATH.relative_to(ROOT)).replace("\\", "/"),
        "exists": TRACKER_PATH.exists(),
        "row_count": len(rows),
        "columns": columns,
        "languages": languages,
        "high_priority_count": len(high_priority),
        "keyword_keys": keyword_keys,
        "canonical_keys": canonical_keys,
    }


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    tracker = tracker_status()
    query = export_status(QUERY_EXPORT, "query")
    page = export_status(PAGE_EXPORT, "page")

    query_matches = sorted(tracker["keyword_keys"] & query["keys"])
    page_matches = sorted(tracker["canonical_keys"] & page["keys"])
    issues = []

    if not tracker["exists"]:
        issues.append(f"Missing keyword tracker: {tracker['path']}")
    if "en" not in tracker["languages"] or "ar" not in tracker["languages"]:
        issues.append("Keyword tracker must include both English and Arabic rows.")
    if not query["exists"]:
        issues.append(f"Missing Search Console query export: {query['path']}")
    elif not query["has_supported_key_column"] or not query["has_supported_metric_columns"]:
        issues.append("Search Console query export columns are unsupported.")
    if not page["exists"]:
        issues.append(f"Missing Search Console page export: {page['path']}")
    elif not page["has_supported_key_column"] or not page["has_supported_metric_columns"]:
        issues.append("Search Console page export columns are unsupported.")
    if query["exists"] and not query_matches:
        issues.append("Search Console query export has no exact keyword matches with the PSFM tracker.")
    if page["exists"] and not page_matches:
        issues.append("Search Console page export has no exact canonical URL matches with the PSFM tracker.")

    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "status": "ready_for_import" if not issues else "needs_inputs",
        "tracker": {
            key: value for key, value in tracker.items()
            if key not in {"keyword_keys", "canonical_keys"}
        },
        "search_console_query_export": {
            key: value for key, value in query.items()
            if key != "keys"
        },
        "search_console_page_export": {
            key: value for key, value in page.items()
            if key != "keys"
        },
        "match_preview": {
            "query_match_count": len(query_matches),
            "page_match_count": len(page_matches),
            "query_matches": query_matches[:25],
            "page_matches": page_matches[:25],
        },
        "issues": issues,
    }
    REPORT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": str(REPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "query_match_count": len(query_matches),
        "page_match_count": len(page_matches),
        "issues": issues,
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
