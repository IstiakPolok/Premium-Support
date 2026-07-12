# Product: Premium Support Facility Management Ltd (PSFM)

PSFM is a Saudi Arabian facility management company headquartered in Al Faisaliyyah, Jeddah. This codebase is their corporate website and internal admin system.

## What it does

- **Public website** — bilingual (English/Arabic) marketing and lead-generation site for PSFM's facility management services across Saudi Arabia (facility management, manpower supply, cleaning, HVAC, MEP, civil works, etc.)
- **Admin backend** — protected admin dashboard for managing CRM leads, content, SEO, AI tools, and business operations
- **User portal** — client/employee/vendor self-service portal for invoices, documents, and requests
- **AI tooling** — integrated OpenAI-powered features including a public website assistant, Campaign Concept Studio, SEO automation, Digital Growth Intelligence, AI Agents Hub, and copyright monitoring
- **MCP server** — optional Model Context Protocol endpoint at `mcp.premium-sa.com`

## Key business domains

- **CRM / Leads** — multi-source lead capture, AI review, quality scoring, pipeline management, spam/duplicate detection
- **SEO** — bilingual (AR/EN) programmatic SEO pages, blog drafts, location-based landing pages, seo automation
- **Content** — services, blogs, projects, banners, team, clients, reviews, FAQs, page sections
- **ERP** — employees, vendors, clients, payroll, attendance, compliance documents
- **AI Agents Hub** — multiple ChatGPT workspace agents (business command, quotation/tender, operations, recruitment, procurement, compliance, social content, market intelligence, invoice collection, CRM relationship, knowledge base)

## Target audience

Saudi B2B procurement teams seeking facility management, manpower supply, cleaning, maintenance, and related services across major KSA cities.

## Primary websites

- `https://www.premium-sa.com/` (main)
- `https://www.psfm-sa.com/` (secondary)


<!-- structure -->

# Project Structure

## Root Layout

```
/
├── app/                    # Laravel application code
├── bootstrap/              # App bootstrap (app.php, providers.php)
├── config/                 # Configuration files
├── database/               # Migrations, factories, seeders
├── resources/              # Views, CSS, JS source
├── routes/                 # Route definitions
├── tests/                  # PHPUnit test suites
├── public/                 # Web root (compiled assets, index.php)
├── storage/                # Logs, cache, compiled views
├── lang/                   # Translation files (en/, ar/)
├── media/                  # User-uploaded media files (served via route, not public/)
├── backend/assets/         # Backend admin static assets (served via /backend/assets/ route)
├── frontend/assets/        # Frontend static assets
├── docs/                   # Internal runbooks, audits, planning docs
├── scripts/                # Standalone Python/PHP/PS1 maintenance scripts
├── tools/                  # Node.js agent SDK, CLI tools, audit utilities
└── .agents/                # AI agent definitions (psfm-website-health-agent)
```

## `app/` Internals

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Visitor and SEO admin controllers
│   │   ├── AdminSettings/  # Cache and sitemap settings
│   │   ├── API/            # Public REST endpoints (ServiceAPI)
│   │   ├── Auth/           # Breeze auth + Socialite
│   │   ├── Backend/        # All admin dashboard controllers
│   │   ├── Frontend/       # Public-facing page controllers
│   │   ├── Mcp/            # MCP server endpoint
│   │   ├── User/           # Portal (my dashboard, profile, security)
│   │   └── WebsiteInfo/    # About, privacy, terms, payment policy
│   ├── Middleware/         # Admin guards, permission checks, locale, visitor tracking
│   └── Requests/           # Form request validation classes
├── Jobs/                   # Queueable jobs (DeliverLeadNotification)
├── Livewire/               # Livewire components (BannerComponent, HomePage, Frontend/)
├── Mail/                   # Mailable classes
├── Models/                 # Eloquent models (71 total)
├── Providers/              # AppServiceProvider
├── Services/               # Business logic services (AI, SEO, copyright, etc.)
├── Support/                # Helper/utility classes (permissions, lead pipeline, media, etc.)
└── View/Components/        # Blade view components
```

## `resources/views/` Internals

```
resources/views/
├── backend/                # Admin dashboard Blade views (one subfolder per module)
├── frontend/               # Public website Blade views
│   ├── layouts/            # Main frontend layout (includes AI assistant widget)
│   ├── home/               # Homepage
│   ├── blog/               # Blog list + single
│   ├── service/            # Service list + single
│   ├── locations/          # Location landing pages
│   ├── pages/              # Static pages (about, contact, rfq, etc.)
│   └── seo/                # SEO-specific templates
├── livewire/               # Livewire component views
├── emails/                 # Transactional email templates
├── components/             # Shared Blade components (buttons, inputs, modals)
├── layouts/                # Auth/app shell layouts
├── auth/                   # Auth views (login, register, password reset, portal invite)
├── errors/                 # HTTP error pages (401–503)
└── website-info/           # About, privacy policy, terms, payment policy
```

## `config/` Key Files

| File | Purpose |
|---|---|
| `psfm.php` | Company contact info, service slugs, CRM config, tracking, trust signals |
| `psfm_ai.php` | OpenAI API settings, reasoning effort, retry policy |
| `psfm_integrations.php` | Workspace agent endpoints and tokens |
| `psfm_mcp.php` | MCP server settings (enabled, origin, rate limits, auth) |
| `psfm_seo.php` | SEO automation settings |
| `psfm_policies.php` | AI guardrail/policy settings |
| `campaign_studio.php` | Campaign Concept Studio model and image settings |
| `copyright_monitor.php` | Copyright monitor search provider settings |
| `domain.php` | Multi-domain/multi-site settings |

## Routes

| File | Covers |
|---|---|
| `routes/web.php` | All frontend, user portal, and admin routes |
| `routes/api.php` | REST API routes (Sanctum-protected) |
| `routes/auth.php` | Breeze auth routes |
| `routes/channels.php` | Broadcast channels |
| `routes/console.php` | Artisan console commands |

## Route Naming Conventions

- Frontend routes: `frontend_*` (e.g. `frontend_Blog_Index`)
- Backend/admin routes: `backend_*` (e.g. `backend_Leads_Index`)
- User portal routes: `user_*` (e.g. `user_My_Dashboard`)
- Admin auth: `admin_Login`, `admin_Logout`

## Middleware

| Middleware | Purpose |
|---|---|
| `admin` | Requires authenticated `Admin` guard |
| `adminPermission` | Checks `AdminPermissions::can()` against route permission map |
| `adminVisitor` | Blocks read-only visitor admins from mutations |
| `portalPasswordReset` | Forces portal users to reset temp passwords |
| `SetFrontendLocale` | Reads `site_locale` session, sets app locale (`en`/`ar`) |
| `NormalizePublicUrls` | Strips trailing slashes, enforces canonical URLs |
| `ApplyManagedRedirects` | Applies DB-stored 301 redirects |

## Permissions System

Permissions live in `app/Support/AdminPermissions.php` and `app/Support/AdminModuleRegistry.php`.

- Format: `module.action` (e.g. `leads.view`, `leads.manage`, `blogs.publish`)
- `.manage` implies `.view` and most sub-actions
- Wildcard `*` = super admin (full access)
- Predefined role presets: `super_admin`, `sales`, `operations`, `hr`, `content_editor`, `settings_manager`, `erp_admin`, etc.
- Route-to-permission mapping is automatic via `AdminPermissions::routePermission()`

## Media

Uploaded files are stored under `media/{category}/` at the project root (not inside `public/`). They are served via a dedicated route that validates category and extension before streaming the file. Protected (admin-only) media goes through `ProtectedMediaController`.

## Bilingual (i18n)

- Locales: `en` and `ar` (Arabic is RTL)
- Translation files: `lang/en/` and `lang/ar/` (also `resources/lang/`)
- Locale switching: `GET /language/{en|ar}` sets `site_locale` in session
- Many models and config arrays carry paired `_en` / `_ar` fields for bilingual content
- The AI assistant responds in the language the user writes in

## Naming Conventions

- **Controllers**: `PascalCase`, suffixed `Controller`. Backend controllers prefixed `Admin` (e.g. `AdminLeadController`)
- **Models**: `PascalCase` singular. PSFM-specific models prefixed `Psfm` (e.g. `PsfmEmployee`)
- **Services**: `PascalCase`, descriptive name + `Service` suffix
- **Support classes**: Utility helpers in `app/Support/` — not injected as services, used statically or via `app()`
- **Route names**: `PascalCase_With_Underscores` matching the section and action
- **Config keys**: `snake_case`, namespaced under `psfm_*` for project-specific config


<!-- Tech -->

# Tech Stack

## Backend

- **Framework**: Laravel 12 (PHP 8.2+)
- **Auth**: Laravel Breeze (user), custom `Admin` guard (backend), Laravel Sanctum (API), Laravel Socialite (Google OAuth, disabled by default)
- **Realtime**: Laravel Reverb (WebSockets)
- **Queue**: Database driver (jobs dispatched via `DeliverLeadNotification`)
- **ORM**: Eloquent with PSR-4 autoloading under `App\`

## Frontend

- **CSS**: Tailwind CSS v3 with `@tailwindcss/forms` plugin, Figtree font
- **JS**: Alpine.js v3, Axios, SweetAlert2
- **Build**: Vite 5 via `laravel-vite-plugin` — entry points `resources/css/app.css` and `resources/js/app.js`
- **Reactive components**: Laravel Livewire (banner, homepage components)

## Key PHP Packages

| Package | Purpose |
|---|---|
| `intervention/image` v3 | Image processing/resizing |
| `carlos-meneses/laravel-mpdf` | PDF generation |
| `spatie/laravel-sitemap` | Sitemap generation |
| `simplesoftwareio/simple-qrcode` | QR code generation |
| `jorenvanhocht/laravel-share` | Social share links |
| `jenssegers/agent` | User-agent detection |
| `kwn/number-to-words` | Number formatting |
| `laravel/pint` | PHP code style (PSR-12) |

## Key JS Packages

| Package | Purpose |
|---|---|
| `@openai/agents` | OpenAI Agents SDK (Node.js tools) |
| `zod` | Schema validation (Node.js tools) |
| `pusher-js` + `laravel-echo` | WebSocket client |

## AI Integration

- All OpenAI calls go through `app/Services/OpenAiResponsesClient.php` — the single HTTP client for the Responses API
- API key is **server-side only** — never exposed to the browser or frontend code
- Config in `config/psfm_ai.php` and `config/campaign_studio.php`
- Reasoning effort levels: `none`, `low`, `medium`, `high`, `xhigh`
- Workspace agents triggered via `config/psfm_integrations.php` endpoints

## Database

- MySQL (default), with database-backed sessions, cache, and queue
- Timezone: `Asia/Riyadh`
- Migrations in `database/migrations/`

## Mail

- Primary: Postmark (SMTP)
- Backup: Gmail/Google Workspace SMTP
- All mail classes in `app/Mail/`

## Testing

PHPUnit 11 with two suites:
- `tests/Unit/`
- `tests/Feature/` — covers auth, admin security, lead workflows, AI features, SEO, portal, MCP, and more

Tests use `APP_ENV=testing`, array cache/session/mail, sync queue.

---

## Common Commands

```bash
# Install dependencies
composer install
npm install

# Local development server
php -S 127.0.0.1:8096 server-router.php

# Frontend dev (Vite HMR)
npm run dev

# Production asset build
npm run build

# Run all tests
php artisan test

# Run a specific test
php artisan test --filter=CampaignStudioTest

# Code style fix (Pint)
./vendor/bin/pint

# Clear all caches
php artisan optimize:clear

# Rebuild config cache (production)
php artisan config:cache

# Generate sitemap
php artisan sitemap:generate   # or via admin Settings → Sitemap

# Run Node.js PSFM agent
npm run agent:psfm
npm run agent:psfm:dry-run
```
