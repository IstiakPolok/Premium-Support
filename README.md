# Premium Support Facility Management Ltd

Corporate website and admin system for Premium Support Facility Management Ltd (PSFM), Saudi Arabia.

## Campaign Concept Studio

The Campaign Concept Studio is an internal admin tool at:

```text
/admin/dashboard/campaign-studio
```

It lets an authorized admin enter a campaign brief, audience, product details, tone, and channels. The Laravel server calls the OpenAI Responses API and returns:

- A concise campaign concept
- Three headline and body copy variants
- A launch checklist
- Image prompts
- Generated campaign direction images

### Client and Server Boundary

- The browser sends only campaign form fields to Laravel.
- `OPENAI_API_KEY` is read only on the server from environment configuration.
- Campaign prompt orchestration lives in `app/Services/CampaignStudioService.php`; shared OpenAI Responses HTTP calls are centralized in `app/Services/OpenAiResponsesClient.php`.
- The UI is rendered by `resources/views/backend/campaign-studio/index.blade.php`.
- Routes are protected under the existing admin dashboard middleware and campaign studio permissions.

### Environment Setup

Add these values to the deployment environment:

```env
OPENAI_API_KEY=
OPENAI_RESPONSES_ENDPOINT=https://api.openai.com/v1/responses
CAMPAIGN_STUDIO_ENABLED=true
CAMPAIGN_STUDIO_TEXT_MODEL=gpt-5.5
CAMPAIGN_STUDIO_IMAGE_MODEL=gpt-image-2
CAMPAIGN_STUDIO_TIMEOUT=45
CAMPAIGN_STUDIO_IMAGE_COUNT=2
CAMPAIGN_STUDIO_IMAGE_SIZE=1024x1024
CAMPAIGN_STUDIO_IMAGE_QUALITY=medium
```

### Install and Run

```bash
composer install
npm install
php artisan key:generate
npm run build
php -S 127.0.0.1:8096 server-router.php
```

For local frontend development, run Vite separately:

```bash
npm run dev
```

### Deployment Notes

- Set `OPENAI_API_KEY` in the hosting environment, not in browser code.
- Run `php artisan optimize:clear` after changing environment values.
- If config is cached in production, run `php artisan config:cache`.
- Grant admins `campaign_studio.view` and `campaign_studio.manage`, or use a role preset that includes those permissions.

### Adjusting Models, Prompt, and Images

- Text model: `CAMPAIGN_STUDIO_TEXT_MODEL` or `config/campaign_studio.php`
- Image model: `CAMPAIGN_STUDIO_IMAGE_MODEL`
- Image count, size, quality, and timeout: `config/campaign_studio.php`
- Prompt rules and output schema: `app/Services/CampaignStudioService.php`

### Validation Plan

- Confirm `/admin/dashboard/campaign-studio` requires admin login and campaign permissions.
- Submit an empty form and confirm validation feedback appears.
- Submit a valid brief and confirm concept, three variants, checklist, prompts, and images render.
- Temporarily remove `OPENAI_API_KEY` and confirm the UI shows a safe configuration error.
- Run `php artisan test --filter=CampaignStudioTest` and `npm run build`.

## Public PSFM AI Assistant

The public website assistant is the existing single floating widget loaded from the frontend layout. It uses:

- Routes: `POST /ai-assistant/message` and `POST /ai-assistant/lead`
- Frontend: `resources/views/frontend/layouts/ai-assistant.blade.php`, `public/frontend/assets/js/psfm-ai-assistant.js`, and `public/frontend/assets/css/psfm-ai-assistant.css`
- Backend: `app/Http/Controllers/Frontend/AiAssistantController.php` and `app/Services/PsfmAiAssistantService.php`
- Storage: existing `contacts` records, mirrored into the CRM `leads` model through `LeadCaptureService`

### Public Assistant Environment

```env
OPENAI_API_KEY=
OPENAI_RESPONSES_ENDPOINT=https://api.openai.com/v1/responses
PSFM_AI_AGENT_ENABLED=true
PSFM_AI_MODEL=gpt-5.5
PSFM_NOTIFICATION_EMAIL=info@psfm-sa.com
PSFM_PHONE_NUMBER=
```

- `OPENAI_API_KEY` is server-only and must not be exposed in frontend code.
- `PSFM_NOTIFICATION_EMAIL` receives completed website assistant enquiries and defaults to `info@psfm-sa.com`.
- `PSFM_PHONE_NUMBER` controls the assistant WhatsApp CTA. Leave blank to use the existing PSFM WhatsApp number from `config/psfm.php`.
- The assistant supports English and Arabic only, with Arabic messages displayed RTL.
