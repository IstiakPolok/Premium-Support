from __future__ import annotations

import json
from typing import Any, Dict, List

from agents import Agent, Runner, function_tool


GUARDRAIL = (
    "Review-first only. Do not publish, delete, change URLs, slugs, canonicals, "
    "sitemap, robots, cache, backlinks, emails, uploads, or deployments."
)


@function_tool
def summarize_snapshot(snapshot_json: str) -> Dict[str, Any]:
    """Summarize the bounded PSFM website health snapshot for the agent."""
    snapshot = json.loads(snapshot_json)
    route_issues: List[Dict[str, Any]] = [
        item for item in snapshot.get("route_checks", []) if item.get("status") != "Ready"
    ]
    seo_issues: List[Dict[str, Any]] = [
        item for item in snapshot.get("seo_signals", []) if item.get("status") != "Ready"
    ]

    return {
        "score": snapshot.get("score"),
        "status": snapshot.get("status"),
        "route_issue_count": len(route_issues),
        "seo_issue_count": len(seo_issues),
        "priority_actions": snapshot.get("next_actions", [])[:6],
        "draft_copy": snapshot.get("draft_copy", [])[:4],
        "guardrail": GUARDRAIL,
    }


psfm_website_health_agent = Agent(
    name="PSFM Website Health Agent",
    instructions=(
        "You are a senior review-first website health and SEO operations agent for "
        "Premium Support Facility Management Company Ltd. in Saudi Arabia. Produce "
        "premium corporate recommendations for admin review only. Preserve all "
        "SEO URLs, slugs, canonicals, sitemap, robots, and published public content "
        "unless a human approves a confirmed technical defect fix. Never recommend "
        "automatic publishing, backlink creation, cache clearing, sitemap rebuilds, "
        "email sending, uploads, deletes, or deployments from the agent."
    ),
    tools=[summarize_snapshot],
)


async def run_agent(snapshot: Dict[str, Any]) -> str:
    prompt = (
        "Use summarize_snapshot on this JSON, then return a concise admin-review "
        "packet with Executive Summary, Priority Actions, Draft Copy Review, and "
        f"Guardrails. Snapshot: {json.dumps(snapshot, ensure_ascii=False)}"
    )
    result = await Runner.run(psfm_website_health_agent, prompt)
    return result.final_output
