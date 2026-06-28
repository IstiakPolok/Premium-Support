from __future__ import annotations

import argparse
import asyncio
import json
import os
from pathlib import Path

from agent import run_agent


SAMPLE = {
    "score": 92,
    "status": "Ready for review",
    "route_checks": [
        {"label": "Home", "status": "Ready"},
        {"label": "SEO Automation", "status": "Ready"},
    ],
    "seo_signals": [
        {"label": "Review-first draft safety", "status": "Ready"},
        {"label": "OpenAI configuration", "status": "Fallback"},
    ],
    "next_actions": [
        "Run visual QA on home, services, RFQ, vendor registration, and Arabic pages.",
        "Prepare Saudi-market H1 and CTA copy as admin-review drafts only.",
    ],
    "draft_copy": [
        {
            "surface": "Home H1 draft",
            "english": "Premium Facility Management, Manpower Supply and Maintenance Services in Saudi Arabia",
            "arabic": "خدمات إدارة المرافق وتوريد العمالة والصيانة باحترافية في المملكة العربية السعودية",
            "review_note": "Draft only. Preserve the current URL and canonical structure.",
        }
    ],
}


async def main() -> None:
    parser = argparse.ArgumentParser(description="Run the PSFM Website Health Agent prototype.")
    parser.add_argument("--sample", action="store_true", help="Run with a bundled sample snapshot.")
    parser.add_argument("--snapshot", type=Path, help="Path to a JSON snapshot.")
    args = parser.parse_args()

    if not os.getenv("OPENAI_API_KEY"):
        raise SystemExit("OPENAI_API_KEY is required for the Agents SDK prototype.")

    if args.snapshot:
        snapshot = json.loads(args.snapshot.read_text(encoding="utf-8"))
    else:
        snapshot = SAMPLE

    print(await run_agent(snapshot))


if __name__ == "__main__":
    asyncio.run(main())
