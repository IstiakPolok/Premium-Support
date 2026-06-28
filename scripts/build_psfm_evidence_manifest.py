import hashlib
import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE, first_existing_dated_path

ROOT = Path(__file__).resolve().parents[1]
SEO_DIR = ROOT / "storage" / "app" / "seo"
OUT_DIR = SEO_DIR / "goal-evidence"
OUT_PATH = OUT_DIR / f"psfm-evidence-manifest-{EVIDENCE_DATE}.json"

EVIDENCE_FILES = [
    OUT_DIR / f"psfm-goal-evidence-summary-{EVIDENCE_DATE}.json",
    OUT_DIR / f"psfm-goal-completion-audit-{EVIDENCE_DATE}.json",
    OUT_DIR / f"psfm-goal-completion-audit-{EVIDENCE_DATE}.md",
    OUT_DIR / f"psfm-external-google-evidence-status-{EVIDENCE_DATE}.json",
    first_existing_dated_path(OUT_DIR, "psfm-chrome-search-console-evidence-{date}.json"),
    first_existing_dated_path(OUT_DIR, "psfm-live-rendered-seo-readability-{date}.json"),
    OUT_DIR / f"live-google-business-review-connection-{EVIDENCE_DATE}.json",
    first_existing_dated_path(OUT_DIR, "psfm-google-business-url-resolution-{date}.json"),
    first_existing_dated_path(OUT_DIR, "psfm-chrome-google-business-owner-evidence-{date}.json"),
    first_existing_dated_path(OUT_DIR, "psfm-lcp-optimization-action-{date}.json"),
    first_existing_dated_path(OUT_DIR, "psfm-live-mobile-lcp-resource-guard-{date}.json"),
    OUT_DIR / f"psfm-pagespeed-api-fetch-report-{EVIDENCE_DATE}.json",
    OUT_DIR / f"psfm-pagespeed-field-data-import-report-{EVIDENCE_DATE}.json",
    OUT_DIR / f"psfm-cwv-evidence-validation-{EVIDENCE_DATE}.json",
    first_existing_dated_path(OUT_DIR, "psfm-search-console-input-validation-{date}.json"),
    first_existing_dated_path(OUT_DIR, "psfm-search-console-import-report-{date}.json"),
    first_existing_dated_path(OUT_DIR, "psfm-external-google-evidence-readme-{date}.md"),
    first_existing_dated_path(SEO_DIR / "full-goal-audits", "live-full-sitemap-metadata-friendly-link-audit-{date}.json"),
    first_existing_dated_path(SEO_DIR / "full-goal-audits", "live-hreflang-canonical-keyword-audit-{date}.json"),
    SEO_DIR / "link-audits" / "live-seo-link-readability-audit-20260615-post-meta-expansion.json",
    first_existing_dated_path(SEO_DIR / "ranking", "psfm-keyword-ranking-tracker-template-{date}.csv"),
    first_existing_dated_path(SEO_DIR / "ranking", "psfm-ranking-readiness-{date}.md"),
    first_existing_dated_path(SEO_DIR / "ranking", "psfm-search-console-rank-tracking-runbook-{date}.md"),
    first_existing_dated_path(SEO_DIR / "performance", "psfm-pagespeed-cwv-evidence-{date}.md"),
]


def rel(path):
    return str(path.relative_to(ROOT)).replace("\\", "/")


def sha256(path):
    digest = hashlib.sha256()
    with path.open("rb") as handle:
        for chunk in iter(lambda: handle.read(1024 * 1024), b""):
            digest.update(chunk)
    return digest.hexdigest()


def read_json(path):
    if not path.exists():
        return {}
    with path.open("r", encoding="utf-8") as handle:
        return json.load(handle)


def file_row(path):
    exists = path.exists()
    return {
        "path": rel(path),
        "exists": exists,
        "bytes": path.stat().st_size if exists else 0,
        "sha256": sha256(path) if exists else None,
    }


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    goal = read_json(OUT_DIR / f"psfm-goal-evidence-summary-{EVIDENCE_DATE}.json")
    completion = read_json(OUT_DIR / f"psfm-goal-completion-audit-{EVIDENCE_DATE}.json")
    external = read_json(OUT_DIR / f"psfm-external-google-evidence-status-{EVIDENCE_DATE}.json")

    rows = [file_row(path) for path in EVIDENCE_FILES]
    missing_files = [row["path"] for row in rows if not row["exists"]]
    required_inputs = completion.get("required_inputs_before_completion", [])

    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "site": "https://www.premium-sa.com",
        "status": goal.get("status", "unknown"),
        "on_site_evidence_status": goal.get("on_site_evidence_status"),
        "full_goal_completion_status": goal.get("full_goal_completion_status"),
        "completion_audit_status": completion.get("overall_status"),
        "external_google_evidence_status": external.get("status"),
        "required_inputs_before_completion": required_inputs,
        "missing_manifest_files": missing_files,
        "files": rows,
    }

    OUT_PATH.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(json.dumps({
        "status": payload["status"],
        "output": rel(OUT_PATH),
        "files": len(rows),
        "missing_manifest_files": len(missing_files),
        "required_inputs_before_completion": len(required_inputs),
    }, indent=2, ensure_ascii=False))

    if missing_files:
        raise SystemExit(1)


if __name__ == "__main__":
    main()
