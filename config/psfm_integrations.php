<?php

return [
    'tools' => [
        'openai_platform' => [
            'label' => 'OpenAI Platform',
            'category' => 'AI assistant, SEO, and campaign generation',
            'required_env' => ['OPENAI_API_KEY'],
            'required_values' => [
                'OPENAI_API_KEY' => env('OPENAI_API_KEY'),
            ],
            'optional_env' => ['OPENAI_RESPONSES_ENDPOINT', 'OPENAI_MODEL', 'CAMPAIGN_STUDIO_ENABLED'],
            'admin_note' => 'Powers PSFM AI assistant, SEO recommendations, Campaign Studio, and internal draft support when approved.',
            'guardrail' => 'Server-side only; never display API keys or allow AI output to auto-publish, auto-send, or make unsupported claims.',
        ],
        'particl_market_research' => [
            'label' => 'Particl Market Research',
            'category' => 'Market and competitor intelligence',
            'required_env' => ['PARTICL_API_KEY'],
            'required_values' => [
                'PARTICL_API_KEY' => env('PARTICL_API_KEY'),
            ],
            'optional_env' => ['PARTICL_BASE_URL'],
            'admin_note' => 'Future review-only source for market signals, service demand, and competitor positioning research.',
            'guardrail' => 'Use as advisory research only; do not scrape, publish, or change pricing/content without management review.',
        ],
        'coupler_io' => [
            'label' => 'Coupler.io',
            'category' => 'Reporting and controlled data pipelines',
            'required_env' => ['COUPLER_IO_API_KEY'],
            'required_values' => [
                'COUPLER_IO_API_KEY' => env('COUPLER_IO_API_KEY'),
            ],
            'optional_env' => ['COUPLER_IO_WORKSPACE_ID'],
            'admin_note' => 'Future option for approved reporting exports across leads, SEO, campaign, and operations dashboards.',
            'guardrail' => 'No private lead export or external sync until field mapping, retention, owner, and rollback rules are approved.',
        ],
        'alhena_ai' => [
            'label' => 'Alhena AI',
            'category' => 'AI enrichment and assistant research',
            'required_env' => ['ALHENA_AI_API_KEY'],
            'required_values' => [
                'ALHENA_AI_API_KEY' => env('ALHENA_AI_API_KEY'),
            ],
            'optional_env' => ['ALHENA_AI_BASE_URL'],
            'admin_note' => 'Future AI enrichment placeholder for reviewed internal analysis only.',
            'guardrail' => 'Do not route customer data, recruitment data, or attachments to external AI without privacy approval.',
        ],
        'b12_website_generator' => [
            'label' => 'B12 Website Generator',
            'category' => 'Website content and landing-page ideation',
            'required_env' => ['B12_API_KEY'],
            'required_values' => [
                'B12_API_KEY' => env('B12_API_KEY'),
            ],
            'optional_env' => ['B12_BASE_URL'],
            'admin_note' => 'Future ideation-only tool for reviewed website content concepts, not a replacement for the current Laravel structure.',
            'guardrail' => 'Do not generate or deploy alternate websites, duplicate pages, slugs, redirects, or public content automatically.',
        ],
        'zoho_crm' => [
            'label' => 'Zoho CRM',
            'category' => 'CRM integration readiness',
            'required_env' => ['ZOHO_CLIENT_ID', 'ZOHO_CLIENT_SECRET', 'ZOHO_REFRESH_TOKEN'],
            'required_values' => [
                'ZOHO_CLIENT_ID' => env('ZOHO_CLIENT_ID'),
                'ZOHO_CLIENT_SECRET' => env('ZOHO_CLIENT_SECRET'),
                'ZOHO_REFRESH_TOKEN' => env('ZOHO_REFRESH_TOKEN'),
            ],
            'optional_env' => ['ZOHO_ORG_ID', 'ZOHO_BASE_URL'],
            'admin_note' => 'Future approved CRM sync for qualified PSFM leads, client accounts, and follow-up stages.',
            'guardrail' => 'Review field mapping, consent, duplicate policy, and rollback before any lead/client export.',
        ],
        'close_crm' => [
            'label' => 'Close CRM',
            'category' => 'Sales pipeline integration readiness',
            'required_env' => ['CLOSE_API_KEY'],
            'required_values' => [
                'CLOSE_API_KEY' => env('CLOSE_API_KEY'),
            ],
            'optional_env' => ['CLOSE_ORGANIZATION_ID'],
            'admin_note' => 'Future reviewed sales pipeline option for corporate enquiries, quotations, and follow-up tasks.',
            'guardrail' => 'Do not auto-create or auto-email leads without sales manager approval and duplicate controls.',
        ],
        'airtable' => [
            'label' => 'Airtable',
            'category' => 'Controlled export and operations tracking readiness',
            'required_env' => ['AIRTABLE_TOKEN', 'AIRTABLE_BASE_ID'],
            'required_values' => [
                'AIRTABLE_TOKEN' => env('AIRTABLE_TOKEN'),
                'AIRTABLE_BASE_ID' => env('AIRTABLE_BASE_ID'),
            ],
            'optional_env' => ['AIRTABLE_LEADS_TABLE_ID', 'AIRTABLE_OPERATIONS_TABLE_ID'],
            'admin_note' => 'Future controlled export for approved operational trackers, not the primary CRM database.',
            'guardrail' => 'Never export private leads, salary, attachments, or HR data without explicit approval and field minimization.',
        ],
        'notion' => [
            'label' => 'Notion',
            'category' => 'Documentation and reviewed workflow readiness',
            'required_env' => ['NOTION_API_KEY', 'NOTION_DATABASE_ID'],
            'required_values' => [
                'NOTION_API_KEY' => env('NOTION_API_KEY'),
                'NOTION_DATABASE_ID' => env('NOTION_DATABASE_ID'),
            ],
            'database_id' => env('NOTION_DATABASE_ID'),
            'qa_properties' => [
                'title' => env('NOTION_QA_TITLE_PROPERTY', 'Name'),
                'external_key' => env('NOTION_QA_EXTERNAL_KEY_PROPERTY', 'External Key'),
                'status' => env('NOTION_QA_STATUS_PROPERTY', 'Status'),
                'subsystem' => env('NOTION_QA_SUBSYSTEM_PROPERTY', 'Subsystem'),
            ],
            'optional_env' => ['NOTION_WORKSPACE_ID', 'NOTION_QA_TITLE_PROPERTY', 'NOTION_QA_EXTERNAL_KEY_PROPERTY', 'NOTION_QA_STATUS_PROPERTY', 'NOTION_QA_SUBSYSTEM_PROPERTY'],
            'admin_note' => 'Future documentation workspace for approved SOPs, proposals, content calendars, and handover notes.',
            'guardrail' => 'Do not sync customer data, HR records, or payroll data unless a reviewed documentation policy is approved.',
        ],
        'backlink_prospect_review' => [
            'label' => 'Backlink Prospect Review',
            'category' => 'SEO authority workflow readiness',
            'required_env' => [],
            'required_values' => [],
            'optional_env' => ['PSFM_BACKLINK_REVIEW_OWNER'],
            'admin_note' => 'Review-only workflow for citation, directory, partner, PR, and case-study opportunities.',
            'guardrail' => 'No automated backlink creation, mass posting, paid link claims, fake profiles, or spam outreach.',
        ],
    ],
];
