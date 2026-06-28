<style>
    ::-webkit-scrollbar {
        width: 6px !important;
        height: 5px !important;
        background: rgb(194, 194, 194);
    }

    ::-webkit-scrollbar-thumb {
        background-color: #ED1C24 !important;
        border-radius: 2px !important;
    }

    ::-webkit-scrollbar-thumb:hover {
        background-color: #c3181f !important;
    }

    .card-hover:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-5px);
        transition: all 0.3s ease-in-out;
    }


    .wave-text {
        display: inline-block;
    }

    .wave-text span {
        display: inline-block;
        opacity: 0;
        transform: translateY(0);
        animation: waveAnimation 2s ease-in-out infinite;
    }

    @keyframes waveAnimation {
        0% {
            transform: translateY(0);
        }

        25% {
            transform: translateY(-1.5px);
        }

        50% {
            transform: translateY(0);
        }

        75% {
            transform: translateY(1.5px);
        }

        100% {
            transform: translateY(0);
        }
    }


    .mobileSearchBar {
        display: none;
    }

    @media only screen and (max-width: 991px) {
        .mobileSearchBar {
            display: block;
            padding-top: 65px
        }
    }

    /* Basic setup for animation */

    @keyframes imageZoomInOut {

        0%,
        100% {
            transform: scale(1.05);
        }

        50% {
            transform: scale(1);
        }
    }

    @keyframes fadeInUp {

        0%,
        100% {
            transform: rotate(-0.5deg);
        }

        50% {
            transform: rotate(0.5deg);
        }
    }


    /* Apply the animation to the service item */
    .service-item-animation {
        animation: fadeInUp 2.5s ease-in-out infinite;
        opacity: 1 !important;
    }

    .service-item-animation:hover {
        animation-play-state: paused;
        /* Slight zoom on hover */
        transition: transform 0.3s ease-in-out;
        /* Smooth transition */
    }

    .service-item-animation p {
        font-size: 12px;
    }

    /* Make the service cards stretch to the same height */
    .service-card {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    /* Optional: Hover effect on the card for interactivity */
    .service-card:hover {
        transform: scale(1.06);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        transition: all 0.5s ease;
    }


    /* Base Animation Settings */
    @keyframes fadeInAchievements {
        0% {
            /* opacity: 0; */
            transform: translateY(10px);
        }

        100% {
            /* opacity: 1; */
            transform: translateY(-10px);
        }
    }

    @keyframes scalefadeInAchievements {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }
    }

    @keyframes pricefadeInAchievements {

        0%,
        100% {
            transform: scale(1.2);
        }

        50% {
            transform: scale(1);
        }
    }

    /* Animations */
    .animate-fade-in-achievements {
        animation: fadeInAchievements 1.5s ease-in-out infinite alternate;
    }

    .animate-scale-achievements {
        animation: scalefadeInAchievements 2s ease-in-out infinite;
    }

    .animate-price-achievements {
        animation: pricefadeInAchievements 2s ease-in-out infinite;
    }

    /* Common page css */

    .text-truncate-line-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        min-height: 3em;
    }


    @media only screen and (max-width: 500px) {
        .text-truncate-line-2 {
            -webkit-line-clamp: 2;
            min-height: 3em;
            font-size: 13px;
        }

        .bannerVideoHome {
            margin-top: 20px;
        }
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

    .productCustomSize {
        width: 100% !important;
        height: auto;
        aspect-ratio: 1/1;
        object-fit: cover;
    }

    .shopProductCustomSize {
        width: 100% !important;
        height: auto;
        aspect-ratio: 1/1;
        object-fit: cover;
    }

    .text-primary {
        color: #ED1C24 !important;
    }

    .bg-primary {
        background-color: #ED1C24 !important;
    }

    .btn-primary {
        background-color: #ED1C24;
        border-color: #ED1C24;
    }

    .btn-outline-primary {
        color: #ED1C24;
        border-color: #ED1C24;
    }

    .border-primary {
        border-color: #ED1C24 !important;
    }

    #social-links ul {
        /* border: 1px solid red; */
        padding: 0px;
    }

    #social-links ul li {
        display: inline-block;
    }

    #social-links ul li {
        padding: 1px 9px;
        margin: 2px;
        font-size: 22px;
        color: #ED1C24;
        background-color: white;
        box-shadow: 2px 2px 5px #ED1C24;
        border-radius: 5px;
    }


    .logo-container {
        position: relative;
        display: inline-block;
        overflow: hidden;
    }

    .logo-effect {
        display: block;
        position: relative;
        z-index: 1;
        animation: wave 5s infinite ease-in-out;
    }

    /* White shine effect */
    .logo-container::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.8) 50%, rgba(255, 255, 255, 0) 100%);
        animation: shine-animation 2s infinite linear;
        z-index: 2;
    }

    /* Waving animation */
    @keyframes wave {
        0% {
            transform: rotate(0deg) scale(1);
        }

        25% {
            transform: rotate(-0.5deg) scale(1.02);
        }

        50% {
            transform: rotate(0deg) scale(1);
        }

        75% {
            transform: rotate(0.5deg) scale(1.02);
        }

        100% {
            transform: rotate(0deg) scale(1);
        }
    }

    /* Shining animation */
    @keyframes shine-animation {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    /* Button container with relative positioning */
    .btn-effect {
        position: relative;
        overflow: hidden;
        display: inline-block;
        transition: transform 0.3s ease-in-out;
    }

    /* White shine effect */
    .btn-effect::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.5) 50%, rgba(255, 255, 255, 0) 100%);
        animation: shine-animation 2s infinite linear;
    }

    /* Button hover effect for slight scale */
    .btn-effect:hover {
        transform: scale(1.05);
    }

    /* Shining animation */
    @keyframes shine-animation {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    .psfm-mobile-action-strip {
        display: none;
    }

    @media (max-width: 1199.98px) {
        .psfm-mobile-action-strip {
            display: block;
            position: fixed;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: 2147483000;
            background: #ffffff;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            border-bottom: 0;
            box-shadow: 0 -12px 28px rgba(15, 23, 42, 0.14);
        }

        .psfm-mobile-action-strip .container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .psfm-mobile-action-strip a {
            min-width: 0;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 10px;
            border-radius: 999px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.82rem;
            font-weight: 800;
            line-height: 1.15;
            text-align: center;
            box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.08);
            overflow-wrap: anywhere;
        }

        .psfm-mobile-action-strip a:first-child,
        .psfm-mobile-action-strip a:last-child {
            background: #ED1C24;
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(237, 28, 36, 0.18);
        }

        .psfm-mobile-action-strip i {
            flex: 0 0 auto;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 360px) {
        .psfm-mobile-action-strip a {
            gap: 5px;
            padding-inline: 7px;
            font-size: 0.76rem;
        }
    }

    /* Premium conversion motion polish: lightweight, CSS-only, and SEO-safe. */
    @keyframes psfmPremiumFadeLift {
        from {
            opacity: 0;
            transform: translate3d(0, 14px, 0);
        }

        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes psfmPremiumSoftGlow {
        0%,
        100% {
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
        }

        50% {
            box-shadow: 0 18px 44px rgba(237, 28, 36, 0.14);
        }
    }

    .homepage-hero .hero-copy,
    .homepage-hero .hero-panel,
    .homepage-shell .homepage-section-intro,
    .service-intent-item,
    .service-operating-model-card,
    .seo-card,
    .seo-list-card,
    .seo-link-card,
    .seo-process-card,
    .premium-product-layout > *,
    .premium-product-card,
    .premium-product-section {
        animation: psfmPremiumFadeLift 560ms ease-out both;
        will-change: transform, opacity;
    }

    .homepage-hero .hero-panel,
    .service-operating-model-card:nth-child(2),
    .seo-link-card:nth-child(2),
    .premium-product-card:nth-child(2) {
        animation-delay: 80ms;
    }

    .service-operating-model-card:nth-child(3),
    .seo-link-card:nth-child(3),
    .premium-product-card:nth-child(3) {
        animation-delay: 140ms;
    }

    .service-operating-model-card:nth-child(4),
    .premium-product-section:nth-of-type(2) {
        animation-delay: 190ms;
    }

    .service-operating-model-card:nth-child(5),
    .premium-product-section:nth-of-type(3) {
        animation-delay: 230ms;
    }

    .theme-btn,
    .theme-btn-white,
    .psfm-cta-pill,
    .seo-link-card,
    .seo-list-card,
    .service-operating-model-card,
    .premium-product-card,
    .premium-product-section {
        transition:
            transform 180ms ease,
            box-shadow 180ms ease,
            border-color 180ms ease,
            background-color 180ms ease,
            color 180ms ease;
    }

    .theme-btn:hover,
    .theme-btn-white:hover,
    .psfm-cta-pill:hover {
        transform: translateY(-2px);
    }

    .seo-link-card:hover,
    .seo-list-card:hover,
    .service-operating-model-card:hover,
    .premium-product-card:hover {
        transform: translateY(-4px);
        border-color: rgba(237, 28, 36, 0.22);
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.12);
    }

    .homepage-hero .hero-actions .theme-btn:first-child,
    .seo-hero .seo-cta-group .theme-btn:first-child,
    .seo-banner .seo-cta-group .theme-btn:first-child,
    .premium-product-actions .theme-btn:first-child {
        animation: psfmPremiumSoftGlow 3.8s ease-in-out infinite;
    }

    .psfm-mobile-action-strip a {
        transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
    }

    .psfm-mobile-action-strip a:active {
        transform: scale(0.98);
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.001ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
            transition-duration: 0.001ms !important;
        }

        .homepage-hero .hero-actions .theme-btn:first-child,
        .seo-hero .seo-cta-group .theme-btn:first-child,
        .seo-banner .seo-cta-group .theme-btn:first-child,
        .premium-product-actions .theme-btn:first-child {
            animation: none !important;
        }
    }
</style>
