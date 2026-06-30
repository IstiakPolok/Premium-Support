<style>
    :root {
        --psfm-admin-navy: #07172c;
        --psfm-admin-steel: #102847;
        --psfm-admin-red: #ED1C24;
        --psfm-admin-soft: #f6f8fb;
        --psfm-admin-line: #e6ebf2;
        --psfm-admin-muted: #64748b;
    }

    .media-health-table-wrap {
        border-radius: .9rem;
        overflow-x: auto;
    }

    .media-health-issues-table {
        min-width: 1450px;
        table-layout: fixed;
    }

    .media-health-issues-table td,
    .media-health-issues-table th {
        max-width: none;
        vertical-align: top;
        white-space: normal;
        word-break: normal;
        overflow-wrap: anywhere;
    }

    .media-health-page-col {
        width: 220px;
    }

    .media-health-issue-col {
        width: 250px;
    }

    .media-health-impact-col {
        width: 250px;
    }

    .media-health-fix-col {
        width: 260px;
    }

    .media-health-reuse-col {
        width: 230px;
    }

    .media-health-status-col {
        width: 200px;
    }

    .media-health-actions-col {
        width: 210px;
    }

    .media-health-issue-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 64px;
        padding: .38rem .7rem;
        white-space: nowrap;
        word-break: normal;
    }

    .media-health-action-stack {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: .45rem;
    }

    .media-health-action-stack .btn,
    .media-health-action-stack .badge {
        justify-content: center;
        white-space: normal;
        width: 100%;
    }

    .media-health-pagination {
        overflow-x: auto;
    }

    .media-health-pagination .pagination {
        flex-wrap: wrap;
        gap: .25rem;
        justify-content: center;
        margin-bottom: 0;
    }

    .media-health-pagination .page-link {
        align-items: center;
        display: inline-flex;
        justify-content: center;
        min-height: 38px;
        min-width: 42px;
        padding: .45rem .7rem;
    }

    body {
        background: var(--psfm-admin-soft);
        color: #172033;
        font-feature-settings: "kern";
    }

    .psfm-admin-shell {
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }

    #page-content {
        background:
            radial-gradient(circle at top right, rgba(237, 28, 36, 0.05), transparent 30%),
            linear-gradient(180deg, #f8fafc 0%, #ffffff 42%, #f6f8fb 100%);
        flex: 1 1 auto;
        min-height: 100vh;
        min-width: 0;
        width: calc(100% - 15.625rem);
    }

    .header .navbar-default {
        backdrop-filter: blur(14px);
        background: rgba(255, 255, 255, .92);
        border-bottom: 1px solid rgba(226, 232, 240, .9);
        min-height: 68px;
        padding-inline: 1rem;
        position: sticky;
        top: 0;
        z-index: 1020;
    }

    #nav-toggle {
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e6ebf2;
        border-radius: .7rem;
        color: var(--psfm-admin-steel);
        display: inline-flex;
        height: 40px;
        justify-content: center;
        padding: 0;
        text-decoration: none;
        width: 40px;
    }

    #nav-toggle:hover {
        background: #fff4f5;
        color: var(--psfm-admin-red);
    }

    .admin-topbar-context {
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e6ebf2;
        border-radius: 999px;
        gap: .35rem;
        min-height: 42px;
        padding: .25rem .35rem .25rem .9rem;
    }

    .admin-topbar-label {
        color: #64748b;
        font-size: .74rem;
        font-weight: 900;
        letter-spacing: .08em;
        margin-right: .25rem;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .admin-topbar-link {
        align-items: center;
        border-radius: 999px;
        color: #102847;
        display: inline-flex;
        font-size: .82rem;
        font-weight: 800;
        gap: .32rem;
        min-height: 32px;
        padding: .35rem .65rem;
        text-decoration: none;
        transition: background-color .16s ease, color .16s ease;
        white-space: nowrap;
    }

    .admin-topbar-link:hover {
        background: #ffffff;
        color: var(--psfm-admin-red);
        box-shadow: 0 6px 16px rgba(7, 23, 44, .06);
    }

    .admin-ai-assistant-toggle {
        align-items: center;
        background:
            linear-gradient(135deg, #07172c, #102847),
            radial-gradient(circle at top right, rgba(237, 28, 36, .26), transparent 40%);
        border: 1px solid rgba(237, 28, 36, .18);
        border-radius: 999px;
        box-shadow: 0 12px 28px rgba(7, 23, 44, .14);
        color: #ffffff;
        display: inline-flex;
        gap: .6rem;
        min-height: 44px;
        padding: .35rem .75rem .35rem .45rem;
    }

    .admin-ai-assistant-toggle:hover,
    .admin-ai-assistant-toggle:focus {
        color: #ffffff;
        transform: translateY(-1px);
    }

    .admin-ai-assistant-icon,
    .admin-ai-assistant-item-icon {
        align-items: center;
        display: inline-flex;
        flex: 0 0 auto;
        justify-content: center;
    }

    .admin-ai-assistant-icon {
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 999px;
        height: 34px;
        width: 34px;
    }

    .admin-ai-assistant-copy {
        display: grid;
        line-height: 1.1;
        text-align: left;
    }

    .admin-ai-assistant-copy strong {
        font-size: .82rem;
        font-weight: 900;
    }

    .admin-ai-assistant-copy small {
        color: rgba(255, 255, 255, .7);
        font-size: .68rem;
        font-weight: 700;
    }

    .admin-ai-assistant-chevron {
        color: rgba(255, 255, 255, .72);
        font-size: .7rem;
    }

    .admin-ai-assistant-mobile-toggle {
        align-items: center;
        background: linear-gradient(135deg, #07172c, #102847);
        border: 1px solid rgba(237, 28, 36, .22);
        border-radius: 999px;
        box-shadow: 0 10px 22px rgba(7, 23, 44, .16);
        color: #ffffff;
        display: inline-flex;
        height: 44px;
        justify-content: center;
        padding: 0;
        width: 44px;
    }

    .admin-ai-assistant-mobile-toggle:hover,
    .admin-ai-assistant-mobile-toggle:focus {
        color: #ffffff;
        transform: translateY(-1px);
    }

    .admin-ai-assistant-menu {
        border: 1px solid #e6ebf2;
        border-radius: 1rem;
        box-shadow: 0 24px 60px rgba(7, 23, 44, .18);
        max-height: min(720px, calc(100vh - 88px));
        min-width: 420px;
        overflow-y: auto;
        padding: .85rem;
    }

    .admin-ai-assistant-header {
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        border: 1px solid #eef2f7;
        border-radius: .9rem;
        margin-bottom: .8rem;
        padding: .9rem;
    }

    .admin-ai-assistant-header h2 {
        color: #07172c;
        font-weight: 900;
    }

    .admin-ai-assistant-header p,
    .admin-ai-assistant-footer {
        color: var(--psfm-admin-muted);
        font-size: .82rem;
        line-height: 1.45;
    }

    .admin-ai-assistant-group {
        margin-top: .75rem;
    }

    .admin-ai-assistant-group-title {
        color: #7f1d1d;
        display: block;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .08em;
        margin: 0 0 .4rem .15rem;
        text-transform: uppercase;
    }

    .admin-ai-assistant-item {
        align-items: flex-start;
        border: 1px solid transparent;
        border-radius: .85rem;
        color: #172033;
        display: flex;
        gap: .7rem;
        padding: .72rem;
        text-decoration: none;
    }

    .admin-ai-assistant-item:hover {
        background: #fff4f5;
        border-color: rgba(237, 28, 36, .16);
        color: #172033;
    }

    .admin-ai-assistant-item-icon {
        background: #f8fafc;
        border-radius: .75rem;
        color: var(--psfm-admin-red);
        height: 36px;
        margin-top: .1rem;
        width: 36px;
    }

    .admin-ai-assistant-item strong,
    .admin-ai-assistant-item small {
        display: block;
    }

    .admin-ai-assistant-item strong {
        font-size: .88rem;
        font-weight: 900;
    }

    .admin-ai-assistant-item small {
        color: var(--psfm-admin-muted);
        font-size: .76rem;
        line-height: 1.35;
        margin-top: .12rem;
    }

    .admin-ai-assistant-footer {
        background: #f8fafc;
        border: 1px dashed #d8dee8;
        border-radius: .85rem;
        margin-top: .8rem;
        padding: .8rem;
    }

    .container-fluid {
        max-width: 1640px;
    }

    @media (min-width: 768px) {
        .psfm-admin-shell #page-content {
            min-width: 0 !important;
            width: calc(100vw - 15.625rem) !important;
        }

        .psfm-admin-shell #db-wrapper.toggled #page-content {
            width: 100vw !important;
        }
    }

    .pb-3.mb-3.border-bottom.d-md-flex {
        align-items: center !important;
        background:
            linear-gradient(135deg, #ffffff, #f8fafc),
            radial-gradient(circle at top right, rgba(237, 28, 36, .08), transparent 38%);
        border: 1px solid #e6ebf2 !important;
        border-radius: 1rem;
        box-shadow: 0 12px 28px rgba(7, 23, 44, .045);
        margin-bottom: 1.15rem !important;
        padding: 1rem 1.1rem !important;
    }

    .pb-3.mb-3.border-bottom.d-md-flex h1,
    .pb-3.mb-3.border-bottom.d-md-flex .h2 {
        color: #07172c;
        font-size: clamp(1.35rem, 1.8vw, 1.85rem);
        font-weight: 900;
        letter-spacing: 0;
        line-height: 1.15;
        margin-bottom: .25rem;
    }

    .card {
        border: 1px solid var(--psfm-admin-line);
        border-radius: .9rem;
        box-shadow: 0 12px 28px rgba(7, 23, 44, .05);
        transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }

    .card:hover {
        border-color: #dbe4f0;
        box-shadow: 0 16px 34px rgba(7, 23, 44, .075);
    }

    .card-header {
        background: #ffffff;
        border-bottom-color: var(--psfm-admin-line);
        border-radius: .9rem .9rem 0 0 !important;
        padding: .95rem 1rem;
    }

    .card-header h1,
    .card-header h2,
    .card-header h3,
    .card-header h4,
    .card-header h5,
    .card-header h6 {
        color: #0f172a;
        font-weight: 900;
        letter-spacing: 0;
    }

    .card-body {
        padding: 1.05rem;
    }

    .card-footer {
        border-top-color: var(--psfm-admin-line);
        border-radius: 0 0 .9rem .9rem !important;
    }

    .breadcrumb {
        --bs-breadcrumb-divider-color: #94a3b8;
        margin-bottom: 0;
    }

    .breadcrumb-item,
    .breadcrumb-item.active {
        color: #64748b;
        font-size: .82rem;
        font-weight: 700;
    }

    .breadcrumb a {
        color: var(--psfm-admin-steel);
        font-weight: 700;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        color: var(--psfm-admin-red);
    }

    .btn {
        border-radius: .55rem;
        font-weight: 700;
        line-height: 1.25;
        min-height: 36px;
        white-space: normal;
    }

    .btn-sm {
        min-height: 32px;
    }

    .btn-primary,
    .btn-danger {
        box-shadow: 0 8px 18px rgba(237, 28, 36, .13);
    }

    .btn-outline-primary {
        border-color: rgba(237, 28, 36, .42);
        color: #b91c1c;
    }

    .btn-outline-primary:hover,
    .btn-outline-primary:focus {
        background: var(--psfm-admin-red);
        border-color: var(--psfm-admin-red);
        color: #ffffff;
    }

    .form-control,
    .form-select {
        border-color: #dbe3ee;
        border-radius: .6rem;
        min-height: 40px;
    }

    textarea.form-control {
        min-height: 110px;
    }

    input[type="file"].form-control {
        align-items: center;
        display: flex;
        padding: .48rem .75rem;
    }

    .form-label,
    label {
        color: #334155;
        font-weight: 800;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: rgba(237, 28, 36, .45);
    }

    .table {
        vertical-align: middle;
    }

    .table-responsive {
        border-radius: .85rem;
    }

    .table > :not(caption) > * > * {
        border-bottom-color: #eef2f7;
        padding: .85rem .9rem;
    }

    .table th {
        background: #f8fafc;
        color: #475569;
        font-size: .76rem;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .table td {
        color: #1f2937;
    }

    .table tbody tr {
        transition: background-color .14s ease;
    }

    .table tbody tr:hover {
        background: #fff7f7;
    }

    .table img {
        border-radius: .65rem;
        max-height: 64px;
        object-fit: cover;
    }

    .badge {
        border-radius: 999px;
        font-weight: 800;
        line-height: 1.25;
        white-space: normal;
    }

    .admin-safe-badge {
        align-items: center;
        flex: 0 0 auto;
        display: inline-flex;
        justify-content: center;
        min-width: 5.9rem;
        padding: .35rem .65rem;
        text-align: center;
        white-space: nowrap;
        word-break: normal;
    }

    .dropdown-menu {
        border: 1px solid #e6ebf2;
        border-radius: .8rem;
        box-shadow: 0 18px 38px rgba(7, 23, 44, .14);
        padding: .45rem;
    }

    .dropdown-item {
        border-radius: .55rem;
        font-weight: 700;
        padding: .55rem .7rem;
    }

    .dropdown-item:hover,
    .dropdown-item:focus {
        background: #fff4f5;
        color: #b91c1c;
    }

    .modal-content {
        border: 0;
        border-radius: 1rem;
        box-shadow: 0 24px 60px rgba(7, 23, 44, .24);
    }

    .modal-header,
    .modal-footer {
        border-color: #eef2f7;
    }

    .modal-title {
        color: #07172c;
        font-weight: 900;
    }

    .pagination {
        flex-wrap: wrap;
        gap: .25rem;
    }

    .page-link {
        border-color: #e2e8f0;
        border-radius: .55rem !important;
        color: #102847;
        font-weight: 800;
        min-width: 36px;
        text-align: center;
    }

    .page-item.active .page-link {
        background: var(--psfm-admin-red);
        border-color: var(--psfm-admin-red);
    }

    .input-group {
        gap: .35rem;
    }

    .input-group > .form-control,
    .input-group > .form-select,
    .input-group > .btn,
    .input-group > .input-group-text {
        border-radius: .6rem !important;
    }

    .input-group-text {
        border-color: #dbe3ee;
        font-weight: 800;
    }

    .card-header .btn.rounded-0,
    .card-header a.rounded-0 {
        border-radius: 999px !important;
    }

    .card-header .btn-sm {
        align-items: center;
        display: inline-flex;
        justify-content: center;
        margin-bottom: .25rem;
    }

    .btn-ghost {
        background: #f8fafc;
        border: 1px solid #e6ebf2;
    }

    .btn-ghost:hover {
        background: #fff4f5;
        border-color: rgba(237, 28, 36, .22);
        color: #b91c1c;
    }

    .admin-lead-card,
    .admin-contact-card,
    .admin-record-card {
        border-left: 4px solid var(--psfm-admin-red);
        overflow: hidden;
    }

    .admin-record-actions,
    .admin-filter-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
    }

    /* admin dashboard sidebar menu */
    .active_menu,
    .active_menu i {
        background: #ED1C24;
        color: #ffffff !important;
    }

    #sideNavbar li.border {
        border: none !important;
        border-bottom: 1px dotted #e2e2e2 !important;
    }

    .navbar-vertical {
        background: #ffffff;
        border-right: 1px solid #e6ebf2;
        box-shadow: 8px 0 28px rgba(7, 23, 44, .04);
    }

    .navbar-vertical .navbar-brand {
        display: flex;
        align-items: center;
        background: linear-gradient(180deg, #ffffff, #f8fafc);
        border-bottom: 1px solid #eef2f7;
        min-height: 68px;
        padding: 1rem 1.25rem;
    }

    .navbar-vertical .navbar-brand img {
        max-width: 164px;
        object-fit: contain;
    }

    #sideNavbar .navbar-heading {
        background: transparent !important;
        color: #7f1d1d !important;
        font-size: .66rem !important;
        font-weight: 900;
        letter-spacing: .09em;
        padding: .95rem 1.15rem .35rem;
        text-transform: uppercase;
    }

    #sideNavbar .nav-item.bg-dark {
        background: transparent !important;
    }

    #sideNavbar .nav-link {
        border-radius: .55rem;
        margin: .15rem .65rem;
        padding: .72rem .9rem;
        line-height: 1.25;
        overflow-wrap: anywhere;
        transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }

    #sideNavbar .nav-link:hover {
        background: #fff4f5;
        color: #0b1f33 !important;
        transform: translateX(2px);
    }

    #sideNavbar .active_menu,
    #sideNavbar .active_menu i {
        background: #ED1C24 !important;
        color: #ffffff !important;
        box-shadow: 0 10px 24px rgba(237, 28, 36, .22);
    }

    .admin-kpi-card,
    .admin-stat-card,
    .admin-leads-card {
        border-radius: .9rem;
    }

    .admin-command-hero {
        background:
            linear-gradient(135deg, rgba(7, 23, 44, .97), rgba(16, 40, 71, .94)),
            radial-gradient(circle at top right, rgba(237, 28, 36, .30), transparent 36%);
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 1.1rem;
        box-shadow: 0 22px 55px rgba(7, 23, 44, .18);
        color: #ffffff;
        overflow: hidden;
        padding: 1.25rem;
        position: relative;
    }

    .admin-command-hero::after {
        background: linear-gradient(90deg, rgba(255, 255, 255, .08), transparent);
        content: "";
        inset: auto 0 0 0;
        height: 1px;
        position: absolute;
    }

    .admin-command-copy,
    .admin-command-panel {
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: .95rem;
        padding: 1.25rem;
    }

    .admin-command-copy h1 {
        color: #ffffff;
        font-size: clamp(1.65rem, 2.5vw, 2.45rem);
        font-weight: 900;
        letter-spacing: 0;
        line-height: 1.12;
    }

    .admin-command-copy p,
    .admin-command-panel p,
    .admin-command-panel span {
        color: rgba(255, 255, 255, .78);
    }

    .admin-hero-action {
        align-items: center;
        display: inline-flex;
        gap: .25rem;
    }

    .admin-command-panel strong {
        color: #ffffff;
        display: block;
    }

    .admin-command-badge {
        align-items: center;
        background: rgba(22, 163, 74, .18);
        border: 1px solid rgba(187, 247, 208, .32);
        border-radius: 999px;
        color: #dcfce7 !important;
        display: inline-flex;
        font-size: .78rem;
        font-weight: 800;
        padding: .35rem .65rem;
        white-space: nowrap;
    }

    .admin-command-metrics {
        display: grid;
        gap: .75rem;
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .admin-command-metrics div {
        background: rgba(255, 255, 255, .09);
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: .8rem;
        padding: .75rem;
    }

    .admin-command-metrics span {
        display: block;
        font-size: .73rem;
        line-height: 1.25;
    }

    .admin-command-metrics strong {
        font-size: 1.55rem;
        line-height: 1.05;
        margin-top: .2rem;
    }

    .admin-quick-action-card {
        align-items: center;
        background: #ffffff;
        border: 1px solid #e6ebf2;
        border-radius: .95rem;
        box-shadow: 0 12px 28px rgba(7, 23, 44, .045);
        color: #172033;
        display: flex;
        gap: .85rem;
        min-height: 92px;
        padding: 1rem;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .admin-quick-action-card:hover {
        border-color: rgba(237, 28, 36, .28);
        box-shadow: 0 16px 34px rgba(7, 23, 44, .075);
        color: #172033;
        transform: translateY(-2px);
    }

    .admin-quick-action-icon {
        align-items: center;
        background: #f8fafc;
        border-radius: .85rem;
        display: inline-flex;
        flex: 0 0 auto;
        height: 46px;
        justify-content: center;
        width: 46px;
    }

    .admin-quick-action-card strong,
    .admin-quick-action-card small {
        display: block;
    }

    .admin-quick-action-card small {
        color: var(--psfm-admin-muted);
        line-height: 1.3;
        margin-top: .15rem;
    }

    .admin-kpi-card .card-body,
    .admin-stat-card .card-body {
        padding: 1rem 1.1rem;
    }

    .admin-stat-icon {
        align-items: center;
        background: #fff4f5;
        border-radius: .8rem;
        color: #ED1C24;
        display: inline-flex;
        flex: 0 0 auto;
        height: 42px;
        justify-content: center;
        width: 42px;
    }

    .admin-ai-hero {
        background:
            linear-gradient(135deg, rgba(7, 23, 44, .96), rgba(16, 40, 71, .94)),
            radial-gradient(circle at top right, rgba(237, 28, 36, .26), transparent 34%);
        border-radius: 1rem;
        color: #ffffff;
        padding: 1.35rem;
    }

    .admin-ai-hero p,
    .admin-ai-hero small {
        color: rgba(255, 255, 255, .78);
    }

    .admin-eyebrow {
        color: #fecaca;
        display: block;
        font-size: .76rem;
        font-weight: 800;
        letter-spacing: .08em;
        margin-bottom: .3rem;
        text-transform: uppercase;
    }

    .admin-readiness-meter {
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: .9rem;
        min-width: min(100%, 260px);
        padding: 1rem;
    }

    .admin-readiness-meter strong {
        display: block;
        font-size: 2rem;
        line-height: 1;
    }

    .admin-readiness-meter .progress {
        background: rgba(255, 255, 255, .18);
        height: .55rem;
    }

    .admin-readiness-meter .progress-bar {
        background: #ED1C24;
    }

    .admin-ai-card {
        border-top: 4px solid #ED1C24;
    }

    .admin-ai-assets {
        border-top: 4px solid #111827;
    }

    .admin-integration-grid {
        display: grid;
        gap: 1rem;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
    }

    .admin-readiness-summary-badges .badge {
        align-items: center;
        display: inline-flex;
        min-height: 1.65rem;
        white-space: nowrap;
    }

    .admin-integration-heading {
        min-width: 0;
    }

    .admin-integration-title {
        min-width: 0;
    }

    .admin-integration-title h3,
    .admin-integration-title span {
        overflow-wrap: anywhere;
    }

    .admin-integration-tile {
        background: #fbfcfe;
        border: 1px solid #e6ebf2;
        border-radius: .85rem;
        display: flex;
        flex-direction: column;
        min-height: 100%;
        overflow-wrap: anywhere;
        padding: 1rem;
    }

    .admin-ai-asset-tile,
    .seo-ai-asset-card {
        background: #fbfcfe;
        border: 1px solid #e6ebf2;
        border-radius: .85rem;
        padding: 1rem;
    }

    .seo-programmatic-readiness-grid > [class*="col"] {
        min-width: min(100%, 12rem);
    }

    .seo-programmatic-readiness-card,
    .seo-programmatic-readiness-card > .d-flex,
    .seo-programmatic-readiness-card strong,
    .seo-programmatic-readiness-card small {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .seo-programmatic-readiness-card .badge {
        flex: 0 0 auto;
        max-width: 100%;
        white-space: normal;
    }

    .seo-proof-grid > [class*="col"] {
        min-width: min(100%, 12rem);
    }

    .seo-proof-card,
    .seo-proof-card > .d-flex,
    .seo-proof-card strong,
    .seo-proof-card small,
    .seo-proof-card p {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .seo-proof-card .badge {
        flex: 0 0 auto;
        max-width: 100%;
        white-space: normal;
    }

    .seo-review-anchor form > .row {
        margin-left: 0;
        margin-right: 0;
    }

    .admin-ai-asset-metric {
        align-items: center;
        background: #fff4f5;
        border: 1px solid #ffd7da;
        border-radius: .8rem;
        color: #991b1b;
        display: inline-flex;
        flex: 0 0 auto;
        flex-direction: column;
        min-width: 76px;
        padding: .55rem .65rem;
        text-align: center;
    }

    .admin-ai-asset-metric strong {
        color: #ED1C24;
        font-size: 1.35rem;
        line-height: 1;
    }

    .admin-ai-asset-metric small {
        color: #6b7280;
        font-size: .7rem;
        line-height: 1.15;
        margin-top: .2rem;
    }

    .admin-ai-icon {
        align-items: center;
        background: #fff4f5;
        border-radius: .85rem;
        color: #ED1C24;
        display: inline-flex;
        flex: 0 0 auto;
        height: 44px;
        justify-content: center;
        width: 44px;
    }

    .admin-automation-priority .table td,
    .admin-backlink-table td,
    .admin-connector-table td {
        min-width: 140px;
    }

    .admin-safe-rule-list {
        display: grid;
        gap: .65rem;
        list-style: none;
        padding-left: 0;
    }

    .admin-safe-rule-list li {
        background: #f8fafc;
        border: 1px solid #e6ebf2;
        border-radius: .75rem;
        padding: .75rem .85rem .75rem 2.2rem;
        position: relative;
    }

    .admin-safe-rule-list li::before {
        align-items: center;
        background: #dcfce7;
        border-radius: 999px;
        color: #166534;
        content: "\f00c";
        display: inline-flex;
        font: var(--fa-font-solid);
        height: 22px;
        justify-content: center;
        left: .75rem;
        position: absolute;
        top: .72rem;
        width: 22px;
    }

    .admin-health-pill {
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e6ebf2;
        border-radius: .85rem;
        display: flex;
        gap: .75rem;
        justify-content: space-between;
        min-height: 58px;
        padding: .85rem 1rem;
    }

    .admin-sales-card,
    .admin-domain-card,
    .admin-report-card,
    .admin-mini-metric,
    .admin-smart-option {
        background: #fbfcfe;
        border: 1px solid #e6ebf2;
        border-radius: .85rem;
    }

    .admin-sales-card,
    .admin-domain-card,
    .admin-report-card {
        color: #172033;
        display: flex;
        flex-direction: column;
        gap: .45rem;
        padding: 1rem;
    }

    .admin-sales-card:hover,
    .admin-domain-card:hover,
    .admin-report-card:hover {
        border-color: #ED1C24;
        color: #172033;
        transform: translateY(-1px);
    }

    .admin-sales-card strong,
    .admin-domain-card strong,
    .admin-report-card strong {
        color: #111827;
        display: block;
        font-size: 1.9rem;
        line-height: 1;
    }

    .admin-sales-card span:not(.badge),
    .admin-domain-card p,
    .admin-report-card small {
        color: #64748b;
        font-size: .82rem;
        line-height: 1.35;
        margin: 0;
    }

    .admin-sales-card small,
    .admin-domain-card small {
        color: #ED1C24;
        font-weight: 800;
    }

    .admin-smart-option-list {
        display: grid;
        gap: .75rem;
    }

    .admin-smart-option {
        padding: .85rem;
    }

    .admin-mini-metric {
        display: grid;
        gap: .2rem;
        min-height: 82px;
        padding: .9rem;
    }

    .admin-mini-metric span {
        color: #64748b;
        font-size: .75rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .admin-mini-metric strong {
        color: #111827;
        font-size: 1.75rem;
        line-height: 1;
    }

    .admin-site-status-list {
        display: grid;
        gap: .65rem;
    }

    .admin-site-status-row {
        align-items: center;
        background: #fbfcfe;
        border: 1px solid #e6ebf2;
        border-radius: .85rem;
        display: flex;
        gap: .75rem;
        justify-content: space-between;
        padding: .85rem;
    }

    .admin-site-status-row span:not(.badge),
    .admin-site-status-row small {
        color: #64748b;
        display: block;
        font-size: .78rem;
        margin-top: .2rem;
    }

    .admin-safe-badge {
        color: #ffffff !important;
        font-weight: 800;
    }

    .admin-safe-badge.bg-warning,
    .admin-safe-badge.bg-light {
        color: #111827 !important;
    }

    .admin-logo-preview {
        background:
            linear-gradient(45deg, #f8fafc 25%, transparent 25%),
            linear-gradient(-45deg, #f8fafc 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #f8fafc 75%),
            linear-gradient(-45deg, transparent 75%, #f8fafc 75%);
        background-color: #ffffff;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0;
        background-size: 16px 16px;
    }

    .admin-status-row {
        display: grid;
        gap: .45rem;
    }

    .admin-status-row span {
        align-items: center;
        background: #f8fafc;
        border: 1px solid #eef1f5;
        border-radius: .65rem;
        display: flex;
        font-size: .82rem;
        gap: .4rem;
        justify-content: space-between;
        padding: .45rem .55rem;
    }

    .admin-quick-filters {
        border-bottom: 1px solid #eef1f5;
        padding-bottom: .75rem;
    }

    .admin-filter-chip {
        border-radius: 999px;
        font-weight: 600;
    }

    .admin-erp-quick-filters {
        border-top: 1px solid #eef1f5;
        display: grid;
        gap: .65rem;
        margin-top: 1rem;
        padding-top: .9rem;
    }

    .admin-erp-quick-filter-row {
        align-items: center;
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
    }

    .admin-erp-quick-filter-row > span {
        color: #64748b;
        flex: 0 0 128px;
        font-size: .72rem;
        font-weight: 900;
        text-transform: uppercase;
    }

    .admin-erp-quick-filter-chip {
        align-items: center;
        border: 1px solid #dbe3ee;
        border-radius: 999px;
        color: #172033;
        display: inline-flex;
        font-size: .78rem;
        font-weight: 800;
        min-height: 32px;
        padding: .35rem .7rem;
        text-decoration: none;
    }

    .admin-erp-quick-filter-chip:hover,
    .admin-erp-quick-filter-chip.active {
        background: #fff4f5;
        border-color: rgba(237, 28, 36, .28);
        color: #991b1b;
    }

    .admin-erp-results-card .card-body {
        flex: 0 0 auto;
    }

    .admin-erp-result-summary {
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e6ebf2;
        border-radius: .75rem;
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        justify-content: space-between;
        margin-top: .85rem;
        padding: .65rem .75rem;
    }

    .admin-erp-result-summary strong {
        color: #111827;
    }

    .admin-erp-filter-pill {
        align-items: center;
        background: #ffffff;
        border: 1px solid #dbe3ee;
        border-radius: 999px;
        color: #334155;
        display: inline-flex;
        font-size: .76rem;
        font-weight: 800;
        gap: .25rem;
        min-height: 28px;
        padding: .25rem .6rem;
    }

    .admin-erp-status-badge {
        border-radius: 999px;
        font-weight: 800;
        padding: .35rem .6rem;
    }

    .admin-table-wrap {
        border-radius: .9rem .9rem 0 0;
    }

    .tox-tinymce,
    .tagify {
        border-color: #dbe3ee !important;
        border-radius: .75rem !important;
        overflow: hidden;
    }

    .tox .tox-toolbar,
    .tox .tox-toolbar__primary {
        background: #f8fafc !important;
    }

    .admin-leads-table th {
        color: #4b5563;
        font-size: .76rem;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .admin-leads-table td {
        vertical-align: top;
    }

    .admin-view-lead {
        border-radius: 999px;
        font-weight: 700;
        min-width: 86px;
    }

    a:focus-visible,
    button:focus-visible,
    .btn:focus,
    .form-control:focus,
    .form-select:focus,
    #sideNavbar .nav-link:focus {
        box-shadow: 0 0 0 .18rem rgba(237, 28, 36, .18) !important;
        outline: 0;
    }

    html,
    body {
        max-width: 100%;
        overflow-x: hidden;
    }

    #db-wrapper,
    #page-content,
    .container-fluid,
    .row,
    .row > [class*="col"],
    .card,
    .card-body,
    .card-header,
    .admin-command-copy,
    .admin-command-panel,
    .admin-smart-option,
    .admin-quick-action-card,
    .admin-mini-metric {
        min-width: 0;
    }

    .header .navbar-default {
        gap: .65rem;
    }

    .header .navbar-default > .ms-auto {
        align-items: center;
        gap: .35rem;
        min-width: 0;
    }

    .admin-topbar-context {
        max-width: min(54vw, 760px);
        overflow-x: auto;
        scrollbar-width: thin;
    }

    .admin-topbar-context::-webkit-scrollbar {
        height: 4px !important;
    }

    .admin-ai-assistant-menu,
    .dropdown-menu {
        max-width: calc(100vw - 1.5rem);
    }

    .swal2-popup {
        border-radius: 1rem !important;
        max-width: min(94vw, 560px) !important;
    }

    .swal2-html-container {
        overflow-wrap: anywhere;
        text-align: left;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .card-header,
    .admin-command-copy,
    .admin-command-panel,
    .admin-smart-option,
    .admin-quick-action-card,
    .admin-mini-metric,
    .table td {
        overflow-wrap: anywhere;
    }

    .display-6,
    .admin-sales-card strong,
    .admin-domain-card strong,
    .admin-report-card strong,
    .admin-mini-metric strong,
    .admin-command-metrics strong {
        font-size: clamp(1.35rem, 2.2vw, 2rem);
        line-height: 1.1;
    }

    .card-header .d-flex,
    .pb-3.mb-3.border-bottom.d-md-flex,
    .admin-erp-result-summary,
    .admin-health-pill,
    .admin-site-status-row {
        min-width: 0;
    }

    .card-header .d-flex > *,
    .pb-3.mb-3.border-bottom.d-md-flex > *,
    .admin-health-pill > *,
    .admin-site-status-row > * {
        min-width: 0;
    }

    .btn {
        align-items: center;
        display: inline-flex;
        gap: .25rem;
        justify-content: center;
        max-width: 100%;
        text-align: center;
    }

    .btn i,
    .dropdown-item i,
    #sideNavbar .nav-link i {
        flex: 0 0 auto;
    }

    .table-responsive,
    .admin-table-wrap {
        max-width: 100%;
        overflow-x: auto;
    }

    .table {
        margin-bottom: 0;
    }

    .table td,
    .table th {
        max-width: 360px;
    }

    .table td {
        word-break: break-word;
    }

    #sideNavbar .nav-link {
        align-items: center;
        display: flex;
        gap: .35rem;
        min-height: 44px;
        white-space: normal;
    }

    #sideNavbar .nav-link i {
        margin-right: 0 !important;
        text-align: center;
        width: 1.15rem;
    }

    .navbar-vertical .navbar-brand img {
        height: auto !important;
        max-height: 40px;
        width: auto;
    }

    .admin-quick-action-card,
    .admin-smart-option {
        height: 100%;
    }

    .admin-quick-action-card > span:last-child,
    .admin-smart-option > div,
    .admin-smart-option p,
    .admin-smart-option h3 {
        min-width: 0;
    }

    .form-control,
    .form-select,
    textarea.form-control {
        max-width: 100%;
    }

    [data-theme="dark"] {
        color-scheme: dark;
        --psfm-admin-soft: #081526;
        --psfm-admin-line: #263954;
        --psfm-admin-muted: #b7c4d6;
    }

    [data-theme="dark"] body,
    [data-theme="dark"] .psfm-admin-shell {
        background: #081526 !important;
        color: #e8eef7 !important;
    }

    [data-theme="dark"] #page-content {
        background:
            radial-gradient(circle at top right, rgba(237, 28, 36, .13), transparent 30%),
            linear-gradient(180deg, #081526 0%, #0e2036 44%, #0a1729 100%) !important;
        color: #e8eef7 !important;
    }

    [data-theme="dark"] .header .navbar-default,
    [data-theme="dark"] .navbar-vertical,
    [data-theme="dark"] .dropdown-menu,
    [data-theme="dark"] .admin-ai-assistant-menu {
        background: rgba(9, 22, 39, .96) !important;
        border-color: rgba(148, 163, 184, .24) !important;
        color: #e8eef7 !important;
    }

    [data-theme="dark"] .navbar-vertical .navbar-brand,
    [data-theme="dark"] #nav-toggle,
    [data-theme="dark"] .theme-switch,
    [data-theme="dark"] .admin-ai-assistant-toggle,
    [data-theme="dark"] .admin-ai-assistant-mobile-toggle {
        background: #10243d !important;
        border-color: rgba(148, 163, 184, .28) !important;
        color: #f8fafc !important;
    }

    [data-theme="dark"] #sideNavbar .nav-link,
    [data-theme="dark"] .dropdown-item,
    [data-theme="dark"] .navbar-default a,
    [data-theme="dark"] .breadcrumb a {
        color: #dbe7f7 !important;
    }

    [data-theme="dark"] #sideNavbar .nav-link:hover,
    [data-theme="dark"] #sideNavbar .nav-link.active_menu,
    [data-theme="dark"] .dropdown-item:hover,
    [data-theme="dark"] .dropdown-item:focus {
        background: rgba(237, 28, 36, .15) !important;
        color: #ffffff !important;
    }

    [data-theme="dark"] .card,
    [data-theme="dark"] .card-body,
    [data-theme="dark"] .card-header,
    [data-theme="dark"] .admin-domain-card,
    [data-theme="dark"] .admin-command-copy,
    [data-theme="dark"] .admin-command-panel,
    [data-theme="dark"] .admin-smart-option,
    [data-theme="dark"] .admin-quick-action-card,
    [data-theme="dark"] .admin-mini-metric,
    [data-theme="dark"] .admin-leads-card,
    [data-theme="dark"] .admin-table-wrap,
    [data-theme="dark"] .modal-content,
    [data-theme="dark"] .list-group-item {
        background: #102033 !important;
        border-color: rgba(148, 163, 184, .22) !important;
        color: #e8eef7 !important;
    }

    [data-theme="dark"] .card-header.bg-white,
    [data-theme="dark"] .bg-white,
    [data-theme="dark"] .bg-light {
        background: #132844 !important;
        color: #f8fafc !important;
    }

    [data-theme="dark"] h1,
    [data-theme="dark"] h2,
    [data-theme="dark"] h3,
    [data-theme="dark"] h4,
    [data-theme="dark"] h5,
    [data-theme="dark"] h6,
    [data-theme="dark"] label,
    [data-theme="dark"] .form-label,
    [data-theme="dark"] .card-title,
    [data-theme="dark"] .text-dark,
    [data-theme="dark"] .admin-domain-card strong,
    [data-theme="dark"] .admin-report-card strong,
    [data-theme="dark"] .admin-mini-metric strong {
        color: #f8fafc !important;
    }

    [data-theme="dark"] p,
    [data-theme="dark"] small,
    [data-theme="dark"] li,
    [data-theme="dark"] .text-muted,
    [data-theme="dark"] .form-text,
    [data-theme="dark"] .admin-domain-card p,
    [data-theme="dark"] .admin-domain-card small {
        color: #b7c4d6 !important;
    }

    [data-theme="dark"] .table {
        --bs-table-bg: transparent;
        --bs-table-color: #e8eef7;
        --bs-table-border-color: rgba(148, 163, 184, .24);
        color: #e8eef7 !important;
    }

    [data-theme="dark"] .table th,
    [data-theme="dark"] .table td,
    [data-theme="dark"] .admin-leads-table th,
    [data-theme="dark"] .admin-leads-table td {
        background: transparent !important;
        border-color: rgba(148, 163, 184, .22) !important;
        color: #e8eef7 !important;
    }

    [data-theme="dark"] .table tbody tr:hover {
        background: rgba(255, 255, 255, .05) !important;
    }

    [data-theme="dark"] .form-control,
    [data-theme="dark"] .form-select,
    [data-theme="dark"] textarea.form-control,
    [data-theme="dark"] .input-group-text,
    [data-theme="dark"] .tagify,
    [data-theme="dark"] .tox-tinymce {
        background: #0a1729 !important;
        border-color: rgba(148, 163, 184, .32) !important;
        color: #f8fafc !important;
    }

    [data-theme="dark"] .form-control::placeholder,
    [data-theme="dark"] textarea.form-control::placeholder {
        color: #8ea0b8 !important;
    }

    [data-theme="dark"] .btn-outline-primary,
    [data-theme="dark"] .btn-outline-success,
    [data-theme="dark"] .btn-outline-warning,
    [data-theme="dark"] .btn-outline-danger,
    [data-theme="dark"] .btn-outline-dark,
    [data-theme="dark"] .btn-light {
        background: #10243d !important;
        color: #f8fafc !important;
    }

    [data-theme="dark"] .badge.bg-light,
    [data-theme="dark"] .badge.text-dark,
    [data-theme="dark"] .alert-light {
        background: #1b314f !important;
        border-color: rgba(148, 163, 184, .28) !important;
        color: #f8fafc !important;
    }

    [data-theme="dark"] .border,
    [data-theme="dark"] .border-bottom,
    [data-theme="dark"] .border-top {
        border-color: rgba(148, 163, 184, .24) !important;
    }

    [data-theme="dark"] a:focus-visible,
    [data-theme="dark"] button:focus-visible,
    [data-theme="dark"] .btn:focus,
    [data-theme="dark"] .form-control:focus,
    [data-theme="dark"] .form-select:focus,
    [data-theme="dark"] #sideNavbar .nav-link:focus {
        box-shadow: 0 0 0 .18rem rgba(237, 28, 36, .36) !important;
        outline: 0;
    }

    @media (max-width: 767.98px) {
        .container-fluid {
            padding-inline: .75rem !important;
        }

        #page-content,
        .psfm-admin-shell #page-content {
            width: 100vw !important;
        }

        .header .navbar-default {
            min-height: 60px;
            padding-inline: .75rem;
        }

        .header .navbar-default > .ms-auto {
            gap: .25rem;
        }

        #nav-toggle,
        .admin-ai-assistant-mobile-toggle,
        .theme-switch {
            flex: 0 0 40px;
            height: 40px;
            min-height: 40px;
            width: 40px;
        }

        .admin-command-hero {
            border-radius: .9rem;
            padding: .85rem;
        }

        .admin-command-copy,
        .admin-command-panel {
            padding: 1rem;
        }

        .admin-command-metrics {
            grid-template-columns: 1fr;
        }

        .admin-command-badge {
            white-space: normal;
        }

        .admin-ai-assistant-menu {
            border-radius: .85rem;
            max-height: calc(100vh - 76px);
            min-width: min(92vw, 360px);
            padding: .7rem;
        }

        .admin-ai-assistant-item {
            gap: .55rem;
            padding: .65rem;
        }

        .admin-ai-assistant-item-icon {
            height: 34px;
            width: 34px;
        }

        .pb-3.mb-3.border-bottom.d-md-flex {
            gap: .75rem;
        }

        h1.h2 {
            font-size: 1.35rem;
            line-height: 1.25;
        }

        .card-header {
            padding: .85rem;
        }

        .card-body {
            padding: .9rem;
        }

        .pb-3.mb-3.border-bottom.d-md-flex {
            padding: .9rem !important;
        }

        .card-header .btn,
        .admin-filter-actions .btn,
        .admin-record-actions .btn,
        .input-group .btn,
        .input-group .input-group-text {
            width: 100%;
            margin-right: 0 !important;
        }

        .input-group {
            display: grid;
            grid-template-columns: 1fr;
        }

        .form-select.w-auto {
            width: 100% !important;
        }

        .table-responsive {
            border-radius: .8rem;
            overflow-x: auto;
        }

        .table:not(.admin-leads-table):not(.admin-backlink-table) {
            min-width: 720px;
        }

        .admin-table-wrap,
        .admin-leads-card {
            overflow-x: auto;
        }

        .admin-kpi-card .card-body,
        .admin-stat-card .card-body {
            padding: .9rem;
        }

        .admin-ai-hero,
        .admin-readiness-meter,
        .admin-integration-tile {
            border-radius: .8rem;
        }

        .admin-integration-grid {
            grid-template-columns: 1fr;
        }

        .admin-leads-table,
        .admin-automation-priority .table,
        .admin-backlink-table,
        .admin-leads-table tbody,
        .admin-automation-priority .table tbody,
        .admin-backlink-table tbody,
        .admin-leads-table tr,
        .admin-automation-priority .table tr,
        .admin-backlink-table tr,
        .admin-leads-table td {
            display: block;
            width: 100%;
        }

        .admin-automation-priority .table td,
        .admin-backlink-table td {
            display: block;
            min-width: 0;
            width: 100%;
        }

        .admin-leads-table thead {
            display: none;
        }

        .admin-automation-priority .table thead,
        .admin-backlink-table thead {
            display: none;
        }

        .admin-leads-table tr {
            border-bottom: 1px solid #e5e7eb;
            padding: .85rem .75rem;
        }

        .admin-automation-priority .table tr,
        .admin-backlink-table tr {
            border-bottom: 1px solid #e5e7eb;
            display: block;
            padding: .85rem .75rem;
        }

        .admin-leads-table td {
            border: 0;
            padding: .35rem 0;
            max-width: 100%;
        }

        .admin-automation-priority .table td,
        .admin-backlink-table td {
            border: 0;
            padding: .35rem 0;
            max-width: 100%;
        }

        .admin-leads-table td::before,
        .admin-automation-priority .table td::before,
        .admin-backlink-table td::before {
            color: #6b7280;
            content: attr(data-label);
            display: block;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .04em;
            margin-bottom: .15rem;
            text-transform: uppercase;
        }

        .admin-leads-table td.text-end,
        .admin-automation-priority .table td.text-end {
            text-align: left !important;
        }

        .admin-view-lead {
            margin-top: .35rem;
            width: 100%;
        }

        .admin-quick-action-card,
        .admin-health-pill,
        .admin-site-status-row {
            align-items: flex-start;
        }

        .admin-health-pill,
        .admin-site-status-row {
            flex-direction: column;
        }

        .admin-erp-quick-filter-row > span {
            flex-basis: 100%;
        }

        .display-6,
        .admin-mini-metric strong,
        .admin-command-metrics strong {
            font-size: 1.35rem;
        }
    }

    .table.media-health-issues-table {
        min-width: 1450px;
        table-layout: fixed;
    }

    .table.media-health-issues-table td,
    .table.media-health-issues-table th {
        max-width: none;
        vertical-align: top;
        white-space: normal;
        word-break: normal;
        overflow-wrap: anywhere;
    }

    .table.media-health-issues-table .media-health-issue-badge {
        white-space: nowrap;
        word-break: normal;
    }
</style>
