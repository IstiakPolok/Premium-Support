<style>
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

    .portal-hero {
        align-items: center;
        background: linear-gradient(135deg, #07172c, #111827 58%, #ED1C24);
        border-radius: 14px;
        color: #ffffff;
        display: flex;
        gap: 1rem;
        justify-content: space-between;
        padding: clamp(1.15rem, 2vw, 2rem);
    }

    .portal-eyebrow {
        color: rgba(255, 255, 255, .72);
        display: block;
        font-size: .76rem;
        font-weight: 900;
        letter-spacing: .08em;
        margin-bottom: .45rem;
        text-transform: uppercase;
    }

    .portal-hero p {
        color: rgba(255, 255, 255, .8);
        max-width: 760px;
    }

    .portal-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .6rem;
        justify-content: flex-end;
    }

    .portal-metric-card,
    .portal-detail-grid > div,
    .portal-action-item,
    .portal-mini-row {
        background: #ffffff;
        border: 1px solid #e8edf5;
        border-radius: 10px;
    }

    .portal-metric-card {
        display: grid;
        gap: .35rem;
        min-height: 112px;
        padding: 1rem;
    }

    .portal-metric-card span,
    .portal-detail-grid span {
        color: #64748b;
        font-size: .75rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .portal-metric-card strong {
        color: #111827;
        font-size: 1.22rem;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .portal-quick-link-grid {
        display: grid;
        gap: .85rem;
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .portal-quick-link-card {
        align-items: center;
        background: #ffffff;
        border: 1px solid #e8edf5;
        border-radius: 8px;
        color: #111827;
        display: flex;
        gap: .8rem;
        min-height: 92px;
        padding: .9rem;
        text-decoration: none;
        transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease;
    }

    .portal-quick-link-card:hover {
        border-color: rgba(237, 28, 36, .28);
        box-shadow: 0 14px 30px rgba(7, 23, 44, .08);
        color: #111827;
        transform: translateY(-1px);
    }

    .portal-quick-link-icon {
        align-items: center;
        background: #fff4f5;
        border-radius: 8px;
        color: #ED1C24;
        display: inline-flex;
        flex: 0 0 auto;
        height: 42px;
        justify-content: center;
        width: 42px;
    }

    .portal-quick-link-card strong,
    .portal-quick-link-card small {
        display: block;
    }

    .portal-quick-link-card strong {
        font-weight: 900;
    }

    .portal-quick-link-card small {
        color: #64748b;
        line-height: 1.35;
        margin-top: .15rem;
    }

    .portal-detail-grid {
        display: grid;
        gap: .75rem;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .portal-detail-grid > div {
        display: grid;
        gap: .25rem;
        min-width: 0;
        padding: .85rem;
    }

    .portal-detail-grid strong {
        color: #111827;
        overflow-wrap: anywhere;
    }

    .portal-action-list {
        display: grid;
        gap: .75rem;
    }

    .portal-action-item {
        align-items: flex-start;
        display: flex;
        gap: .65rem;
        padding: .85rem;
    }

    .portal-mini-row {
        align-items: center;
        display: flex;
        gap: .8rem;
        justify-content: space-between;
        margin-bottom: .55rem;
        padding: .7rem .8rem;
    }

    .portal-mini-row span {
        color: #64748b;
        text-align: right;
    }

    @media (max-width: 767.98px) {
        .portal-hero {
            align-items: stretch;
            flex-direction: column;
        }

        .portal-hero-actions {
            justify-content: stretch;
        }

        .portal-hero-actions .btn {
            flex: 1 1 100%;
        }

        .portal-quick-link-grid {
            grid-template-columns: 1fr;
        }

        .portal-detail-grid {
            grid-template-columns: 1fr;
        }

        .portal-mini-row {
            align-items: flex-start;
            flex-direction: column;
        }

        .portal-mini-row span {
            text-align: left;
        }
    }
</style>
