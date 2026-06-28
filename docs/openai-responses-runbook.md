# PSFM OpenAI Responses Runbook

## Purpose
This runbook explains how PSFM should operate the website assistant and internal sales quotation draft workflow after the OpenAI Responses API upgrade.

## Configuration
- `OPENAI_API_KEY`: OpenAI API key. If blank, PSFM falls back to deterministic replies and rule-based quotation drafts.
- `OPENAI_RESPONSES_ENDPOINT`: Keep as `https://api.openai.com/v1/responses`.
- `PSFM_AI_MODEL`: Default model for all PSFM OpenAI calls. Current standard is `gpt-5.5`.
- `PSFM_AI_REASONING_EFFORT`: Public assistant reasoning effort. Start with `low` for latency and cost control.
- `PSFM_SALES_AI_REASONING_EFFORT`: Internal sales draft reasoning effort. Start with `medium` because quotation drafting needs stronger interpretation.
- `PSFM_AI_AGENT_ENABLED`: Set `false` to force public assistant fallback behavior.
- `PSFM_SALES_AI_ENABLED`: Set `false` to force deterministic internal quotation drafts.
- `PSFM_SALES_AI_AUTO_SEND`: Must remain `false`; AI-generated quotation drafts are internal review material only.

## Public Assistant Contract
- Endpoint: `/ai-assistant/message`.
- Response shape must remain: `reply`, `fallback`, `lead_prompt`, and `quick_replies`.
- The frontend remains non-streaming. Do not introduce streaming without separate UI and regression testing.
- Public replies must stay concise, conversion-focused, and aligned with PSFM services in Saudi Arabia.
- The assistant must ask for quotation details when the visitor shows commercial intent.

## Internal Quotation Draft Contract
- Lead scoring and deterministic quotation drafting must work without OpenAI.
- When OpenAI is available, sales drafts use Responses API structured outputs.
- Structured output is converted back into the current internal text format so existing database columns and admin screens do not need a contract change.
- Drafts must state that manual review is required before client communication.

## Manual Review Rules
- Review all English and Arabic customer-facing samples before enabling the upgraded model in production.
- Manually review any draft that discusses pricing, availability, manpower quantity, payroll, visa matters, contract terms, SLA commitments, or certification claims.
- Do not allow AI content to be sent automatically to clients.
- If the assistant produces uncertain, overbroad, or unsupported claims, disable AI with `PSFM_AI_AGENT_ENABLED=false` and investigate using tests and logs.

## Local Validation
- Static inspection:
  - `rg -n "gpt-|OPENAI|responses|chat\\.completions|assistants|response_format|tools|stream" app config routes resources frontend tests docs .env.example`
- Focused tests:
  - `php artisan test --filter=AiAssistant`
  - `php artisan test --filter=LeadOpportunity`
  - `php artisan test --filter=PsfmMcpServerTest`
- Optional local API check:
  - Start local server with `php -S 127.0.0.1:8096 server-router.php`.
  - POST English and Arabic messages to `/ai-assistant/message`.
  - Repeat with `PSFM_AI_AGENT_ENABLED=false` to confirm fallback behavior.

## Production Rollout
- Deploy code and environment variables together.
- Clear Laravel config cache after changing environment variables.
- Verify public assistant response, public assistant fallback, AI lead form, CRM quotation draft generation, logs, and no auto-send behavior.
- Roll back by setting `PSFM_AI_MODEL=gpt-4.1-mini`, disabling AI flags if needed, and clearing config cache.
