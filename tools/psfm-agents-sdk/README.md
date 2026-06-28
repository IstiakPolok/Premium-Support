# PSFM Agents SDK CLI

Internal OpenAI Agents SDK workflow for Premium Support Facility Management Company Ltd. (PSFM).

## Purpose

- Qualify facility management, manpower, maintenance, contracting, sales, proposal, HR, and SEO requests.
- Route work to focused specialist agents while keeping PSFM brand, safety, quality, and commercial approval rules consistent.
- Produce business-ready recommendations that can be reviewed by PSFM management before client use.

## Run

Dry-run validation without calling OpenAI:

```bash
npm run agent:psfm:dry-run
```

Live run with the SDK:

```bash
npm run agent:psfm -- "Prepare a manpower supply proposal outline for 25 cleaners in Riyadh."
```

Required live environment:

```bash
OPENAI_API_KEY=...
```

Optional environment:

```bash
PSFM_AGENT_MODEL=gpt-5.4-mini
PSFM_AGENT_TRACING=true
```

Tracing is disabled by default for this CLI unless `PSFM_AGENT_TRACING=true`.

## Governance

- No pricing, discounts, salary decisions, legal/visa conclusions, or final contractual commitments.
- No unsupported claims such as official Vision 2030 partnership, named client references, guaranteed mobilization, or certifications unless verified by management.
- English, Arabic, and Bangla are supported when requested.
- Outputs should be treated as review-ready drafts, not final approvals.
