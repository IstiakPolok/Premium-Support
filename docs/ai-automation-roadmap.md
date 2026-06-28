# PSFM AI Automation Roadmap

## Current OpenAI Integration Standard
- API path: Use the OpenAI Responses API for PSFM website assistant replies and internal sales draft generation.
- Default model: Use `gpt-5.5` through `PSFM_AI_MODEL`, with `gpt-4.1-mini` kept only as an environment-level rollback option.
- Public website assistant: Keep the existing non-streaming `/ai-assistant/message` contract and deterministic fallback behavior.
- Internal sales drafts: Use structured outputs for quotation drafting, then convert the JSON result back into the existing internal text format.
- Reasoning settings: Use `PSFM_AI_REASONING_EFFORT=low` for the public assistant and `PSFM_SALES_AI_REASONING_EFFORT=medium` for internal quotation drafting until production benchmarks justify changes.
- Manual review: No AI draft may approve pricing, availability, visa, payroll, contractual terms, or client commitments without PSFM staff review.

## API Boundary Decisions
- Responses API remains the safest current API path because the Laravel app only needs direct request/response generation, fallback handling, and a limited internal structured-output workflow.
- Agents SDK is deferred until PSFM needs multi-step orchestration across CRM, SEO, HR, MCP tools, approvals, tracing, and long-running state.
- Realtime API is deferred until PSFM builds a low-latency Arabic voice assistant, live speech intake, transcription, or browser/mobile voice workflow.
- The existing MCP server stays read-only and separate from this migration; do not rewrite the SSE JSON-RPC path during the model upgrade.
- Streaming is not part of this migration because the current frontend uses a stable non-streaming fetch flow with typing state and lead-capture handoff.

## Fallback And Review Rules
- If AI is disabled, no OpenAI key is configured, the provider returns an error, or the provider returns empty/malformed output, PSFM must continue returning deterministic fallback replies.
- The public assistant must not invent prices, certifications, licensing status, staffing availability, or legal/compliance claims.
- Commercial-intent replies should collect service type, city, facility type, urgency, site size, manpower quantity, and contact details for quotation follow-up.
- Internal quotation drafts must remain `PSFM_SALES_AI_AUTO_SEND=false`; generated content is advisory only.
- English and Arabic customer-facing wording should be reviewed before production rollout because model tone, length, and phrasing can change after the model upgrade.

## Phase 1: Sales AI
- Lead scoring by service value, city, urgency, company type, manpower quantity, and response likelihood.
- Hot lead detection for urgent maintenance, corporate manpower, tender, and high-value FM contract enquiries.
- Quotation follow-up reminders tied to CRM pipeline stage and follow-up date.
- AI quotation draft generator using structured outputs from lead details, scope, city, manpower count, and service category, converted into the existing internal CRM text format.
- Conversion tracking by source, domain, CTA, service, city, and won/lost status.

## Phase 2: SEO AI
- Saudi keyword research for Jeddah, Riyadh, Dammam, Khobar, Jubail, Makkah, and Madinah service demand.
- Auto blog idea generation based on service pages, city pages, and competitor gaps.
- Location page draft generation with human review before publishing.
- Competitor analysis for corporate FM, cleaning, manpower supply, HVAC, MEP, and maintenance keywords.
- SEO health alerts for missing metadata, weak descriptions, sitemap gaps, and schema issues.

## Phase 3: HR AI
- CV screening for cleaners, housekeepers, technicians, supervisors, drivers, MEP staff, and project manpower.
- Candidate shortlisting by skills, country, availability, salary expectation, and experience.
- Interview scheduling and reminder drafts for Gmail/WhatsApp.
- Worker database management with document expiry, trade, location, availability, and deployment history.
- Recruitment demand forecasting based on CRM lead volume and confirmed projects.

## Phase 4: Operations AI
- Worker allocation suggestions by city, service type, urgency, availability, and skill match.
- Route planning support for technician and maintenance visits.
- Attendance exception alerts for late arrival, absence, and repeated issues.
- Maintenance ticket classification by urgency, asset type, location, and SLA priority.
- Operations dispatcher assistant for daily job planning and team instructions.

## Phase 5: Management Dashboard
- Monthly reports for lead volume, conversion, revenue, service demand, and city performance.
- Revenue tracking by corporate contracts, on-demand bookings, services, and sales owner.
- Manpower analytics for active staff, deployed staff, bench strength, and forecasted demand.
- Client analytics for repeat enquiries, quote status, won/lost reasons, and follow-up discipline.
- Executive KPI dashboard for PSFM management.

## Future Next-Level Modules
- AI chatbot for website lead capture and FAQ support.
- Arabic voice assistant for service requests and customer support.
- WhatsApp AI booking connected to the central CRM.
- Client portal for requests, quotes, invoices, tickets, and documents.
- Vendor portal for supplier onboarding and compliance document updates.
- Worker mobile app for attendance, task assignment, route updates, and proof-of-work photos.
- Live tracking dashboard for active teams and urgent service requests.
- Full AI quotation generator with reusable proposal templates and approval workflow.
