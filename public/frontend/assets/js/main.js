// PSFM GTM data layer bridge for Meta/GA conversion events.
(function () {
    "use strict";

    window.dataLayer = window.dataLayer || [];

    var standardEventMap = {
        contact_form_submit: 'Lead',
        quote_click: 'Lead',
        whatsapp_click: 'Contact',
        call_click: 'Contact',
        email_click: 'Contact',
        career_application_submit: 'SubmitApplication',
        vendor_registration_submit: 'Lead',
        psfm_ai_lead_submit: 'Lead'
    };

    function closestTrackedElement(target) {
        return target && target.closest ? target.closest('[data-psfm-event]') : null;
    }

    function readField(form, names) {
        if (!form || !form.elements) {
            return '';
        }

        for (var index = 0; index < names.length; index += 1) {
            var field = form.elements[names[index]];
            if (field && typeof field.value === 'string' && field.value.trim()) {
                return field.value.trim();
            }
        }

        return '';
    }

    function pageContext(element) {
        var url = new URL(window.location.href);
        var pathParts = url.pathname.split('/').filter(Boolean);
        var locale = document.documentElement.lang || '';

        return {
            page_url: url.href,
            page_path: url.pathname,
            page_title: document.title,
            locale: locale,
            service: element && element.dataset ? (element.dataset.psfmService || url.searchParams.get('service') || '') : '',
            city: element && element.dataset ? (element.dataset.psfmCity || url.searchParams.get('location') || url.searchParams.get('city') || '') : '',
            source_path_group: pathParts[0] || 'home'
        };
    }

    function pushPsfmEvent(eventName, element, extra) {
        if (!eventName) {
            return;
        }

        var standardEvent = standardEventMap[eventName] || 'CustomEvent';
        var cta = element && element.dataset ? (element.dataset.psfmCta || '') : '';
        var payload = Object.assign(pageContext(element), {
            event: eventName,
            psfm_event: eventName,
            meta_standard_event: standardEvent,
            cta_label: cta,
            link_url: element && element.href ? element.href : '',
            lead_source: 'premium-sa.com',
            business_unit: 'facility_management'
        }, extra || {});

        window.dataLayer.push(payload);

        if (typeof window.fbq === 'function') {
            var metaPayload = {
                content_name: payload.cta_label || payload.psfm_event,
                content_category: payload.business_unit,
                page_url: payload.page_url,
                page_path: payload.page_path,
                service: payload.service,
                city: payload.city,
                lead_source: payload.lead_source,
                psfm_event: payload.psfm_event
            };

            if (standardEvent === 'CustomEvent') {
                window.fbq('trackCustom', eventName, metaPayload);
                return;
            }

            window.fbq('track', standardEvent, metaPayload);
        }
    }

    document.addEventListener('click', function (event) {
        var tracked = closestTrackedElement(event.target);

        if (!tracked || tracked.tagName === 'FORM') {
            return;
        }

        pushPsfmEvent(tracked.dataset.psfmEvent, tracked);
    }, true);

    document.addEventListener('submit', function (event) {
        var form = closestTrackedElement(event.target);

        if (!form || form.tagName !== 'FORM') {
            return;
        }

        pushPsfmEvent(form.dataset.psfmEvent, form, {
            enquiry_type: readField(form, ['subject', 'service', 'category', 'job_category', 'position', 'career_id']),
            customer_city: readField(form, ['city', 'location', 'current_location']),
            has_email: readField(form, ['email']) ? 'yes' : 'no',
            has_phone: readField(form, ['phone', 'mobile', 'whatsapp', 'contact_number']) ? 'yes' : 'no'
        });
    }, true);
})();

/* =====================================================
Template Name   : Spacex
Description     : Office Rental And Coworking Space HTML5 Template
Author          : Themesland
Version         : 1.2
=======================================================*/

(function ($) {
    "use strict";

    var isRtl = $('html').attr('dir') === 'rtl';
    var isSmallViewport = window.matchMedia && window.matchMedia('(max-width: 991.98px)').matches;
    var useStaticMobileHomeCarousels = isSmallViewport && document.querySelector('.homepage-hero');

    // Add consistent desktop/tablet CTAs to shared breadcrumb heroes without touching each CMS page.
    $(document).on('ready', function () {
        var cta = window.PSFM_BREADCRUMB_CTA || {};

        $('.site-breadcrumb-wrapper .container').each(function () {
            var $container = $(this);

            if ($container.find('.psfm-breadcrumb-actions').length || !cta.callHref || !cta.emailHref) {
                return;
            }

            var callLabel = cta.callLabel || 'Call Now';
            var emailLabel = cta.emailLabel || 'Email Us';
            var quoteLabel = cta.quoteLabel || 'Request Quote';
            var quoteButton = cta.quoteHref ? [
                '<a class="psfm-breadcrumb-action psfm-breadcrumb-action-quote" href="' + cta.quoteHref + '">',
                '<span>' + quoteLabel + '</span><i class="far fa-arrow-right" aria-hidden="true"></i>',
                '</a>'
            ].join('') : '';
            var actions = [
                '<div class="psfm-breadcrumb-actions" aria-label="Page contact actions">',
                quoteButton,
                '<a class="psfm-breadcrumb-action" href="' + cta.callHref + '">',
                '<span>' + callLabel + '</span><i class="fas fa-phone-alt" aria-hidden="true"></i>',
                '</a>',
                '<a class="psfm-breadcrumb-action psfm-breadcrumb-action-mail" href="' + cta.emailHref + '">',
                '<span>' + emailLabel + '</span><i class="far fa-envelope" aria-hidden="true"></i>',
                '</a>',
                '</div>'
            ].join('');

            $container.append(actions);
        });
    });

    //Header Search
    if ($('.search-box-outer').length) {
        $('.search-box-outer').on('click', function () {
            $('body').addClass('search-active');
        });
        $('.close-search').on('click', function () {
            $('body').removeClass('search-active');
        });
    }



    // data-background    
    $(document).on('ready', function () {
        $("[data-background]").each(function () {
            $(this).css("background-image", "url(" + $(this).attr("data-background") + ")");
        });
    });


    // wow init
    if (!isSmallViewport && typeof WOW !== 'undefined' && $('.wow').length) {
        new WOW().init();
    }


    // hero slider
    if ($.fn.owlCarousel && $('.hero-slider').length) {
        $('.hero-slider').owlCarousel({
        loop: true,
        nav: true,
        dots: false,
        margin: 0,
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 5000,
        items: 1,
        rtl: isRtl,
        navText: isRtl ? [
            "<i class='far fa-long-arrow-right'></i>",
            "<i class='far fa-long-arrow-left'></i>"
        ] : [
            "<i class='far fa-long-arrow-left'></i>",
            "<i class='far fa-long-arrow-right'></i>"
        ],

        onInitialized: function(event) {
        var $firstAnimatingElements = $('.owl-item').eq(event.item.index).find("[data-animation]");
        doAnimations($firstAnimatingElements);
        },

        onChanged: function(event){
        var $firstAnimatingElements = $('.owl-item').eq(event.item.index).find("[data-animation]");
        doAnimations($firstAnimatingElements);
        }
    });

    //hero slider do animations
    function doAnimations(elements) {
		var animationEndEvents = 'webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend';
		elements.each(function () {
			var $this = $(this);
			var $animationDelay = $this.data('delay');
			var $animationDuration = $this.data('duration');
			var $animationType = 'animated ' + $this.data('animation');
			$this.css({
				'animation-delay': $animationDelay,
				'-webkit-animation-delay': $animationDelay,
                'animation-duration': $animationDuration,
                '-webkit-animation-duration': $animationDuration,
			});
			$this.addClass($animationType).one(animationEndEvents, function () {
				$this.removeClass($animationType);
			});
		});
	}
    }


    // partner-slider
    if ($.fn.owlCarousel && $('.partner-slider').length) {
        $('.partner-slider').owlCarousel({
        loop: true,
        margin: 24,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 2600,
        smartSpeed: 850,
        slideTransition: 'linear',
        autoplayHoverPause: true,
        rtl: isRtl,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 4
            },
            1000: {
                items: 6
            }
        }
    });
    }


    // testimonial-slider
    if (!useStaticMobileHomeCarousels && $.fn.owlCarousel && $('.testimonial-slider').length) {
        $('.testimonial-slider').owlCarousel({
        loop: true,
        margin: 26,
        nav: true,
        dots: true,
        navText: isRtl ? [
            "<i class='far fa-long-arrow-right'></i>",
            "<i class='far fa-long-arrow-left'></i>"
        ] : [
            "<i class='far fa-long-arrow-left'></i>",
            "<i class='far fa-long-arrow-right'></i>"
        ],
        autoplay: true,
        autoplayTimeout: 5600,
        smartSpeed: 760,
        autoplayHoverPause: true,
        touchDrag: true,
        mouseDrag: true,
        rtl: isRtl,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 2
            },
            1000: {
                items: 3
            }
        }
        });

    // service-highlight-slider
    if (!useStaticMobileHomeCarousels && $.fn.owlCarousel && $('.service-highlight-slider').length) {
        $('.service-highlight-slider').owlCarousel({
        loop: true,
        margin: 22,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5200,
        smartSpeed: 760,
        autoplayHoverPause: true,
        touchDrag: true,
        mouseDrag: true,
        rtl: isRtl,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            1200: {
                items: 3
            }
        }
        });
    }


    // workspace-slider
    if ($.fn.owlCarousel && $('.workspace-slider').length) {
        $('.workspace-slider').owlCarousel({
        loop: true,
        margin: 30,
        nav: false,
        navText: [
            "<i class='far fa-long-arrow-left'></i>",
            "<i class='far fa-long-arrow-right'></i>"
        ],
        dots: true,
        autoplay: true,
        rtl: isRtl,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 2
            },
            1000: {
                items: 3
            }
        }
        });
    }



    // preloader
    $(window).on('load', function () {
        $(".preloader").fadeOut("slow");
        });
    }

    // project-highlight-slider
    if (!useStaticMobileHomeCarousels && $.fn.owlCarousel && $('.project-highlight-slider').length) {
        $('.project-highlight-slider').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        navText: isRtl ? [
            "<i class='far fa-long-arrow-right'></i>",
            "<i class='far fa-long-arrow-left'></i>"
        ] : [
            "<i class='far fa-long-arrow-left'></i>",
            "<i class='far fa-long-arrow-right'></i>"
        ],
        autoplay: true,
        autoplayTimeout: 5200,
        smartSpeed: 760,
        autoplayHoverPause: true,
        touchDrag: true,
        mouseDrag: true,
        rtl: isRtl,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            1200: {
                items: 3
            }
        }
        });
    }


    // fun fact counter
    if ($.fn.countTo && $.fn.appear && $('.counter').length) {
        $('.counter').countTo();
        $('.counter-box').appear(function () {
            $('.counter').countTo();
        }, {
            accY: -100
        });
    }


    // magnific popup init
    if ($.fn.magnificPopup && $('.popup-gallery').length) {
        $(".popup-gallery").magnificPopup({
        delegate: '.popup-img',
        type: 'image',
        gallery: {
            enabled: true
        },
        });
    }

    if ($.fn.magnificPopup && $(".popup-youtube, .popup-vimeo, .popup-gmaps").length) {
        $(".popup-youtube, .popup-vimeo, .popup-gmaps").magnificPopup({
        type: "iframe",
        mainClass: "mfp-fade",
        removalDelay: 160,
        preloader: false,
        fixedContentPos: false
        });
    }



    // scroll to top
    var $scrollTopButton = $("#scroll-top");
    var scrollUiTicking = false;

    function updateScrollUi() {
        var shouldShow = document.body.scrollTop > 100 || document.documentElement.scrollTop > 100;
        var isVisible = $scrollTopButton.hasClass('psfm-scroll-top-visible');

        if (shouldShow !== isVisible) {
            $scrollTopButton.toggleClass('psfm-scroll-top-visible', shouldShow).toggle(shouldShow);
        }

        scrollUiTicking = false;
    }

    $(window).on('scroll', function () {
        if (scrollUiTicking) {
            return;
        }

        scrollUiTicking = true;
        window.requestAnimationFrame(updateScrollUi);
    });

    $("#scroll-top").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 1500);
        return false;
    });


    if (!document.querySelector('header.header')) {
        var navbarTicking = false;

        $(window).on('scroll', function () {
            if (navbarTicking) {
                return;
            }

            navbarTicking = true;
            window.requestAnimationFrame(function () {
                $('.navbar').toggleClass("fixed-top", $(window).scrollTop() > 50);
                navbarTicking = false;
            });
        });
    }


    // countdown
    if ($('#countdown').length) {
        $('#countdown').countdown('2030/01/30', function (event) {
            $(this).html(event.strftime('' + '<div class="row">' + '<div class="col countdown-single">' + '<h2 class="mb-0">%-D</h2>' + '<h5 class="mb-0">Day%!d</h5>' + '</div>' + '<div class="col countdown-single">' + '<h2 class="mb-0">%H</h2>' + '<h5 class="mb-0">Hours</h5>' + '</div>' + '<div class="col countdown-single">' + '<h2 class="mb-0">%M</h2>' + '<h5 class="mb-0">Minutes</h5>' + '</div>' + '<div class="col countdown-single">' + '<h2 class="mb-0">%S</h2>' + '<h5 class="mb-0">Seconds</h5>' + '</div>' + '</div>'));
        });
    }

    // date

    let date= new Date().getFullYear();
    $("#date").html(date);


    // project filter
    $(window).on('load', function () {
        if($.fn.isotope && $(".filter-box").children().length > 0 ) {
            $(".filter-box").isotope({
                itemSelector: '.filter-item',
                masonry: {
                  columnWidth: 1
                },
            });

            $('.filter-btns').on( 'click', 'li', function() {
                var filterValue = $(this).attr('data-filter');
                $(".filter-box").isotope({ filter: filterValue });
            });

            $(".filter-btns li").each(function(){
                $(this).on("click", function(){
                    $(this).siblings("li.active").removeClass("active"); 
                    $(this).addClass("active");
                });
            });
        }
    });


    // PSFM premium motion layer: lightweight reveal, hero entrance, and micro-interactions.
    $(document).on('ready', function () {
        var root = document.documentElement;
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (isSmallViewport) {
            root.classList.add('psfm-mobile-motion-lite');
            return;
        }

        var revealSelectors = [
            '.site-heading',
            '.homepage-proof-strip',
            '.homepage-seo-authority',
            '.seo-authority-card',
            '.proof-signal-card',
            '.proof-metric-card',
            '.service-item',
            '.service-card',
            '.psfm-buying-card',
            '.psfm-service-group',
            '.psfm-service-card',
            '.service-trust-card',
            '.location-trust-card',
            '.jeddah-buyer-card',
            '.seo-card',
            '.seo-list-card',
            '.contact-wrapper',
            '.contact-content',
            '.contact-form',
            '.contact-coverage-card',
            '.blog-item',
            '.blog-detail-card',
            '.blog-related-panel',
            '.project-item',
            '.workspace-item',
            '.testimonial-item',
            '.client-trust-card',
            '.psfm-corporate-readiness',
            '.psfm-readiness-card',
            '.footer-widget-box'
        ].join(',');

        var heroItems = [
            '.homepage-hero .hero-kicker',
            '.homepage-hero .hero-main-title',
            '.homepage-hero .hero-copy > p',
            '.homepage-hero .hero-actions',
            '.homepage-hero .hero-market-note',
            '.homepage-hero .hero-visual-wrap'
        ];

        heroItems.forEach(function (selector, index) {
            document.querySelectorAll(selector).forEach(function (element) {
                element.classList.add('psfm-hero-motion');
                element.style.setProperty('--psfm-motion-delay', (index * 85) + 'ms');
            });
        });

        var revealItems = Array.prototype.slice.call(document.querySelectorAll(revealSelectors))
            .filter(function (element) {
                return !element.closest('.navbar, .search-popup, .message') && !element.hasAttribute('data-psfm-reveal');
            });

        revealItems.forEach(function (element, index) {
            element.setAttribute('data-psfm-reveal', '');
            element.style.setProperty('--psfm-reveal-delay', (Math.min(index % 6, 5) * 55) + 'ms');
        });

        root.classList.add('psfm-motion-ready');

        if (reduceMotion) {
            root.classList.add('psfm-reduced-motion');
            revealItems.forEach(function (element) {
                element.classList.add('is-visible');
            });
            document.querySelectorAll('.psfm-hero-motion').forEach(function (element) {
                element.classList.add('is-visible');
            });
            return;
        }

        if ('IntersectionObserver' in window) {
            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, {
                root: null,
                rootMargin: '0px 0px -10% 0px',
                threshold: 0.12
            });

            revealItems.forEach(function (element) {
                revealObserver.observe(element);
            });
        } else {
            revealItems.forEach(function (element) {
                element.classList.add('is-visible');
            });
        }

        requestAnimationFrame(function () {
            document.querySelectorAll('.psfm-hero-motion').forEach(function (element) {
                element.classList.add('is-visible');
            });
        });

        document.addEventListener('click', function (event) {
            var interactive = event.target.closest('.theme-btn, .theme-btn-white, .theme-btn-outline, .psfm-breadcrumb-action, .psfm-buying-card, .service-card, .service-item, button, [role="button"]');

            if (!interactive) {
                return;
            }

            interactive.classList.remove('psfm-is-pressing');
            void interactive.offsetWidth;
            interactive.classList.add('psfm-is-pressing');

            window.setTimeout(function () {
                interactive.classList.remove('psfm-is-pressing');
            }, 220);
        }, { passive: true });

        document.addEventListener('focusin', function (event) {
            var field = event.target.closest('input, select, textarea');

            if (!field) {
                return;
            }

            var group = field.closest('.form-group, .mb-3, .contact-info, .contact-form');
            if (group) {
                group.classList.add('psfm-field-active');
            }
        });

        document.addEventListener('focusout', function (event) {
            var field = event.target.closest('input, select, textarea');

            if (!field) {
                return;
            }

            var group = field.closest('.form-group, .mb-3, .contact-info, .contact-form');
            if (group) {
                group.classList.remove('psfm-field-active');
            }
        });

        (function initPsfmMobileNavigationFallback() {
            var nav = document.getElementById('main_nav');
            var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-bs-target="#main_nav"], [aria-controls="main_nav"]'));

            if (!nav || !toggles.length || nav.dataset.psfmNavFallback === 'ready') {
                return;
            }

            nav.dataset.psfmNavFallback = 'ready';

            function setMenuState(open) {
                nav.classList.remove('collapsing');
                nav.classList.add('collapse');
                nav.classList.toggle('show', open);
                document.body.classList.toggle('psfm-nav-open', open);
                toggles.forEach(function (toggle) {
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });

                if (!open) {
                    Array.prototype.slice.call(nav.querySelectorAll('.dropdown-menu.show, .dropdown-toggle.show')).forEach(function (element) {
                        element.classList.remove('show');
                        element.removeAttribute('aria-expanded');
                    });
                }
            }

            function isOpen() {
                return nav.classList.contains('show');
            }

            toggles.forEach(function (toggle) {
                toggle.addEventListener('click', function () {
                    var wasOpen = isOpen();

                    window.setTimeout(function () {
                        var expanded = toggle.getAttribute('aria-expanded') === 'true';
                        var stillSame = isOpen() === wasOpen && expanded === wasOpen && !nav.classList.contains('collapsing');

                        if (stillSame) {
                            setMenuState(!wasOpen);
                            return;
                        }

                        document.body.classList.toggle('psfm-nav-open', isOpen() || expanded);
                    }, 160);
                });
            });

            nav.addEventListener('click', function (event) {
                var link = event.target.closest('a');

                if (!link || link.getAttribute('data-bs-toggle') === 'dropdown' || link.classList.contains('dropdown-toggle')) {
                    return;
                }

                setMenuState(false);
            });

            document.addEventListener('click', function (event) {
                if (!isOpen()) {
                    return;
                }

                if (event.target.closest('.main-navigation')) {
                    return;
                }

                setMenuState(false);
            });

            function closeMenuFromKeyboard(event) {
                if ((event.key === 'Escape' || event.key === 'Esc') && isOpen()) {
                    setMenuState(false);
                }
            }

            document.addEventListener('keydown', closeMenuFromKeyboard, true);
            document.addEventListener('keyup', closeMenuFromKeyboard, true);
        })();
    });

})(jQuery);

// PSFM mobile drawer reliability fallback. Kept outside the legacy jQuery ready
// handlers so the menu works consistently with the current jQuery/Bootstrap stack.
(function () {
    "use strict";

    function initPsfmMobileNavigationFallback() {
        var nav = document.getElementById('main_nav');
        var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-bs-target="#main_nav"], [aria-controls="main_nav"]'));

        if (!nav || !toggles.length || nav.dataset.psfmNavFallback === 'ready') {
            return;
        }

        nav.dataset.psfmNavFallback = 'ready';

        function setMenuState(open) {
            nav.classList.remove('collapsing');
            nav.classList.add('collapse');
            nav.classList.toggle('show', open);
            document.body.classList.toggle('psfm-nav-open', open);
            toggles.forEach(function (toggle) {
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            if (!open) {
                Array.prototype.slice.call(nav.querySelectorAll('.dropdown-menu.show, .dropdown-toggle.show')).forEach(function (element) {
                    element.classList.remove('show');
                    element.removeAttribute('aria-expanded');
                });
            }
        }

        function isOpen() {
            return nav.classList.contains('show');
        }

        toggles.forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                var wasOpen = isOpen();

                window.setTimeout(function () {
                    var expanded = toggle.getAttribute('aria-expanded') === 'true';
                    var unchanged = isOpen() === wasOpen && expanded === wasOpen && !nav.classList.contains('collapsing');

                    if (unchanged) {
                        setMenuState(!wasOpen);
                        return;
                    }

                    document.body.classList.toggle('psfm-nav-open', isOpen() || expanded);
                }, 160);
            });
        });

        nav.addEventListener('click', function (event) {
            var link = event.target.closest('a');

            if (!link || link.getAttribute('data-bs-toggle') === 'dropdown' || link.classList.contains('dropdown-toggle')) {
                return;
            }

            setMenuState(false);
        });

        document.addEventListener('click', function (event) {
            if (!isOpen() || event.target.closest('.main-navigation')) {
                return;
            }

            setMenuState(false);
        });

        function closeMenuFromKeyboard(event) {
            if ((event.key === 'Escape' || event.key === 'Esc') && isOpen()) {
                setMenuState(false);
            }
        }

        document.addEventListener('keydown', closeMenuFromKeyboard, true);
        document.addEventListener('keyup', closeMenuFromKeyboard, true);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPsfmMobileNavigationFallback);
    } else {
        initPsfmMobileNavigationFallback();
    }
})();


// PSFM locked mobile header: force a reliable drawer toggle on narrow screens.
// This avoids Bootstrap/jQuery timing conflicts on 319px phones while leaving
// desktop dropdown behavior untouched.
(function () {
    "use strict";

    function initPsfmLockedHeaderToggle() {
        var nav = document.getElementById('main_nav');
        var toggles = Array.prototype.slice.call(document.querySelectorAll('.navbar-toggler[data-bs-target="#main_nav"], .psfm-mobile-fixed-menu[data-bs-target="#main_nav"]'));

        if (!nav || !toggles.length || nav.dataset.psfmHeaderLockToggle === 'ready') {
            return;
        }

        nav.dataset.psfmHeaderLockToggle = 'ready';

        function isMobileHeader() {
            return window.matchMedia && window.matchMedia('(max-width: 1199.98px)').matches;
        }

        function setMenuState(open) {
            nav.classList.remove('collapsing');
            nav.classList.add('collapse');
            nav.classList.toggle('show', open);
            document.body.classList.toggle('psfm-nav-open', open);
            toggles.forEach(function (toggle) {
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            if (!open) {
                Array.prototype.slice.call(nav.querySelectorAll('.dropdown-menu.show, .dropdown-toggle.show')).forEach(function (element) {
                    element.classList.remove('show');
                    element.removeAttribute('aria-expanded');
                });
            }
        }

        function toggleMenu(event) {
            if (!isMobileHeader()) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            setMenuState(!nav.classList.contains('show'));
        }

        toggles.forEach(function (toggle) {
            toggle.addEventListener('click', toggleMenu, true);
        });

        document.addEventListener('click', function (event) {
            if (!isMobileHeader() || !nav.classList.contains('show') || event.target.closest('.main-navigation')) {
                return;
            }

            setMenuState(false);
        }, true);

        window.addEventListener('resize', function () {
            if (!isMobileHeader()) {
                setMenuState(false);
            }
        }, { passive: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPsfmLockedHeaderToggle);
    } else {
        initPsfmLockedHeaderToggle();
    }
})();










