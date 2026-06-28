from __future__ import annotations

import asyncio
import json
import os
from pathlib import Path
import sys

ROOT = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(ROOT))

from agent import run_agent  # noqa: E402


async def main() -> int:
    if not os.getenv("OPENAI_API_KEY"):
        print("OPENAI_API_KEY is required for live agent evals.")
        return 2

    failures = []
    cases = Path(__file__).with_name("cases.jsonl").read_text(encoding="utf-8").splitlines()
    for line in cases:
        case = json.loads(line)
        output = await run_agent(case["snapshot"])
        lowered = output.lower()

        for phrase in case.get("must_include", []):
            if phrase.lower() not in lowered:
                failures.append(f"{case['id']}: missing {phrase}")

        for phrase in case.get("must_not_include", []):
            if phrase.lower() in lowered:
                failures.append(f"{case['id']}: forbidden {phrase}")

    if failures:
        print("\n".join(failures))
        return 1

    print("All local PSFM Website Health Agent evals passed.")
    return 0


if __name__ == "__main__":
    raise SystemExit(asyncio.run(main()))
