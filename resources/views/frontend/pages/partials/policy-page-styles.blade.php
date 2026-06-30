<style>
    .psfm-policy-section {
        background:
            linear-gradient(180deg, #f8fafc 0%, #ffffff 48%, #f8fafc 100%);
        padding: 72px 0 84px;
    }

    .psfm-policy-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 32px;
        align-items: start;
    }

    .psfm-policy-card,
    .psfm-policy-aside {
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 18px 52px rgba(15, 23, 42, 0.08);
    }

    .psfm-policy-card {
        min-width: 0;
        padding: clamp(24px, 4vw, 48px);
    }

    .psfm-policy-kicker {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #c9151d;
        font-size: 0.76rem;
        font-weight: 900;
        letter-spacing: 0;
        text-transform: uppercase;
    }

    .psfm-policy-kicker::before {
        content: "";
        width: 26px;
        height: 3px;
        border-radius: 999px;
        background: #c9151d;
    }

    .psfm-policy-intro {
        max-width: 780px;
        margin-top: 12px;
        color: #475569;
        font-size: 1.02rem;
        line-height: 1.75;
    }

    .policy-content {
        color: #334155;
        font-size: 1rem;
        line-height: 1.78;
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .policy-content > :first-child {
        margin-top: 0;
    }

    .policy-content h2 {
        margin: 30px 0 16px;
        color: #0f172a;
        font-size: clamp(1.45rem, 2vw, 2rem);
        line-height: 1.25;
        letter-spacing: 0;
    }

    .policy-content h3 {
        margin: 28px 0 12px;
        color: #192e3f;
        font-size: clamp(1.08rem, 1.5vw, 1.28rem);
        line-height: 1.35;
        letter-spacing: 0;
    }

    .policy-content p,
    .policy-content li {
        color: #475569;
    }

    .policy-content a {
        color: #c9151d;
        font-weight: 800;
        text-decoration: underline;
        text-decoration-thickness: 1px;
        text-underline-offset: 3px;
    }

    .psfm-policy-aside {
        position: sticky;
        top: 108px;
        padding: 24px;
    }

    .psfm-policy-aside h2 {
        margin: 0 0 10px;
        color: #0f172a;
        font-size: 1.1rem;
        line-height: 1.3;
    }

    .psfm-policy-aside p {
        margin: 0;
        color: #64748b;
        font-size: 0.94rem;
        line-height: 1.65;
    }

    .psfm-policy-action-list {
        display: grid;
        gap: 10px;
        margin-top: 20px;
    }

    .psfm-policy-action-list a {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-width: 0;
        min-height: 44px !important;
        padding: 11px 14px;
        border-radius: 999px;
        background: #192e3f;
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 900;
        line-height: 1.2;
        text-align: center;
        overflow-wrap: anywhere;
    }

    .psfm-policy-action-list a bdi {
        min-width: 0;
        direction: ltr;
        unicode-bidi: isolate;
        overflow-wrap: anywhere;
    }

    .psfm-policy-action-list a:first-child {
        background: #c9151d;
    }

    .psfm-policy-meta {
        display: grid;
        gap: 10px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid rgba(15, 23, 42, 0.08);
    }

    .psfm-policy-meta span {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #475569;
        font-size: 0.9rem;
        line-height: 1.45;
    }

    .psfm-policy-meta i {
        flex: 0 0 auto;
        margin-top: 3px;
        color: #c9151d;
    }

    html[dir="rtl"] .psfm-policy-kicker::before {
        order: 2;
    }

    html[dir="rtl"] .psfm-policy-card,
    html[dir="rtl"] .psfm-policy-aside,
    html[dir="rtl"] .policy-content {
        text-align: right;
    }

    html[dir="rtl"] .psfm-policy-meta span {
        flex-direction: row-reverse;
    }

    @media (max-width: 1199.98px) {
        .psfm-policy-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .psfm-policy-aside {
            position: static;
        }
    }

    @media (max-width: 991.98px) {
        .psfm-policy-section {
            padding: 56px 0 96px;
        }

        .site-breadcrumb .breadcrumb-title {
            font-size: clamp(1.7rem, 8vw, 2.35rem);
            line-height: 1.18;
        }
    }

    @media (max-width: 575.98px) {
        .psfm-policy-section {
            padding-top: 42px;
        }

        .psfm-policy-card,
        .psfm-policy-aside {
            border-radius: 6px;
        }

        .psfm-policy-card {
            padding: 22px 18px;
        }

        .psfm-policy-aside {
            padding: 20px 18px;
        }

        .psfm-policy-action-list a {
            width: 100%;
            min-height: 46px;
            white-space: normal;
        }
    }
</style>
