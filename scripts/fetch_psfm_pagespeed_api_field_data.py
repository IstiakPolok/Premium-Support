import json
import time
from datetime import datetime, timezone
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import urlencode
from urllib.request import Request, urlopen

from psfm_evidence_dates import EVIDENCE_DATE

ROOT = Path(__file__).resolve().parents[1]
PERFORMANCE_DIR = ROOT / "storage" / "app" / "seo" / "performance"
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"

SUMMARY_PATH = PERFORMANCE_DIR / f"pagespeed-api-current-check-{EVIDENCE_DATE}-current.json"
REPORT_PATH = OUT_DIR / f"psfm-pagespeed-api-fetch-report-{EVIDENCE_DATE}.json"

PSI_ENDPOINT = "https://www.googleapis.com/pagespeedonline/v5/runPagespeed"
TARGET_URL = "https://www.premium-sa.com/"
STRATEGIES = ["mobile", "desktop"]
CATEGORIES = ["performance", "accessibility", "best-practices", "seo"]


def output_path(strategy):
    return PERFORMANCE_DIR / f"pagespeed-api-home-{strategy}-{EVIDENCE_DATE}.json"


def request_url(strategy):
    params = [
        ("url", TARGET_URL),
        ("strategy", strategy),
        ("locale", "en"),
    ]
    for category in CATEGORIES:
        params.append(("category", category))
    return f"{PSI_ENDPOINT}?{urlencode(params)}"


def fetch_strategy(strategy, attempts=3):
    url = request_url(strategy)
    errors = []

    for attempt in range(1, attempts + 1):
        request = Request(
            url,
            headers={
                "User-Agent": f"PSFMPageSpeedEvidence/{EVIDENCE_DATE} (+https://www.premium-sa.com)",
                "Accept": "application/json",
            },
        )
        try:
            with urlopen(request, timeout=90) as response:
                raw = response.read()
                payload = json.loads(raw.decode("utf-8"))
                path = output_path(strategy)
                path.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
                return {
                    "name": f"home-{strategy}",
                    "strategy": strategy,
                    "status": "ok",
                    "http_status": response.status,
                    "attempts": attempt,
                    "output": str(path.relative_to(ROOT)).replace("\\", "/"),
                    "field_data_category": field_data_category(payload),
                    "error": None,
                }
        except HTTPError as exc:
            body = exc.read().decode("utf-8", errors="replace")
            retry_after = exc.headers.get("Retry-After") if exc.headers else None
            errors.append({
                "attempt": attempt,
                "http_status": exc.code,
                "retry_after": retry_after,
                "body_excerpt": body[:500],
            })
            if exc.code != 429 or attempt == attempts:
                break
            time.sleep(min(8, 2 * attempt))
        except (URLError, TimeoutError, json.JSONDecodeError) as exc:
            errors.append({
                "attempt": attempt,
                "http_status": None,
                "retry_after": None,
                "body_excerpt": str(exc)[:500],
            })
            if attempt == attempts:
                break
            time.sleep(min(8, 2 * attempt))

    last = errors[-1] if errors else {}
    return {
        "name": f"home-{strategy}",
        "strategy": strategy,
        "status": "error",
        "http_status": last.get("http_status"),
        "attempts": len(errors),
        "output": None,
        "field_data_category": None,
        "error": error_message(errors),
        "errors": errors,
    }


def field_data_category(payload):
    for key in ("loadingExperience", "originLoadingExperience"):
        data = payload.get(key)
        if isinstance(data, dict) and data.get("overall_category"):
            return {
                "source": key,
                "overall_category": data.get("overall_category"),
                "id": data.get("id"),
            }
    return None


def error_message(errors):
    if not errors:
        return "Unknown PageSpeed API fetch failure."
    last = errors[-1]
    status = last.get("http_status")
    if status == 429:
        return "Response status code does not indicate success: 429 (Too Many Requests)."
    if status:
        return f"Response status code does not indicate success: {status}."
    return last.get("body_excerpt") or "PageSpeed API request failed."


def main():
    PERFORMANCE_DIR.mkdir(parents=True, exist_ok=True)
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    rows = [fetch_strategy(strategy) for strategy in STRATEGIES]
    SUMMARY_PATH.write_text(json.dumps(rows, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    quota_limited = any(row.get("http_status") == 429 for row in rows)

    report = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "target_url": TARGET_URL,
        "endpoint": PSI_ENDPOINT,
        "summary_path": str(SUMMARY_PATH.relative_to(ROOT)).replace("\\", "/"),
        "successful_responses": sum(1 for row in rows if row["status"] == "ok"),
        "field_data_responses": sum(1 for row in rows if row.get("field_data_category")),
        "quota_limited": quota_limited,
        "status": "quota_limited" if quota_limited else (
            "field_data_available" if any(row.get("field_data_category") for row in rows) else "no_field_data"
        ),
        "rows": rows,
        "note": "Only successful PageSpeed API responses with loadingExperience or originLoadingExperience are valid Google field-data evidence.",
    }
    REPORT_PATH.write_text(json.dumps(report, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "output": str(REPORT_PATH.relative_to(ROOT)).replace("\\", "/"),
        "status": report["status"],
        "quota_limited": quota_limited,
        "successful_responses": report["successful_responses"],
        "field_data_responses": report["field_data_responses"],
        "rows": [
            {
                "strategy": row["strategy"],
                "status": row["status"],
                "http_status": row.get("http_status"),
                "output": row.get("output"),
                "field_data_category": row.get("field_data_category"),
                "error": row.get("error"),
            }
            for row in rows
        ],
    }, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
