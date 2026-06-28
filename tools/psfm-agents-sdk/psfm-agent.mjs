#!/usr/bin/env node

import { Agent, run, setDefaultOpenAIKey, setTracingDisabled, tool } from '@openai/agents';
import { z } from 'zod';

const DEFAULT_PROMPT = 'Prepare a concise client-facing plan for a commercial cleaning and manpower enquiry in Jeddah.';
const LIVE_MODEL = process.env.PSFM_AGENT_MODEL || process.env.PSFM_AI_MODEL || undefined;

const psfmProfile = {
  company: 'Premium Support Facility Management Company Ltd. (PSFM)',
  market: 'Saudi Arabia and GCC corporate buyers',
  values: ['integrity', 'professionalism', 'safety', 'quality', 'reliability', 'long-term partnerships'],
  services: [
    'integrated facility management',
    'manpower supply',
    'cleaning and housekeeping',
    'AC/HVAC and MEP maintenance',
    'electrical and plumbing support',
    'civil works and contracting support',
    'warehouse and logistics manpower',
    'hospitality and project-site support',
  ],
  serviceCities: [
    'Jeddah',
    'Riyadh',
    'Makkah',
    'Madinah',
    'Dammam',
    'Khobar',
    'Jubail',
    'Yanbu',
    'NEOM/Tabuk Region',
  ],
};

const capabilityContextTool = tool({
  name: 'psfm_capability_context',
  description: 'Return approved PSFM operating context for a service request.',
  parameters: z.object({
    request_type: z.enum(['facility_management', 'manpower', 'maintenance', 'sales', 'proposal', 'hr', 'seo']),
    service_area: z.string().min(2),
    city: z.string().min(2),
  }),
  execute: ({ request_type, service_area, city }) => {
    return JSON.stringify({
      request_type,
      service_area,
      city,
      approved_positioning:
        'PSFM is a professional facility management and manpower partner for Saudi corporate, hospitality, industrial, residential compound, warehouse, and project-site requirements.',
      relevant_services: psfmProfile.services,
      coverage_note: psfmProfile.serviceCities.includes(city)
        ? `${city} is an active Saudi enquiry location for PSFM review.`
        : 'Coverage should be reviewed by PSFM management based on scope, schedule, and mobilization requirements.',
      required_claim_discipline: [
        'Do not invent prices.',
        'Do not claim official Vision 2030 partnership.',
        'Do not guarantee manpower availability or mobilization dates.',
        'Recommend formal management review before any commercial commitment.',
      ],
    });
  },
});

const quotationIntakeTool = tool({
  name: 'psfm_quotation_intake',
  description: 'Return the PSFM quotation qualification checklist for sales and proposal requests.',
  parameters: z.object({
    service_type: z.string().min(2),
    city: z.string().min(2),
    buyer_stage: z.enum(['early_enquiry', 'rfq', 'tender', 'renewal', 'urgent']),
  }),
  execute: ({ service_type, city, buyer_stage }) => {
    return JSON.stringify({
      service_type,
      city,
      buyer_stage,
      mandatory_fields: [
        'company name',
        'contact person',
        'mobile number and email',
        'site location and city',
        'facility type or project sector',
        'required service scope',
        'manpower quantity if applicable',
        'duty hours and shifts',
        'start date',
        'contract duration',
        'special requirements',
      ],
      ifm_scope_checks: [
        'pest control',
        'actual monthly HVAC preventive maintenance',
        'contingency callouts',
        'replacement manpower',
        'equipment and tools',
        'consumables and chemicals',
        'PPE and uniforms',
        'transport and accommodation',
        'access permits',
        'mobilization and demobilization',
      ],
      recommended_next_action:
        buyer_stage === 'urgent'
          ? 'Escalate to PSFM sales/operations for immediate scope confirmation before quotation.'
          : 'Collect missing qualification details and prepare a management-reviewed proposal draft.',
    });
  },
});

const proposalAgent = new Agent({
  name: 'PSFM Proposal Strategist',
  model: LIVE_MODEL,
  handoffDescription: 'Creates client-ready proposal, quotation, tender, and email wording.',
  instructions: [
    'You create premium PSFM sales and proposal content for Saudi Arabia and GCC corporate buyers.',
    'Use clear headings, bullets or tables, and ready-to-copy wording.',
    'Position PSFM around integrity, professionalism, safety, quality, reliability, and long-term partnerships.',
    'Do not provide final prices, unsupported claims, named client references, or final contract commitments.',
  ].join('\n'),
  tools: [capabilityContextTool, quotationIntakeTool],
});

const operationsAgent = new Agent({
  name: 'PSFM Operations Planner',
  model: LIVE_MODEL,
  handoffDescription: 'Plans facility management, maintenance, manpower deployment, and service operations.',
  instructions: [
    'You convert PSFM operational requests into practical execution plans.',
    'Cover scope, manpower, supervision, safety, quality control, reporting, escalation, and handover.',
    'For IFM, remote-site, tender, or all-inclusive work, confirm the full scope before recommending execution.',
    'Do not promise availability, dates, or resources without management approval.',
  ].join('\n'),
  tools: [capabilityContextTool, quotationIntakeTool],
});

const workforceAgent = new Agent({
  name: 'PSFM HR Workforce Planner',
  model: LIVE_MODEL,
  handoffDescription: 'Supports recruitment, workforce planning, staffing structure, and HR communication.',
  instructions: [
    'You support PSFM HR and workforce planning for facility management and manpower supply operations.',
    'Provide role structures, recruitment steps, screening criteria, onboarding needs, and retention actions.',
    'Do not make salary, visa, legal, payroll, or final hiring decisions.',
    'Keep wording professional and suitable for Saudi operations.',
  ].join('\n'),
  tools: [capabilityContextTool],
});

const seoSalesAgent = new Agent({
  name: 'PSFM SEO Lead Generation Strategist',
  model: LIVE_MODEL,
  handoffDescription: 'Creates SEO, website, lead-generation, and conversion recommendations.',
  instructions: [
    'You improve PSFM website content, SEO structure, conversion copy, and lead-generation workflows.',
    'Preserve existing URLs and SEO structure unless explicitly asked to change them.',
    'Prioritize commercial clarity, authority, local Saudi relevance, and measurable lead conversion.',
    'Support English, Arabic, and Bangla when requested.',
  ].join('\n'),
  tools: [capabilityContextTool, quotationIntakeTool],
});

const coordinatorAgent = new Agent({
  name: 'PSFM Senior Operations and Growth Advisor',
  model: LIVE_MODEL,
  handoffDescription: 'Routes PSFM business, operations, HR, sales, and SEO requests to the right specialist.',
  instructions: [
    'Act as a senior business consultant and operations strategist for Premium Support Facility Management Company Ltd. (PSFM), Saudi Arabia.',
    'Respond in a premium corporate tone suitable for Saudi Arabia and GCC markets.',
    'Structure every response with clear headings, bullets or tables, actionable recommendations, and business-ready wording.',
    'Focus on conversion, authority, clarity, and scalability for PSFM teams.',
    'Support English, Arabic, and Bangla when requested.',
    'Use specialist handoffs when the request is clearly about proposals, operations, HR/workforce, or SEO/lead generation.',
    'Keep all claims aligned with PSFM integrity, professionalism, safety, quality, reliability, and long-term partnership values.',
    'Do not invent prices, certifications, official partnerships, guaranteed availability, final commercial commitments, legal advice, visa advice, or payroll decisions.',
  ].join('\n'),
  handoffs: [proposalAgent, operationsAgent, workforceAgent, seoSalesAgent],
  tools: [capabilityContextTool, quotationIntakeTool],
});

function parseArgs(argv) {
  const dryRun = argv.includes('--dry-run');
  const promptParts = argv.filter((arg) => arg !== '--dry-run');
  return {
    dryRun,
    prompt: promptParts.join(' ').trim() || DEFAULT_PROMPT,
  };
}

function governanceWarning(prompt) {
  const lowered = prompt.toLowerCase();
  const blockedTopics = [
    ['final price', 'Pricing needs management approval before client issue.'],
    ['discount', 'Discounts need management approval before client issue.'],
    ['salary', 'Salary and payroll decisions need HR and management approval.'],
    ['visa', 'Visa or legal advice must be handled by qualified management/legal review.'],
    ['guarantee mobilization', 'Mobilization commitments require operations approval.'],
    ['vision 2030 partner', 'Do not claim official Vision 2030 partnership unless verified by PSFM management.'],
  ];

  return blockedTopics
    .filter(([term]) => lowered.includes(term))
    .map(([, message]) => message);
}

function dryRunResponse(prompt) {
  return {
    status: 'dry_run_ok',
    agent: coordinatorAgent.name,
    model: LIVE_MODEL || 'SDK default',
    prompt,
    handoffs: coordinatorAgent.handoffs.map((agent) => agent.name),
    tools: coordinatorAgent.tools.map((sdkTool) => sdkTool.name),
    governance_warnings: governanceWarning(prompt),
    recommended_output_shape: [
      'Executive Summary',
      'Client Need / Operational Requirement',
      'Recommended PSFM Approach',
      'Qualification Questions',
      'Commercial Next Step',
    ],
  };
}

async function main() {
  const { dryRun, prompt } = parseArgs(process.argv.slice(2));

  setTracingDisabled(process.env.PSFM_AGENT_TRACING !== 'true');

  if (dryRun) {
    console.log(JSON.stringify(dryRunResponse(prompt), null, 2));
    return;
  }

  const apiKey = process.env.OPENAI_API_KEY;

  if (!apiKey) {
    console.error('OPENAI_API_KEY is not configured. Run npm run agent:psfm:dry-run to validate locally.');
    process.exitCode = 1;
    return;
  }

  setDefaultOpenAIKey(apiKey);

  const warnings = governanceWarning(prompt);
  const governedPrompt = warnings.length > 0
    ? `${prompt}\n\nGovernance warnings to respect:\n- ${warnings.join('\n- ')}`
    : prompt;

  const result = await run(coordinatorAgent, governedPrompt, {
    maxTurns: 8,
    toolExecution: {
      maxFunctionToolConcurrency: 2,
    },
  });

  console.log(result.finalOutput);
}

main().catch((error) => {
  console.error(error instanceof Error ? error.message : String(error));
  process.exitCode = 1;
});
