<style>
    :root {
        --psfm-navy: #0a1628;
        --psfm-navy-soft: #10233f;
        --psfm-red: #e21f26;
        --psfm-red-dark: #c91b22;
        --psfm-red-tint: #fff1f2;
        --psfm-gold: #e21f26;
        --psfm-ink: #111827;
        --psfm-muted: #5b6575;
        --psfm-line: #e6eaf0;
        --psfm-surface: #f8fafc;
        --psfm-section: #f3f6fa;
        --psfm-footer-soft: #cbd5e1;
        --psfm-white: #ffffff;
        --psfm-radius-xl: 30px;
        --psfm-radius-lg: 22px;
        --psfm-radius-md: 16px;
        --psfm-shadow-soft: 0 18px 44px rgba(9, 21, 38, 0.08);
        --psfm-shadow-strong: 0 26px 70px rgba(9, 21, 38, 0.16);
        --psfm-fixed-header-height: 94px;
    }

    body {
        cursor: auto;
        color: var(--psfm-ink);
        background: #fff;
        padding-top: var(--psfm-fixed-header-height);
    }

    html,
    body {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    img,
    picture,
    svg,
    video,
    iframe {
        max-width: 100%;
    }

    .container,
    .container-fluid,
    .row,
    [class*="col-"] {
        min-width: 0;
    }

    body.is-rtl {
        direction: rtl;
        text-align: right;
    }

    main.main {
        margin-top: 0 !important;
    }

    header.header {
        margin-top: 0 !important;
    }

    .main-navigation {
        background: rgba(255, 255, 255, 0.97);
        border-bottom: 1px solid rgba(16, 32, 56, 0.08);
        box-shadow: 0 12px 34px rgba(9, 21, 38, 0.08);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 1080;
    }

    :target {
        scroll-margin-top: calc(var(--psfm-fixed-header-height) + 18px);
    }

    .main-navigation .navbar {
        padding: 0;
    }

    .header .navbar,
    .header .navbar.fixed-top {
        position: static !important;
        inset: auto !important;
        width: 100% !important;
        animation: none !important;
    }

    .header .navbar.fixed-top {
        background: transparent !important;
        box-shadow: none !important;
    }

    .custom-nav-shell {
        display: flex;
        align-items: center;
        gap: clamp(10px, 0.9vw, 16px);
        width: 100%;
        max-width: min(1600px, calc(100vw - 28px));
        background: transparent !important;
        border-radius: 0 !important;
        margin-top: 0 !important;
        padding: 12px clamp(12px, 1vw, 18px);
        position: relative;
        overflow: visible;
    }

    .custom-nav-shell::before {
        display: none !important;
    }

    .header-brand {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        padding: 0;
        margin: 0 !important;
        min-width: 0;
    }

    .header .navbar-brand {
        margin: 0 !important;
    }

    .header .navbar .nav-link {
        color: var(--psfm-ink);
        font-weight: 700;
        letter-spacing: 0.01em;
        text-transform: none !important;
        padding: 12px clamp(7px, 0.52vw, 10px);
        font-size: 0.91rem;
    }

    .header .navbar .nav-link.active,
    .header .navbar .nav-link:hover {
        color: var(--psfm-red);
    }

    .header .navbar-brand img {
        max-height: 48px;
        width: auto;
        max-width: 164px;
    }

    .header .navbar-collapse {
        display: flex;
        align-items: center;
        gap: clamp(8px, 0.7vw, 12px);
        flex: 1 1 auto;
        min-width: 0;
    }

    .header .navbar .dropdown-toggle::after {
        content: "+";
        border: 0;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 0.82em;
        font-weight: 800;
        line-height: 1;
        margin-inline-start: 6px;
        margin-inline-end: 0;
        vertical-align: 2px;
    }

    .header .navbar .dropdown-toggle[aria-expanded="true"]::after {
        content: "-";
    }

    .header-menu-list {
        align-items: center;
        gap: 0;
        margin-inline-end: 0;
        flex: 1 1 auto;
        justify-content: center;
        min-width: max-content;
        white-space: nowrap;
    }

    .mobile-menu-right {
        display: none;
    }

    .mobile-language-switcher {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 3px;
        border-radius: 999px;
        background: #f4f7fb;
        border: 1px solid rgba(16, 32, 56, 0.08);
        flex: 0 0 auto;
    }

    .mobile-language-switcher a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 32px;
        border-radius: 999px;
        color: var(--psfm-muted);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .mobile-language-switcher a.is-active,
    .mobile-language-switcher a:hover {
        background: #fff;
        color: var(--psfm-ink);
        box-shadow: 0 8px 16px rgba(9, 21, 38, 0.08);
    }

    .header-utility-cluster {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .header-contact-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 11px;
        border-radius: 999px;
        background: #f4f7fb;
        color: var(--psfm-ink);
        font-weight: 700;
        border: 1px solid rgba(16, 32, 56, 0.08);
        min-width: 0;
        white-space: nowrap;
    }

    .header-contact-chip i {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(226, 31, 38, 0.08);
        color: var(--psfm-red);
        flex: 0 0 auto;
    }

    .header-contact-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .header-contact-copy {
        color: var(--psfm-muted);
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .header-contact-number {
        color: var(--psfm-ink);
        font-size: 0.95rem;
        line-height: 1.2;
        white-space: nowrap;
    }

    .header .dropdown-menu {
        min-width: 0;
        width: min(360px, calc(100vw - 32px));
        max-width: 360px;
        max-height: min(76vh, 640px);
        overflow-y: auto;
        overflow-x: hidden;
        border-radius: 18px;
        border: 1px solid #e6ebf3;
        box-shadow: 0 20px 40px rgba(15, 33, 58, 0.12);
        padding: 12px;
    }

    .header .navbar .nav-item .dropdown-menu::before {
        display: none;
    }

    .header .navbar .nav-item .dropdown-menu li {
        border-bottom: none;
    }

    .header .dropdown-menu .dropdown-header {
        padding: 8px 14px 6px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--psfm-muted);
    }

    .header .dropdown-menu .dropdown-item {
        white-space: normal !important;
        display: block;
        border-radius: 12px;
        padding: 12px 14px;
        color: var(--psfm-ink);
    }

    .header .dropdown-menu .dropdown-divider {
        margin: 10px 4px;
    }

    .header .dropdown-menu .dropdown-item:hover {
        background: var(--psfm-red-tint);
        color: var(--psfm-red);
        padding-inline-start: 14px;
    }

    .header .dropdown-menu .dropdown-item.active {
        background: var(--psfm-red-tint);
        color: var(--psfm-red);
    }

    .header .header-dropdown-compact {
        width: min(260px, calc(100vw - 32px));
        max-width: 260px;
    }

    .header .dropdown-item-title {
        display: block;
        font-weight: 700;
        color: inherit;
    }

    .header .dropdown-item-copy {
        display: block;
        margin-top: 5px;
        color: var(--psfm-muted);
        font-size: 0.92rem;
        line-height: 1.55;
    }

    .header .header-btn .theme-btn {
        min-width: 124px;
        min-height: 48px;
        padding: 12px 20px;
        white-space: nowrap;
    }

    .header-quote-short {
        display: none;
    }

    .header-nav-right {
        display: flex;
        align-items: center;
        gap: clamp(7px, 0.55vw, 10px);
        flex-wrap: nowrap;
        margin-inline-start: auto;
        flex: 0 0 auto;
        min-width: max-content;
    }

    .language-switcher {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        border-radius: 999px;
        background: #f4f7fb;
        border: 1px solid rgba(16, 32, 56, 0.08);
    }

    .lang-switch-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 54px;
        min-height: 34px;
        padding: 7px 10px;
        border-radius: 999px;
        color: var(--psfm-muted);
        font-size: 0.82rem;
        font-weight: 800;
        transition: background 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
    }

    .header-top-social {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex: 0 0 auto;
    }

    .header-top-social a {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-left: 0 !important;
        background: #f4f7fb !important;
        color: var(--psfm-ink) !important;
        border: 1px solid rgba(16, 32, 56, 0.08);
        transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
    }

    .header-top-social a:hover {
        background: var(--psfm-red) !important;
        color: #fff !important;
        border-color: var(--psfm-red);
        transform: translateY(-1px);
    }

    .lang-switch-link.is-active,
    .lang-switch-link:hover {
        background: #fff;
        color: var(--psfm-ink);
        box-shadow: 0 10px 20px rgba(9, 21, 38, 0.08);
    }

    .site-title-tagline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--psfm-red);
        margin-bottom: 14px;
    }

    .site-title {
        color: var(--psfm-ink);
        font-size: clamp(2rem, 3vw, 3.15rem);
        line-height: 1.1;
        margin-bottom: 18px;
        overflow-wrap: break-word;
        word-break: normal;
        text-wrap: balance;
    }

    .site-heading p,
    .section-intro p,
    .footer-widget-box p,
    .workspace-content p,
    .seo-page p,
    .contact-form p {
        color: var(--psfm-muted);
    }

    .theme-btn,
    .theme-btn-white,
    .theme-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 48px;
        border-radius: 999px;
        padding: 12px 22px;
        font-weight: 700;
        font-size: 0.94rem;
        letter-spacing: 0.01em;
        max-width: 100%;
        white-space: normal;
        text-align: center;
        transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, color 0.25s ease, border-color 0.25s ease;
    }

    .theme-btn {
        background: var(--psfm-red);
        color: #fff;
        box-shadow: 0 18px 34px rgba(226, 31, 38, 0.18);
    }

    .theme-btn:hover {
        color: #fff;
        background: var(--psfm-red-dark);
        transform: translateY(-2px);
    }

    .theme-btn-white {
        background: transparent;
        color: var(--psfm-ink);
        border: 1px solid rgba(16, 32, 56, 0.14);
    }

    .theme-btn-white:hover {
        color: var(--psfm-red);
        border-color: rgba(226, 31, 38, 0.3);
        transform: translateY(-2px);
    }

    .hero-actions,
    .career-cta-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        max-width: 100%;
    }

    .search-popup {
        display: none !important;
    }

    .site-breadcrumb-wrapper {
        position: relative;
        min-height: clamp(240px, 23vw, 330px) !important;
        padding: clamp(62px, 6.4vw, 92px) 0 !important;
        display: flex;
        align-items: center;
        background-size: cover !important;
        background-position: center 42% !important;
    }

    .site-breadcrumb-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(9, 21, 38, 0.82), rgba(9, 21, 38, 0.54));
    }

    .site-breadcrumb-wrapper .container {
        position: relative;
        z-index: 1;
    }

    .site-breadcrumb .breadcrumb-title,
    .breadcrumb-title {
        max-width: 780px;
        line-height: 1.14;
        overflow-wrap: break-word;
        word-break: normal;
        text-wrap: balance;
    }

    .workspace-item {
        border: 1px solid var(--psfm-line) !important;
        border-radius: var(--psfm-radius-lg) !important;
        box-shadow: var(--psfm-shadow-soft);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        background: #fff;
    }

    .workspace-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--psfm-shadow-strong);
        border-color: rgba(226, 31, 38, 0.18) !important;
    }

    .workspace-img img {
        width: 100%;
        aspect-ratio: 1.35 / 1;
        object-fit: cover;
    }

    .workspace-content {
        padding: 24px;
    }

    .workspace-content h4 {
        font-size: 1.2rem;
        margin-bottom: 14px;
        overflow-wrap: anywhere;
    }

    .blog-item,
    .project-item,
    .team-item {
        height: 100%;
        min-width: 0;
    }

    .blog-title,
    .blog-title a,
    .blog-item p,
    .career-hero-panel h1,
    .career-opening-card h3,
    .career-opening-card p,
    .career-opening-meta li {
        overflow-wrap: anywhere;
    }

    .blog-item-img picture,
    .blog-detail-card > picture {
        display: block;
    }

    .blog-item-img img {
        width: 100%;
        aspect-ratio: 1.55 / 1;
        object-fit: cover;
    }

    .blog-area.pt-120 {
        padding-top: clamp(58px, 6vw, 84px) !important;
        padding-bottom: clamp(60px, 6vw, 88px);
        background: var(--psfm-surface);
    }

    .blog-item {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--psfm-line);
        border-radius: var(--psfm-radius-lg);
        background: #fff;
        box-shadow: var(--psfm-shadow-soft);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .blog-item:hover {
        transform: translateY(-4px);
        border-color: rgba(226, 31, 38, 0.18);
        box-shadow: var(--psfm-shadow-strong);
    }

    .blog-item-info {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        padding: 24px;
    }

    .blog-item-meta ul {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        padding: 0;
        margin: 0 0 12px;
    }

    .blog-item-meta li,
    .blog-item-meta a {
        color: var(--psfm-muted);
        font-size: 0.88rem;
    }

    .blog-title {
        line-height: 1.32;
        margin-bottom: 12px;
    }

    .blog-title a {
        color: var(--psfm-ink);
    }

    .blog-title a:hover {
        color: var(--psfm-red);
    }

    .blog-text {
        display: -webkit-box;
        min-height: 3.2em;
        overflow: hidden;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .blog-item-info .theme-btn {
        align-self: flex-start;
        margin-top: auto;
        min-height: 44px;
        padding: 10px 18px;
        font-size: 0.88rem;
    }

    .blog-detail-card {
        overflow: hidden;
        border: 1px solid var(--psfm-line);
        border-radius: var(--psfm-radius-xl);
        box-shadow: var(--psfm-shadow-soft);
    }

    .blog-detail-image {
        max-height: 460px;
        object-fit: cover;
        object-position: center;
    }

    .blog-detail-body {
        padding: clamp(24px, 3.2vw, 42px);
    }

    .blog-detail-eyebrow {
        display: inline-flex;
        margin-bottom: 12px;
        padding: 8px 14px;
        border-radius: 999px;
        background: var(--psfm-red-tint);
        color: var(--psfm-red);
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .blog-detail-summary {
        color: var(--psfm-muted);
        font-size: 1.05rem;
        line-height: 1.8;
        margin-bottom: 24px;
    }

    .blog-detail-content {
        color: var(--psfm-muted);
        line-height: 1.82;
    }

    .blog-detail-content h2,
    .blog-detail-content h3,
    .blog-detail-content h4 {
        color: var(--psfm-ink);
        margin-top: 28px;
        margin-bottom: 12px;
        line-height: 1.25;
    }

    .blog-detail-content p,
    .blog-detail-content li {
        color: var(--psfm-muted);
        line-height: 1.82;
    }

    .blog-detail-content a {
        color: var(--psfm-red);
        font-weight: 700;
    }

    .blog-support-cta {
        background: linear-gradient(180deg, #fff, var(--psfm-surface));
        border-color: var(--psfm-line) !important;
    }

    .blog-related-panel {
        padding: 22px;
        border: 1px solid var(--psfm-line);
        border-radius: var(--psfm-radius-lg);
        background: linear-gradient(180deg, #fff, var(--psfm-surface));
        box-shadow: var(--psfm-shadow-soft);
    }

    .blog-related-eyebrow {
        display: inline-flex;
        margin-bottom: 10px;
        color: var(--psfm-red);
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .blog-related-list {
        display: grid;
        gap: 10px;
        margin-top: 16px;
    }

    .blog-related-list a {
        display: grid;
        gap: 4px;
        padding: 14px;
        border: 1px solid rgba(230, 234, 240, 0.9);
        border-radius: 16px;
        background: #fff;
        color: var(--psfm-ink);
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .blog-related-list a:hover {
        transform: translateY(-2px);
        border-color: rgba(226, 31, 38, 0.22);
        box-shadow: var(--psfm-shadow-soft);
    }

    .blog-related-list strong {
        color: var(--psfm-ink);
        line-height: 1.35;
    }

    .blog-related-list span {
        color: var(--psfm-muted);
        font-size: 0.9rem;
        line-height: 1.55;
    }

    .footer-area {
        background:
            radial-gradient(circle at top left, rgba(226, 31, 38, 0.12), transparent 30%),
            linear-gradient(135deg, #10233f 0%, #142b4a 48%, #0a1628 100%);
        color: var(--psfm-footer-soft);
    }

    .footer-widget-wrapper.pt-70.pb-70 {
        padding-top: 60px !important;
        padding-bottom: 56px !important;
    }

    .footer-widget {
        background: transparent;
    }

    .footer-widget-box {
        height: 100%;
        min-width: 0;
    }

    .footer-widget-title {
        color: #fff;
        margin-bottom: 18px;
        min-height: 26px;
        font-size: 1.08rem;
        line-height: 1.25;
        letter-spacing: 0.01em;
    }

    .footer-logo img {
        max-width: 158px;
        height: auto;
    }

    .footer-widget-wrapper {
        row-gap: 28px;
        align-items: stretch;
    }

    .footer-widget-wrapper > [class*="col-"] {
        display: flex;
    }

    .footer-widget-box {
        width: 100%;
    }

    .footer-widget-box.list p {
        color: var(--psfm-footer-soft);
        line-height: 1.75;
    }

    .footer-list {
        display: grid;
        gap: 9px;
        padding: 0;
        margin: 0;
    }

    .footer-list li {
        min-width: 0;
    }

    .footer-list li a {
        min-height: 26px;
        line-height: 1.45;
        display: inline-flex;
        align-items: baseline;
        gap: 8px;
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .footer-list li a i {
        width: 12px;
        min-width: 12px;
        margin-top: 0;
        color: var(--psfm-red);
        line-height: inherit;
    }

    .footer-widget-box.about-us p {
        max-width: 42ch;
    }

    .footer-contact ul {
        display: grid;
        gap: 10px;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .footer-contact ul li,
    .footer-contact ul li a {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .footer-contact ul li i,
    .footer-contact ul li a i {
        margin-top: 3px;
        width: 18px;
        min-width: 18px;
        text-align: center;
        flex: 0 0 18px;
        color: var(--psfm-gold);
    }

    .footer-contact ul li,
    .footer-list li a,
    .footer-widget-box p,
    .footer-support-line-contact-list,
    .copyright-text,
    .copyright-text a {
        color: var(--psfm-footer-soft);
    }

    .footer-list li a:hover,
    .footer-contact a:hover,
    .copyright-text a:hover {
        color: #fff;
    }

    .footer-social a {
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.08);
    }

    .footer-social a:hover {
        background: var(--psfm-red);
        border-color: var(--psfm-red);
    }

    .footer-area .theme-btn-white {
        color: #fff;
        border-color: rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.04);
    }

    .footer-support-line-contact-list {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        margin-top: 14px;
        padding: 11px 13px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: var(--psfm-corp-card-radius, 8px);
        background: rgba(255, 255, 255, 0.06);
        font-weight: 800;
        line-height: 1.35;
    }

    .footer-support-line-contact-list i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        border-radius: 999px;
        background: rgba(226, 31, 38, 0.18);
        color: #fff;
    }

    .footer-area .theme-btn,
    .footer-area .theme-btn-white {
        width: 100%;
        justify-content: center;
        min-height: 46px;
        padding: 12px 18px;
        font-size: 0.9rem;
    }

    .footer-area .theme-btn-white:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.24);
    }

    .footer-contact-box .d-grid {
        max-width: 360px;
    }

    .footer-floating-contact {
        position: fixed;
        left: 18px;
        z-index: 1000;
    }

    .footer-floating-contact.is-email {
        bottom: 82px;
    }

    .footer-floating-contact.is-whatsapp {
        bottom: 22px;
    }

    .footer-floating-contact .btn {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        box-shadow: 0 18px 34px rgba(9, 21, 38, 0.2);
    }

    .contact-wrapper {
        width: 100%;
        max-width: 100%;
        padding: clamp(24px, 2.6vw, 34px);
        border-radius: var(--psfm-radius-xl);
        background: #fff;
        border: 1px solid var(--psfm-line);
        box-shadow: var(--psfm-shadow-soft);
    }

    .psfm-contact-page.py-120 {
        padding-top: clamp(54px, 6vw, 78px) !important;
        padding-bottom: clamp(54px, 6vw, 78px) !important;
    }

    .contact-page-intro {
        max-width: 760px;
        margin-bottom: 28px;
    }

    .contact-page-intro p {
        color: var(--psfm-muted);
        margin-bottom: 0;
        line-height: 1.8;
    }

    .contact-content {
        padding: clamp(22px, 2.2vw, 28px);
        border-radius: var(--psfm-radius-lg);
        background: var(--psfm-surface);
        border: 1px solid var(--psfm-line);
        height: 100%;
    }

    .contact-content-header {
        margin-bottom: 18px;
        padding-bottom: 18px;
        border-bottom: 1px solid rgba(16, 32, 56, 0.08);
    }

    .contact-content-header h2 {
        font-size: 1.35rem;
        margin-bottom: 10px;
        color: var(--psfm-ink);
    }

    .contact-content-header p {
        margin-bottom: 0;
        color: var(--psfm-muted);
        line-height: 1.75;
    }

    .contact-info {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 15px 0;
        border-bottom: 1px solid rgba(16, 32, 56, 0.08);
    }

    .contact-info:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .contact-info:first-of-type {
        padding-top: 0;
    }

    .contact-info-icon {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: linear-gradient(145deg, rgba(226, 31, 38, 0.12), rgba(10, 22, 40, 0.08));
        color: var(--psfm-red);
        flex: 0 0 auto;
    }

    .contact-info-content h5,
    .contact-info-label {
        display: block;
        margin-bottom: 8px;
        color: var(--psfm-ink);
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.25;
    }

    .contact-info-content p,
    .contact-info-content a {
        color: var(--psfm-muted);
        margin-bottom: 0;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .contact-form {
        padding: clamp(22px, 2.5vw, 30px);
        border-radius: var(--psfm-radius-xl);
        background: #fff;
        border: 1px solid var(--psfm-line);
        box-shadow: var(--psfm-shadow-soft);
    }

    .contact-form-header {
        max-width: 720px;
        margin-bottom: 22px;
    }

    .contact-form-header h2 {
        color: var(--psfm-ink);
        font-size: clamp(1.85rem, 3vw, 2.6rem);
        margin-bottom: 14px;
    }

    .contact-form-header p {
        color: var(--psfm-muted);
        margin-bottom: 0;
        line-height: 1.8;
    }

    .contact-form form.row {
        margin-inline: 0;
    }

    .contact-form form.row > [class*="col-"] {
        min-width: 0;
    }

    .contact-form .form-label {
        color: var(--psfm-ink);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .contact-form .form-control,
    .contact-form .form-select {
        min-height: 54px;
        border-radius: 14px;
        border: 1px solid var(--psfm-line);
        box-shadow: none;
        padding-inline: 16px;
        max-width: 100%;
    }

    .contact-form textarea.form-control {
        min-height: 112px;
        padding-top: 14px;
    }

    .contact-form .form-control:focus,
    .contact-form .form-select:focus {
        border-color: rgba(226, 31, 38, 0.35);
        box-shadow: 0 0 0 4px rgba(226, 31, 38, 0.08);
    }

    .contact-area .map {
        margin-top: 36px !important;
    }

    .contact-area .map h3 {
        color: var(--psfm-ink);
        margin-bottom: 12px;
    }

    .contact-area .map p {
        color: var(--psfm-muted);
        margin-bottom: 0;
    }

    .contact-area .map iframe {
        border-radius: var(--psfm-radius-xl);
        box-shadow: var(--psfm-shadow-soft);
    }

    .about-shell {
        padding: clamp(68px, 7vw, 88px) 0;
        background: linear-gradient(180deg, #f8fafc 0%, #f2f6fb 100%);
    }

    .about-grid {
        display: grid;
        grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
        gap: 28px;
        align-items: stretch;
    }

    .about-hero-card,
    .about-panel,
    .about-image-card,
    .about-cta-card {
        border-radius: var(--psfm-radius-xl);
        border: 1px solid var(--psfm-line);
        background: #fff;
        box-shadow: var(--psfm-shadow-soft);
    }

    .about-hero-card,
    .about-panel,
    .about-cta-card {
        padding: 34px;
    }

    .about-hero-card p,
    .about-panel p,
    .about-cta-card p {
        color: var(--psfm-muted);
        line-height: 1.8;
    }

    .about-hero-card .site-title,
    .about-panel h2,
    .about-cta-card h2 {
        color: var(--psfm-ink);
    }

    .about-panel-list {
        display: grid;
        gap: 14px;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .about-panel-list li {
        position: relative;
        padding-inline-start: 28px;
        color: var(--psfm-muted);
        line-height: 1.75;
    }

    .about-panel-list li::before {
        content: "\f058";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        top: 2px;
        inset-inline-start: 0;
        color: var(--psfm-red);
    }

    .about-card-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 22px;
    }

    .about-card-grid span {
        display: flex;
        align-items: center;
        min-height: 74px;
        padding: 14px 16px;
        border: 1px solid rgba(13, 31, 59, 0.1);
        border-radius: 18px;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        color: var(--psfm-ink);
        font-weight: 700;
        line-height: 1.45;
    }

    .about-trust-panel {
        background:
            radial-gradient(circle at 88% 12%, rgba(226, 31, 38, 0.08), transparent 32%),
            #fff;
    }

    .about-image-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 26px;
    }

    .about-image-card {
        overflow: hidden;
    }

    .about-image-card img {
        width: 100%;
        aspect-ratio: 1.18 / 1;
        object-fit: cover;
    }

    .about-image-caption {
        padding: 18px 18px 20px;
    }

    .about-image-caption h3 {
        font-size: 1.02rem;
        margin-bottom: 8px;
        color: var(--psfm-ink);
        overflow-wrap: anywhere;
    }

    .about-image-caption p {
        margin-bottom: 0;
        color: var(--psfm-muted);
        line-height: 1.7;
    }

    html[dir="rtl"] .header-contact-chip,
    html[dir="rtl"] .header-top-social,
    html[dir="rtl"] .header-nav-right,
    html[dir="rtl"] .header-utility-cluster,
    html[dir="rtl"] .hero-kicker,
    html[dir="rtl"] .hero-panel-list li,
    html[dir="rtl"] .hero-quick-links a,
    html[dir="rtl"] .hero-quick-links span,
    html[dir="rtl"] .footer-contact ul li,
    html[dir="rtl"] .footer-contact ul li a,
    html[dir="rtl"] .footer-support-line-contact-list,
    html[dir="rtl"] .contact-info,
    html[dir="rtl"] .contact-line,
    html[dir="rtl"] .seo-chip {
        flex-direction: row-reverse;
    }

    html[dir="rtl"] .header .dropdown-menu,
    html[dir="rtl"] .header .dropdown-menu .dropdown-item,
    html[dir="rtl"] .header-contact-text,
    html[dir="rtl"] .breadcrumb-menu,
    html[dir="rtl"] .breadcrumb-menu li,
    html[dir="rtl"] .hero-copy,
    html[dir="rtl"] .hero-panel,
    html[dir="rtl"] .footer-widget-box,
    html[dir="rtl"] .contact-page-intro,
    html[dir="rtl"] .contact-content,
    html[dir="rtl"] .contact-form,
    html[dir="rtl"] .seo-page,
    html[dir="rtl"] .about-hero-card,
    html[dir="rtl"] .about-panel,
    html[dir="rtl"] .about-cta-card {
        text-align: right;
    }

    html[dir="rtl"] .header .navbar .dropdown-toggle::after {
        margin-inline-start: 0;
        margin-inline-end: 6px;
    }

    html[dir="rtl"] .footer-floating-contact {
        left: auto;
        right: 18px;
    }

    html[dir="rtl"] .about-panel-list li::before,
    html[dir="rtl"] .seo-list li::before {
        inset-inline-start: auto;
        inset-inline-end: 0;
    }

    html[dir="rtl"] .about-panel-list li,
    html[dir="rtl"] .seo-list li {
        padding-inline-start: 0;
        padding-inline-end: 28px;
    }

    @media (max-width: 1199px) {
        :root {
            --psfm-fixed-header-height: 70px;
        }

        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }

        .footer-floating-contact.is-whatsapp,
        html[dir="rtl"] .footer-floating-contact.is-whatsapp {
            left: 18px;
            right: auto;
        }

        .custom-nav-shell {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            width: 100% !important;
            max-width: 100% !important;
            padding-block: 11px;
            padding-inline-start: 12px;
            padding-inline-end: 12px;
            column-gap: 8px;
            row-gap: 0;
            box-sizing: border-box;
            overflow: visible;
            margin-inline: 0;
        }

        .header-brand {
            order: 1;
            flex: 0 1 auto;
            min-width: 0;
            max-width: calc(100% - 172px);
            overflow: visible;
        }

        .header-brand img,
        .header .navbar-brand img {
            width: auto;
            max-width: clamp(108px, 24vw, 150px);
            max-height: 42px;
            object-fit: contain;
        }

        .mobile-menu-right {
            order: 2;
            position: static;
            transform: none;
            margin-inline-start: 0;
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            flex: 0 0 154px;
            width: 154px;
            max-width: min(172px, 48vw);
            min-width: 0;
            z-index: 2;
        }

        .mobile-menu-right > * {
            flex: 0 0 auto;
        }

        html[dir="rtl"] .header-brand {
            justify-content: flex-end;
        }

        html[dir="rtl"] .header-brand img,
        html[dir="rtl"] .header .navbar-brand img {
            margin-inline-start: 0;
            margin-inline-end: auto;
        }

        html[dir="rtl"] .mobile-menu-right {
            justify-content: flex-start;
        }

        .mobile-search-btn,
        .navbar .navbar-toggler {
            width: 40px;
            height: 40px;
            min-width: 40px;
            flex: 0 0 40px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f4f7fb;
            border: 1px solid rgba(16, 32, 56, 0.08);
            color: var(--psfm-ink);
        }

        .header .navbar-collapse {
            order: 3;
            flex: 0 0 100%;
            display: none;
            width: 100%;
            max-width: 100%;
            margin-top: 10px;
            padding: 20px;
            background: #fff;
            border: 1px solid rgba(16, 32, 56, 0.08);
            border-radius: 20px;
            box-shadow: 0 24px 40px rgba(9, 21, 38, 0.1);
            max-height: calc(100dvh - 86px);
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            box-sizing: border-box;
        }

        .header .navbar-collapse.show,
        .header .navbar-collapse.collapsing {
            display: block;
        }

        .header-menu-list {
            align-items: stretch;
            gap: 0;
            margin-inline-end: 0;
        }

        .header .navbar .nav-link {
            display: block;
            padding: 12px 6px;
        }

        .header-nav-right {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding-top: 16px;
            margin-top: 8px;
            border-top: 1px solid rgba(16, 32, 56, 0.08);
        }

        .header-utility-cluster {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
        }

        .header-contact-chip {
            min-width: 0;
            width: 100%;
        }

        .header-top-social {
            width: 100%;
            justify-content: center;
        }

        .header .dropdown-menu {
            width: 100%;
            max-width: none;
            margin-top: 6px;
            box-shadow: none;
            border-radius: 16px;
            position: static;
            transform: none !important;
            opacity: 1;
            visibility: visible;
            left: 0;
        }

        .header .header-btn .theme-btn {
            min-width: 0;
            width: 100%;
            padding-inline: 18px;
        }

        .contact-content,
        .contact-form,
        .contact-wrapper {
            padding: 24px;
        }

        .about-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        :root {
            --psfm-fixed-header-height: 62px;
        }

        .custom-nav-shell {
            padding-block: 10px;
            padding-inline-start: 10px;
            padding-inline-end: 10px;
            column-gap: 7px;
        }

        .header-brand {
            max-width: calc(100% - 158px);
        }

        .header-brand img,
        .header .navbar-brand img {
            max-width: clamp(94px, 27vw, 132px);
            max-height: 39px;
        }

        .mobile-menu-right {
            gap: 5px;
            flex-basis: 146px;
            width: 146px;
            max-width: 146px;
            min-width: 0;
        }

        .mobile-search-btn,
        .navbar .navbar-toggler {
            width: 38px;
            height: 38px;
            min-width: 38px;
            flex-basis: 38px;
            display: inline-flex !important;
        }

        .mobile-language-switcher a {
            width: 26px;
            height: 31px;
            font-size: 10px;
        }

        .site-title {
            font-size: clamp(1.8rem, 7vw, 2.45rem);
            line-height: 1.14;
            overflow-wrap: anywhere;
            word-break: break-word;
            text-wrap: wrap;
        }

        .footer-floating-contact {
            left: auto;
            right: 14px;
        }

        .footer-floating-contact.is-whatsapp,
        html[dir="rtl"] .footer-floating-contact.is-whatsapp {
            left: 14px;
            right: auto;
        }

        .footer-floating-contact.is-email {
            display: none;
        }

        .footer-floating-contact .btn {
            width: 46px;
            height: 46px;
        }

        .contact-wrapper,
        .contact-content,
        .contact-form {
            padding: 22px;
        }

        .site-breadcrumb-wrapper {
            background-size: cover !important;
            background-position: center 42% !important;
            min-height: auto !important;
            padding: 58px 0 50px !important;
            display: flex;
            align-items: center;
        }

        .site-breadcrumb .breadcrumb-title,
        .breadcrumb-title {
            max-width: 100%;
            font-size: clamp(1.45rem, 6.8vw, 1.95rem);
            line-height: 1.12;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .breadcrumb-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 10px;
            justify-content: center;
            max-width: 100%;
        }

        .breadcrumb-menu li,
        .breadcrumb-menu li a {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .contact-area .container,
        .psfm-services-page .container,
        .seo-page .container {
            width: 100%;
            max-width: 100%;
            overflow: visible;
        }

        .contact-wrapper > .row {
            --bs-gutter-x: 0;
            --bs-gutter-y: 18px;
            margin-inline: 0;
        }

        .contact-wrapper > .row > [class*="col-"],
        .contact-wrapper .map {
            padding-inline: 0;
            max-width: 100%;
        }

        .contact-area .row,
        .psfm-services-page .row,
        .seo-page .row,
        .about-shell .row {
            --bs-gutter-x: 0;
            margin-inline: 0;
        }

        .contact-area .row > *,
        .psfm-services-page .row > *,
        .seo-page .row > *,
        .about-shell .row > * {
            min-width: 0;
            max-width: 100%;
        }

        .site-heading h2,
        .contact-page-title,
        .seo-hero h1,
        .breadcrumb-title {
            max-width: 100%;
            overflow-wrap: break-word;
        }

        .contact-page-title {
            font-size: clamp(2rem, 9vw, 2.65rem);
            line-height: 1.08;
        }

        .hero-actions,
        .career-cta-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .hero-actions .theme-btn,
        .hero-actions .theme-btn-white,
        .career-cta-actions .theme-btn,
        .career-cta-actions .theme-btn-white {
            width: 100%;
        }

        .contact-page-intro {
            margin-bottom: 26px;
        }

        .contact-info {
            gap: 14px;
        }

        .contact-info-icon {
            width: 46px;
            height: 46px;
            border-radius: 15px;
        }

        .language-switcher {
            width: 100%;
            justify-content: center;
        }

        .lang-switch-link {
            flex: 1 1 0;
            min-width: 0;
        }

        .header-top-social {
            width: 100%;
            justify-content: center;
        }

        .header-contact-number {
            white-space: normal;
        }

        .header-contact-copy {
            font-size: 10px;
        }

        .about-shell {
            padding: 58px 0;
        }

        .about-hero-card,
        .about-panel,
        .about-cta-card {
            padding: 24px;
        }

        .about-image-grid {
            grid-template-columns: 1fr;
        }

        .about-card-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        :root {
            --psfm-fixed-header-height: 58px;
        }

        .custom-nav-shell {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            min-height: 57px;
            column-gap: 6px;
            overflow: visible;
            padding-inline: 8px;
        }

        .header-brand {
            max-width: calc(100% - 140px);
        }

        .header-brand img,
        .header .navbar-brand img {
            max-width: clamp(94px, 30vw, 118px);
            max-height: 37px;
        }

        .mobile-menu-right {
            position: static;
            transform: none;
            justify-content: flex-end;
            gap: 4px;
            flex-basis: 124px;
            width: 124px;
            max-width: 124px;
        }

        .mobile-language-switcher {
            gap: 2px;
            padding: 2px;
        }

        .mobile-language-switcher a {
            width: 23px;
            height: 29px;
            font-size: 9px;
        }

        .mobile-search-btn,
        .navbar .navbar-toggler {
            width: 33px;
            height: 33px;
            min-width: 33px;
            flex-basis: 33px;
            display: inline-flex !important;
            font-size: 15px;
        }
    }

    @media (max-width: 360px) {
        :root {
            --psfm-fixed-header-height: 56px;
        }

        .custom-nav-shell {
            padding-block: 9px;
            padding-inline-start: 8px;
            padding-inline-end: 8px;
            column-gap: 5px;
            overflow: visible;
        }

        .header-brand {
            max-width: calc(100% - 120px);
        }

        .header-brand img,
        .header .navbar-brand img {
            max-width: clamp(96px, 34vw, 112px);
            max-height: 36px;
        }

        .mobile-menu-right {
            gap: 3px;
            flex-basis: 116px;
            width: 116px;
            max-width: 116px;
            min-width: 0;
        }

        .mobile-search-btn,
        .navbar .navbar-toggler {
            width: 32px;
            height: 32px;
            min-width: 32px;
            flex-basis: 32px;
            display: inline-flex !important;
            font-size: 15px;
        }

        .mobile-language-switcher {
            gap: 2px;
            padding: 2px;
        }

        .mobile-language-switcher a {
            width: 22px;
            height: 28px;
            font-size: 9px;
        }

        .header .navbar-collapse {
            padding: 16px;
            border-radius: 16px;
            max-height: calc(100dvh - 74px);
        }
    }

    @media (min-width: 1400px) and (max-width: 1699px) {
        .custom-nav-shell {
            max-width: min(1500px, calc(100vw - 24px));
            gap: 8px;
        }

        .header .navbar-brand img {
            max-width: 156px;
            max-height: 46px;
        }

        .header .navbar-collapse {
            gap: 8px;
        }

        .header .navbar .nav-link {
            padding-inline: 6px;
            font-size: 0.88rem;
        }

        .language-switcher {
            gap: 4px;
            padding: 4px;
        }

        .lang-switch-link {
            min-width: 58px;
            min-height: 34px;
            padding: 7px 10px;
            font-size: 0.84rem;
        }

        .header-contact-chip {
            min-width: 0;
            padding: 8px 11px;
            gap: 8px;
        }

        .header-contact-chip i {
            width: 34px;
            height: 34px;
        }

        .header-contact-number {
            display: none;
        }

        .header-contact-copy {
            color: var(--psfm-ink);
            font-size: 0.84rem;
            letter-spacing: 0.01em;
            text-transform: none;
        }

        .header-top-social {
            gap: 6px;
        }

        .header-top-social a {
            width: 36px;
            height: 36px;
        }

        .header .header-btn .theme-btn {
            min-width: 112px;
            min-height: 48px;
            padding-inline: 18px;
            font-size: 0.9rem;
        }

        .header-quote-full {
            display: none;
        }

        .header-quote-short {
            display: inline;
        }
    }

    @media (min-width: 1400px) and (max-width: 1499px) {
        .header-top-social {
            display: none;
        }
    }

    @media (min-width: 1200px) and (max-width: 1399px) {
        .custom-nav-shell {
            max-width: calc(100vw - 18px);
            gap: 6px;
            padding-inline: 9px;
        }

        .header .navbar-brand img {
            max-width: 132px;
            max-height: 42px;
        }

        .header .navbar-collapse {
            gap: 6px;
        }

        .header .navbar .nav-link {
            padding-inline: 5px;
            font-size: 0.84rem;
        }

        .header-menu-list {
            gap: 0;
        }

        .header-top-social {
            display: none;
        }

        .header-nav-right,
        .header-utility-cluster {
            gap: 7px;
        }

        .language-switcher {
            gap: 4px;
            padding: 4px;
        }

        .lang-switch-link {
            min-width: 42px;
            min-height: 32px;
            padding: 6px 8px;
            font-size: 0.78rem;
        }

        .header-contact-chip {
            min-width: 0;
            padding: 7px 9px;
            gap: 6px;
        }

        .header-contact-chip i {
            width: 32px;
            height: 32px;
        }

        .header-contact-number {
            display: none;
        }

        .header-contact-copy {
            color: var(--psfm-ink);
            font-size: 0.78rem;
            letter-spacing: 0.01em;
            text-transform: none;
        }

        .header .header-btn .theme-btn {
            min-width: 98px;
            min-height: 44px;
            padding-inline: 14px;
            font-size: 0.82rem;
        }

        .header-quote-full {
            display: none;
        }

        .header-quote-short {
            display: inline;
        }
    }

    @media (min-width: 1200px) and (max-width: 1279px) {
        .header-contact-text {
            display: none;
        }

        .header-contact-chip {
            width: 42px;
            height: 42px;
            justify-content: center;
            padding: 0;
        }
    }

    /* Final visual rhythm polish: tighter, premium spacing without changing content or routes. */
    .theme-btn,
    .theme-btn-white,
    .theme-btn-outline {
        min-height: 46px;
        padding: 11px 20px;
        line-height: 1.2;
    }

    .site-breadcrumb-wrapper {
        min-height: clamp(220px, 20vw, 300px) !important;
        padding: clamp(54px, 5.4vw, 78px) 0 !important;
    }

    .site-breadcrumb .breadcrumb-title,
    .breadcrumb-title {
        max-width: min(780px, 100%);
        font-size: clamp(2rem, 3.85vw, 3rem);
        line-height: 1.1;
        letter-spacing: -0.025em;
        text-transform: none !important;
    }

    .site-breadcrumb-wrapper::before {
        background: linear-gradient(120deg, rgba(9, 21, 38, 0.88), rgba(9, 21, 38, 0.58));
    }

    .blog-area.pt-120 {
        padding-top: clamp(50px, 5.2vw, 76px) !important;
        padding-bottom: clamp(54px, 5.5vw, 78px);
    }

    .blog-item-img img {
        aspect-ratio: 1.62 / 1;
        object-position: center 42%;
    }

    .blog-item-info {
        padding: 22px;
    }

    .blog-title {
        font-size: clamp(1.06rem, 1.3vw, 1.22rem);
        line-height: 1.28;
    }

    .blog-item-info .theme-btn {
        min-height: 42px;
        padding: 9px 16px;
    }

    .contact-wrapper,
    .contact-content,
    .contact-form {
        border-radius: var(--psfm-radius-xl);
    }

    .contact-info {
        align-items: flex-start;
    }

    .contact-info-icon {
        flex: 0 0 auto;
    }

    .footer-area {
        background:
            radial-gradient(circle at top left, rgba(226, 31, 38, 0.1), transparent 28%),
            linear-gradient(135deg, #132b4a 0%, #10233f 46%, #0a1628 100%);
    }

    .footer-widget-wrapper.pt-70.pb-70 {
        padding-top: 52px !important;
        padding-bottom: 46px !important;
    }

    .footer-widget-wrapper {
        row-gap: 24px;
    }

    .footer-widget-title {
        margin-bottom: 16px;
    }

    .footer-list {
        gap: 8px;
    }

    .footer-contact ul {
        display: grid;
        gap: 12px;
    }

    .footer-contact ul li {
        align-items: flex-start;
    }

    .footer-contact ul li i {
        flex: 0 0 34px;
    }

    html[dir="rtl"] .theme-btn i.fa-arrow-right,
    html[dir="rtl"] .theme-btn-white i.fa-arrow-right {
        transform: rotate(180deg);
    }

    @media (max-width: 1199px) {
        .site-breadcrumb-wrapper {
            min-height: clamp(190px, 24vw, 250px) !important;
            padding: 48px 0 !important;
        }

        .site-breadcrumb .breadcrumb-title,
        .breadcrumb-title {
            font-size: clamp(1.85rem, 5vw, 2.55rem);
        }
    }

    @media (max-width: 767px) {
        .custom-nav-shell {
            min-height: 60px;
        }

        .header-brand img,
        .header .navbar-brand img {
            display: block;
            object-fit: contain;
        }

        .site-breadcrumb-wrapper {
            min-height: auto !important;
            padding: 44px 0 38px !important;
            background-position: center 44% !important;
        }

        .site-breadcrumb .breadcrumb-title,
        .breadcrumb-title {
            font-size: clamp(1.24rem, 5.4vw, 1.68rem);
            line-height: 1.12;
            letter-spacing: -0.015em;
            text-wrap: balance;
        }

        .breadcrumb-menu {
            margin-top: 12px;
            gap: 6px 9px;
        }

        .theme-btn,
        .theme-btn-white,
        .theme-btn-outline {
            min-height: 44px;
            padding: 10px 17px;
            font-size: 0.88rem;
        }

        .contact-wrapper,
        .contact-content,
        .contact-form {
            padding: 20px;
        }

        .contact-page-intro {
            margin-bottom: 22px;
        }

        .blog-area.pt-120 {
            padding-top: 44px !important;
            padding-bottom: 50px;
        }

        .blog-item-info {
            padding: 20px;
        }

        .blog-item-img img {
            aspect-ratio: 1.48 / 1;
        }

        .footer-widget-wrapper.pt-70.pb-70 {
            padding-top: 42px !important;
            padding-bottom: 36px !important;
        }
    }

    @media (max-width: 575px) {
        .header-brand {
            max-width: calc(100% - 132px);
        }

        .header-brand img,
        .header .navbar-brand img {
            max-width: clamp(100px, 32vw, 122px);
            max-height: 36px;
        }

        .mobile-menu-right {
            flex-basis: 122px;
            width: 122px;
            max-width: 122px;
        }
    }

    @media (max-width: 360px) {
        .header-brand {
            max-width: calc(100% - 114px);
        }

        .header-brand img,
        .header .navbar-brand img {
            max-width: clamp(92px, 32vw, 106px);
            max-height: 34px;
        }

        .mobile-menu-right {
            flex-basis: 112px;
            width: 112px;
            max-width: 112px;
        }
    }

    /* Corporate premium inner-page hero finish pass: preserve existing banner images. */
    .site-breadcrumb-wrapper,
    .hero-banner {
        isolation: isolate;
        overflow: hidden;
        min-height: clamp(230px, 22vw, 330px) !important;
        padding: clamp(56px, 5.6vw, 82px) 0 !important;
        background-position: center 42% !important;
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.12);
    }

    .hero-banner {
        height: clamp(250px, 24vw, 360px) !important;
        max-height: 390px !important;
    }

    .site-breadcrumb-wrapper::before,
    .hero-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background:
            linear-gradient(115deg, rgba(5, 15, 30, 0.93) 0%, rgba(8, 24, 44, 0.76) 50%, rgba(5, 15, 30, 0.62) 100%),
            radial-gradient(circle at 18% 20%, rgba(237, 28, 36, 0.28), transparent 28%),
            radial-gradient(circle at 78% 18%, rgba(208, 154, 65, 0.18), transparent 25%);
    }

    .site-breadcrumb-wrapper::after,
    .hero-banner::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background:
            linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px),
            linear-gradient(180deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
            linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.08) 48%, transparent 64%);
        background-size: 82px 82px, 82px 82px, auto;
        opacity: 0.22;
    }

    .site-breadcrumb-wrapper .container,
    .hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        min-height: inherit;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .site-breadcrumb .breadcrumb-title,
    .breadcrumb-title {
        color: #fff;
        max-width: min(840px, 100%);
        font-size: clamp(2.08rem, 3.65vw, 3.2rem);
        line-height: 1.06;
        letter-spacing: -0.035em;
        text-shadow: 0 20px 48px rgba(0, 0, 0, 0.42);
    }

    .site-breadcrumb-wrapper .breadcrumb-menu {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 8px 12px;
        width: auto;
        max-width: 100%;
        margin: 16px auto 0;
        padding: 9px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 16px 34px rgba(0, 0, 0, 0.18);
        backdrop-filter: blur(10px);
    }

    .site-breadcrumb-wrapper .breadcrumb-menu,
    .site-breadcrumb-wrapper .breadcrumb-menu li,
    .site-breadcrumb-wrapper .breadcrumb-menu a {
        color: rgba(255, 255, 255, 0.95);
    }

    .site-breadcrumb .breadcrumb-menu li::before {
        content: ">";
        border: 0;
        font-family: Arial, Helvetica, sans-serif;
        font-weight: 800;
        line-height: 1;
    }

    html[dir="rtl"] .site-breadcrumb .breadcrumb-menu li::before {
        content: "<";
    }

    .site-breadcrumb-wrapper .breadcrumb-menu a:hover {
        color: #fff;
    }

    .psfm-breadcrumb-actions {
        position: relative;
        z-index: 2;
    }

    .psfm-breadcrumb-action {
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 18px 40px rgba(237, 28, 36, 0.28);
    }

    .psfm-breadcrumb-action-mail {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        backdrop-filter: blur(10px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.2);
    }

    .psfm-breadcrumb-action-mail i {
        color: #07172c;
    }

    @media (max-width: 1199px) {
        .site-breadcrumb-wrapper,
        .hero-banner {
            min-height: clamp(205px, 26vw, 285px) !important;
            padding: 50px 0 !important;
        }

        .site-breadcrumb .breadcrumb-title,
        .breadcrumb-title {
            font-size: clamp(1.85rem, 4.8vw, 2.6rem);
        }
    }

    @media (max-width: 767.98px) {
        .site-breadcrumb-wrapper,
        .hero-banner {
            min-height: 178px !important;
            height: auto !important;
            padding: 38px 0 34px !important;
            background-position: center 44% !important;
        }

        .site-breadcrumb .breadcrumb-title,
        .breadcrumb-title {
            font-size: clamp(1.36rem, 6.4vw, 1.86rem);
            line-height: 1.1;
            letter-spacing: -0.018em;
        }

        .site-breadcrumb-wrapper .breadcrumb-menu {
            margin-top: 11px;
            padding: 7px 11px;
            border-radius: 18px;
            font-size: 0.86rem;
        }
    }

    /* PSFM corporate premium shared page hero finish: preserve existing banner images. */
    .site-breadcrumb-wrapper,
    .hero-banner {
        isolation: isolate;
        overflow: hidden;
        min-height: clamp(224px, 20vw, 318px) !important;
        height: auto !important;
        max-height: none !important;
        padding: clamp(58px, 5.2vw, 84px) 0 !important;
        background-size: cover !important;
        background-position: center 40% !important;
        border-bottom: 1px solid rgba(7, 23, 44, 0.08);
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.16), 0 18px 48px rgba(7, 23, 44, 0.08);
    }

    .site-breadcrumb-wrapper::before,
    .hero-banner::before {
        background:
            linear-gradient(118deg, rgba(5, 15, 30, 0.94) 0%, rgba(7, 24, 46, 0.76) 48%, rgba(5, 15, 30, 0.68) 100%),
            radial-gradient(circle at 17% 22%, rgba(237, 28, 36, 0.34), transparent 28%),
            radial-gradient(circle at 82% 18%, rgba(216, 166, 79, 0.24), transparent 26%) !important;
    }

    .site-breadcrumb-wrapper::after,
    .hero-banner::after {
        background:
            linear-gradient(90deg, rgba(255, 255, 255, 0.075) 1px, transparent 1px),
            linear-gradient(180deg, rgba(255, 255, 255, 0.052) 1px, transparent 1px),
            linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.1) 48%, transparent 66%) !important;
        background-size: 86px 86px, 86px 86px, auto !important;
        opacity: 0.22 !important;
    }

    .site-breadcrumb-wrapper .container,
    .hero-content {
        min-height: inherit;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .site-breadcrumb .breadcrumb-title,
    .breadcrumb-title {
        max-width: min(880px, 100%);
        margin-inline: auto;
        color: #fff;
        font-size: clamp(2.02rem, 3.5vw, 3.12rem);
        line-height: 1.07;
        letter-spacing: -0.035em;
        text-shadow: 0 20px 52px rgba(0, 0, 0, 0.46);
    }

    .site-breadcrumb-wrapper .breadcrumb-menu {
        margin-top: 16px;
        padding: 9px 15px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow: 0 16px 38px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(12px);
    }

    .psfm-breadcrumb-actions {
        margin-top: 18px;
    }

    .psfm-breadcrumb-action,
    .psfm-breadcrumb-action-mail {
        min-height: 46px;
        border-radius: 999px;
    }

    @media (max-width: 1199px) {
        .site-breadcrumb-wrapper,
        .hero-banner {
            min-height: clamp(198px, 24vw, 282px) !important;
            padding: 50px 0 !important;
        }
    }

    @media (max-width: 767.98px) {
        .site-breadcrumb-wrapper,
        .hero-banner {
            min-height: 176px !important;
            padding: 40px 0 34px !important;
            background-position: center 44% !important;
        }

        .site-breadcrumb .breadcrumb-title,
        .breadcrumb-title {
            font-size: clamp(1.34rem, 6.2vw, 1.82rem);
            line-height: 1.1;
            letter-spacing: -0.018em;
        }

        .site-breadcrumb-wrapper .breadcrumb-menu {
            margin-top: 11px;
            padding: 7px 11px;
            border-radius: 18px;
        }
    }

    @media (max-width: 575.98px) {
        html,
        body {
            max-width: 100% !important;
            overflow-x: hidden !important;
        }

        .custom-nav-shell {
            position: relative !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            padding-inline: 8px !important;
            overflow: visible !important;
        }

        .header-brand,
        .navbar-brand {
            max-width: calc(100vw - 120px) !important;
            min-width: 0 !important;
        }

        .header-brand img,
        .navbar-brand img {
            max-width: 112px !important;
            height: auto !important;
        }

        .mobile-menu-right,
        html[dir="rtl"] .mobile-menu-right {
            position: fixed !important;
            top: 30px !important;
            right: 8px !important;
            left: auto !important;
            z-index: 40 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            width: auto !important;
            max-width: 96px !important;
            gap: 6px !important;
            margin: 0 !important;
            padding: 0 !important;
            transform: translateY(-50%) !important;
        }

        html[dir="rtl"] .mobile-menu-right {
            right: auto !important;
            left: 8px !important;
        }

        .mobile-language-switcher {
            display: none !important;
        }

        .mobile-search-btn,
        .navbar-toggler {
            display: inline-flex !important;
            width: 38px !important;
            height: 38px !important;
            min-width: 38px !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            border-radius: 999px !important;
        }

        .mobile-search-btn {
            background: #fff5f5 !important;
            color: #d71920 !important;
            border: 1px solid rgba(215, 25, 32, 0.18) !important;
        }
    }

    /* Premium UX safety: floating contact shortcuts must never cover content on tablet/mobile. */
    @media (min-width: 1200px) {
        .footer-floating-contact {
            left: 18px !important;
            right: auto !important;
            transform: translateZ(0);
        }

        html[dir="rtl"] .footer-floating-contact {
            right: 18px !important;
            left: auto !important;
        }

        .footer-floating-contact.is-email {
            bottom: 92px !important;
        }

        .footer-floating-contact.is-whatsapp {
            bottom: 28px !important;
        }
    }

    @media (max-width: 1199.98px) {
        .footer-floating-contact,
        .footer-floating-contact.is-email,
        .footer-floating-contact.is-whatsapp,
        html[dir="rtl"] .footer-floating-contact,
        html[dir="rtl"] .footer-floating-contact.is-email,
        html[dir="rtl"] .footer-floating-contact.is-whatsapp {
            display: none !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
    }
</style>
