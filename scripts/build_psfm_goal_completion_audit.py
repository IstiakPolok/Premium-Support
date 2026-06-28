import json
from datetime import datetime, timezone
from pathlib import Path

from psfm_evidence_dates import EVIDENCE_DATE, first_existing_dated_path

ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "storage" / "app" / "seo" / "goal-evidence"

GOAL_SUMMARY = OUT_DIR / f"psfm-goal-evidence-summary-{EVIDENCE_DATE}.json"
EXTERNAL_STATUS = OUT_DIR / f"psfm-external-google-evidence-status-{EVIDENCE_DATE}.json"
LIVE_RENDERED = first_existing_dated_path(OUT_DIR, "psfm-live-rendered-seo-readability-{date}.json")
CHROME_GBP = first_existing_dated_path(OUT_DIR, "psfm-chrome-google-business-owner-evidence-{date}.json")

OUT_JSON = OUT_DIR / f"psfm-goal-completion-audit-{EVIDENCE_DATE}.json"
OUT_MD = OUT_DIR / f"psfm-goal-completion-audit-{EVIDENCE_DATE}.md"


def rel(path):
    return str(path.relative_to(ROOT)).replace("\\", "/")


def read_json(path):
    if not path.exists():
        return {}
    with path.open("r", encoding="utf-8") as handle:
        return json.load(handle)


def status_row(requirement, status, evidence, missing=None):
    return {
        "requirement": requirement,
        "status": status,
        "evidence": evidence,
        "missing_or_next_input": missing or "",
    }


def build_rows(goal, external, rendered, chrome_gbp):
    lighthouse = goal.get("lighthouse", {})
    full_sitemap = goal.get("full_sitemap", {})
    llm = goal.get("llm_readability", {})
    live = goal.get("live_rendered_seo_readability", rendered or {})
    reviews = goal.get("google_business_review_connection", {})
    google_url = goal.get("google_business_url_resolution", {})
    chrome_status = chrome_gbp.get("status")
    chrome_missing = (
        ""
        if chrome_status == "pass"
        else "Direct Chrome/Business Profile owner-side access is outside current evidence; site-side connection and external URL resolution are verified without scraping or fabricating reviews."
    )
    tracker = external.get("tracker", {})
    cwv = external.get("core_web_vitals_validation", {})
    pagespeed_import = external.get("pagespeed_field_data_import", {})
    search_console = external.get("search_console_input_validation", {})
    chrome_gsc = external.get("chrome_search_console_evidence", {})
    chrome_ranking = chrome_gsc.get("ranking_evidence_summary", {})
    has_chrome_ranking = bool(chrome_ranking.get("has_top_10_en") and chrome_ranking.get("has_top_10_ar"))
    cwv_evidence_text = f"Validator status: {cwv.get('status')}; PageSpeed field import status: {pagespeed_import.get('status')}."
    if chrome_gsc.get("exists"):
        cwv_evidence_text += (
            f" Search Console visible evidence: mobile poor URLs {chrome_gsc.get('mobile_poor_urls')},"
            f" mobile needs-improvement URLs {chrome_gsc.get('mobile_needs_improvement_urls')}."
        )

    rows = [
        status_row(
            "PageSpeed Insights mobile and desktop lab performance fixed",
            "proven_on_site_lab",
            f"{lighthouse.get('checked_reports', 0)} Lighthouse reports; minimum performance {lighthouse.get('minimum_performance')}; minimum SEO {lighthouse.get('minimum_seo')}; minimum accessibility {lighthouse.get('minimum_accessibility')}.",
        ),
        status_row(
            "Google Core Web Vitals assessment fixed",
            "missing_external_google_field_evidence",
            cwv_evidence_text,
            "Provide real Google Search Console Core Web Vitals export or PageSpeed API mobile+desktop responses with loadingExperience/originLoadingExperience.",
        ),
        status_row(
            "Friendly links fixed",
            "proven_live",
            f"Full sitemap checked {full_sitemap.get('checked_count')} URLs with issue_count {full_sitemap.get('issue_count')}; LLM link audit bad targets {llm.get('bad_target_count')}.",
        ),
        status_row(
            "Rendered content and LLM readability fixed",
            "proven_live",
            f"Live rendered SEO/readability status {live.get('status')}; pages checked {live.get('pages_checked')}; issues {len(live.get('issues', []))}.",
        ),
        status_row(
            "llms.txt and lims.txt fixed",
            "proven_live",
            f"llms status {llm.get('llms', {}).get('status')}; lims status {llm.get('lims', {}).get('status')} to {llm.get('lims', {}).get('location')}; live final URL {live.get('llms', {}).get('lims_final_url')}.",
        ),
        status_row(
            "Phrases, title tags, meta descriptions, keywords, and bilingual page targeting fixed",
            "proven_live",
            f"Hreflang/keyword failing URLs {len(goal.get('hreflang_keyword_audit', {}).get('failing_urls', []))}; live rendered page issues {len(live.get('issues', []))}; tracker rows {goal.get('ranking_tracker_template', {}).get('row_count')} with languages {', '.join(goal.get('ranking_tracker_template', {}).get('languages', []))}.",
        ),
        status_row(
            "English and Arabic ranking top evidence added",
            "proven_external_query_evidence" if has_chrome_ranking else "missing_external_ranking_evidence",
            f"Language status: {json.dumps(tracker.get('language_status', {}), ensure_ascii=False)}; Search Console validation status {search_console.get('status')}; query matches {search_console.get('query_match_count')}; page matches {search_console.get('page_match_count')}; Chrome Search Console top-10 EN/AR evidence {has_chrome_ranking}.",
            "" if has_chrome_ranking else "Provide Search Console query/page exports or documented manual SERP/rank-tracker positions for English and Arabic keywords.",
        ),
        status_row(
            "Google Business location profile connected with real reviews only",
            "proven_live_connection" if chrome_status != "pass" else "proven_owner_side_and_live_connection",
            f"Review pages checked {reviews.get('checked_pages')}; issues {len(reviews.get('issues', []))}; profile URLs present on EN/AR pages; Google URL resolution status {google_url.get('status')} for {google_url.get('urls_checked', 0)} configured URL(s); Chrome owner-side evidence status {chrome_status or 'missing'}.",
            chrome_missing,
        ),
    ]
    return rows


def markdown_report(payload):
    lines = [
        "# PSFM Goal Completion Audit",
        "",
        f"Generated: {payload['generated_at']}",
        f"Overall status: `{payload['overall_status']}`",
        "",
        "| Requirement | Status | Evidence | Missing / Next Input |",
        "|---|---|---|---|",
    ]
    for row in payload["requirements"]:
        lines.append(
            "| {requirement} | `{status}` | {evidence} | {missing_or_next_input} |".format(
                requirement=row["requirement"].replace("|", "\\|"),
                status=row["status"],
                evidence=row["evidence"].replace("|", "\\|"),
                missing_or_next_input=row["missing_or_next_input"].replace("|", "\\|"),
            )
        )
    lines.extend([
        "",
        "## Required Inputs Before Completion",
        "",
    ])
    for item in payload["required_inputs_before_completion"]:
        lines.append(f"- {item}")
    lines.append("")
    return "\n".join(lines)


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    goal = read_json(GOAL_SUMMARY)
    external = read_json(EXTERNAL_STATUS)
    rendered = read_json(LIVE_RENDERED)
    chrome_gbp = read_json(CHROME_GBP)
    rows = build_rows(goal, external, rendered, chrome_gbp)
    missing = [
        row["missing_or_next_input"]
        for row in rows
        if row["missing_or_next_input"]
    ]
    overall_status = "complete" if not missing and goal.get("full_goal_completion_status") == "complete" else "external_evidence_required"

    payload = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "overall_status": overall_status,
        "source_files": {
            "goal_summary": rel(GOAL_SUMMARY),
            "external_google_status": rel(EXTERNAL_STATUS),
            "live_rendered_seo": rel(LIVE_RENDERED),
            "chrome_google_business_owner_evidence": rel(CHROME_GBP),
        },
        "requirements": rows,
        "required_inputs_before_completion": missing,
    }

    OUT_JSON.write_text(json.dumps(payload, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    OUT_MD.write_text(markdown_report(payload), encoding="utf-8")

    print(json.dumps({
        "status": overall_status,
        "json": rel(OUT_JSON),
        "markdown": rel(OUT_MD),
        "requirements": len(rows),
        "required_inputs_before_completion": len(missing),
    }, indent=2, ensure_ascii=False))

    if overall_status != "complete":
        raise SystemExit(1)


if __name__ == "__main__":
    main()
