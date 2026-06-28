# PSFM Website Health Agent

Review-first OpenAI Agents SDK prototype for Premium Support Facility Management Company Ltd. It mirrors the Laravel admin module and is intended for local developer evaluation only.

## Contract

- Input: a JSON snapshot containing route checks, SEO signals, draft copy, and guardrails.
- Output: a concise admin-review recommendation packet.
- Allowed: read provided snapshot, summarize risks, suggest draft-only English/Arabic copy, and list next review actions.
- Blocked: publish, delete, change routes, slugs, canonicals, sitemap, robots, cache, backlinks, email, uploads, or deploy.

## Local Run

```powershell
cd .agents/psfm-website-health-agent
uv run python main.py --sample
```

Requires `OPENAI_API_KEY` when running the live Agents SDK path. The Laravel admin module works with rule-based fallback when the key is missing.
