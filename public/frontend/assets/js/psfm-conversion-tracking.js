(function(w, d) {
    'use strict';

    function initPsfmConversionTracking() {
        var config = w.PSFM_TRACKING_CONFIG || {};
        w.dataLayer = w.dataLayer || [];

        var psfmLeadCaptureUrl = config.leadCaptureUrl || '';
        var psfmCsrfToken = (d.querySelector('meta[name="csrf-token"]') || {}).content || config.csrfToken || '';
        var psfmRecaptchaSiteKey = config.recaptchaSiteKey || '';
        var psfmRecaptchaEnabled = Boolean(config.recaptchaEnabled && psfmRecaptchaSiteKey);
        var psfmRecaptchaMode = config.recaptchaMode || 'classic';
        var psfmRecaptchaScript = null;
        var recaptchaFailureMessage = config.recaptchaFailureMessage || 'We could not verify this request. Please refresh the page and submit again.';

        function psfmRecaptchaApi() {
            if (!w.grecaptcha) {
                return null;
            }

            if (psfmRecaptchaMode === 'enterprise' && w.grecaptcha.enterprise && typeof w.grecaptcha.enterprise.execute === 'function') {
                return w.grecaptcha.enterprise;
            }

            if (typeof w.grecaptcha.execute === 'function') {
                return w.grecaptcha;
            }

            return null;
        }

        function waitForPsfmRecaptchaApi(timeoutMs) {
            var startedAt = Date.now();

            return new Promise(function(resolve) {
                function check() {
                    var recaptchaApi = psfmRecaptchaApi();

                    if (recaptchaApi) {
                        resolve(recaptchaApi);
                        return;
                    }

                    if (Date.now() - startedAt >= timeoutMs) {
                        resolve(null);
                        return;
                    }

                    w.setTimeout(check, 100);
                }

                check();
            });
        }

        function loadPsfmRecaptcha() {
            if (!psfmRecaptchaEnabled || !psfmRecaptchaSiteKey) {
                return Promise.resolve(false);
            }

            if (psfmRecaptchaApi()) {
                return Promise.resolve(true);
            }

            if (psfmRecaptchaScript) {
                return psfmRecaptchaScript;
            }

            psfmRecaptchaScript = new Promise(function(resolve) {
                var script = d.createElement('script');
                var recaptchaScriptBase = psfmRecaptchaMode === 'enterprise'
                    ? 'https://www.google.com/recaptcha/enterprise.js?render='
                    : 'https://www.google.com/recaptcha/api.js?render=';

                script.src = recaptchaScriptBase + encodeURIComponent(psfmRecaptchaSiteKey);
                script.async = true;
                script.defer = true;
                script.onload = function() {
                    resolve(true);
                };
                script.onerror = function() {
                    resolve(false);
                };
                d.head.appendChild(script);
            });

            return psfmRecaptchaScript;
        }

        w.psfmGetRecaptchaToken = function(action) {
            return loadPsfmRecaptcha().then(function(loaded) {
                return waitForPsfmRecaptchaApi(5000).then(function(recaptchaApi) {
                    if (!loaded || !recaptchaApi) {
                        return '';
                    }

                    return new Promise(function(resolve) {
                        recaptchaApi.ready(function() {
                            recaptchaApi.execute(psfmRecaptchaSiteKey, {
                                action: action || 'psfm_form_submit'
                            }).then(resolve).catch(function() {
                                resolve('');
                            });
                        });
                    });
                });
            });
        };

        function psfmRecaptchaAction(form) {
            var eventName = form.dataset.psfmEvent || 'form_submit';

            return 'psfm_' + String(eventName).toLowerCase().replace(/[^a-z0-9_]+/g, '_').slice(0, 60);
        }

        function attachRecaptchaToken(form, token) {
            var input;

            if (!token) {
                return;
            }

            input = form.querySelector('input[name="recaptcha_token"]');

            if (!input) {
                input = d.createElement('input');
                input.type = 'hidden';
                input.name = 'recaptcha_token';
                form.appendChild(input);
            }

            input.value = token;
        }

        function psfmHash(value) {
            var hash = 0;
            var input = String(value || '');
            var i;

            for (i = 0; i < input.length; i += 1) {
                hash = ((hash << 5) - hash) + input.charCodeAt(i);
                hash |= 0;
            }

            return Math.abs(hash).toString(36);
        }

        function recentlyCaptured(key) {
            try {
                var storageKey = 'psfm-lead-click-' + key;
                var previous = Number(sessionStorage.getItem(storageKey) || 0);
                var now = Date.now();

                if (previous && now - previous < 10 * 60 * 1000) {
                    return true;
                }

                sessionStorage.setItem(storageKey, String(now));
            } catch (error) {
                return false;
            }

            return false;
        }

        function sendLeadClick(payload) {
            var dedupeKey;
            var body;

            if (!psfmLeadCaptureUrl || !payload || !payload.source_event) {
                return;
            }

            dedupeKey = psfmHash([
                payload.source_event,
                payload.href || '',
                payload.page_url || '',
                payload.service_slug || payload.service_requested || ''
            ].join('|'));

            if (recentlyCaptured(dedupeKey)) {
                return;
            }

            payload.dedupe_key = dedupeKey;

            body = new FormData();
            body.append('_token', psfmCsrfToken);
            body.append('payload', JSON.stringify(payload));

            if (navigator.sendBeacon) {
                navigator.sendBeacon(psfmLeadCaptureUrl, body);
                return;
            }

            fetch(psfmLeadCaptureUrl, {
                method: 'POST',
                body: body,
                credentials: 'same-origin',
                keepalive: true,
                headers: {
                    'X-CSRF-TOKEN': psfmCsrfToken
                }
            }).catch(function() {});
        }

        function psfmConversionType(action) {
            var normalized = String(action || '').toLowerCase();

            if (normalized.indexOf('whatsapp') !== -1) {
                return 'whatsapp_lead';
            }

            if (normalized.indexOf('call') !== -1) {
                return 'call_lead';
            }

            if (normalized.indexOf('email') !== -1) {
                return 'email_lead';
            }

            if (normalized.indexOf('quote') !== -1 || normalized.indexOf('proposal') !== -1 || normalized.indexOf('contact') !== -1) {
                return 'quote_lead';
            }

            if (normalized.indexOf('booking') !== -1 || normalized.indexOf('service') !== -1) {
                return 'service_lead';
            }

            return 'lead_engagement';
        }

        function psfmTrackingSlug(value, separator) {
            var slugSeparator = separator || '_';

            return String(value || '')
                .trim()
                .toLowerCase()
                .replace(/&/g, ' and ')
                .replace(/[^a-z0-9]+/g, slugSeparator)
                .replace(new RegExp('^' + slugSeparator + '+|' + slugSeparator + '+$', 'g'), '')
                .slice(0, 100);
        }

        function psfmAttributeName(datasetKey) {
            return 'data-' + datasetKey.replace(/[A-Z]/g, function(match) {
                return '-' + match.toLowerCase();
            });
        }

        function psfmDataValue(element, datasetKeys) {
            var keys = Array.isArray(datasetKeys) ? datasetKeys : [datasetKeys];
            var i;
            var key;
            var attributeName;
            var owner;

            for (i = 0; i < keys.length; i += 1) {
                key = keys[i];

                if (element && element.dataset && element.dataset[key]) {
                    return element.dataset[key];
                }
            }

            for (i = 0; i < keys.length; i += 1) {
                key = keys[i];
                attributeName = psfmAttributeName(key);
                owner = element && element.closest ? element.closest('[' + attributeName + ']') : null;

                if (owner) {
                    return owner.getAttribute(attributeName) || '';
                }
            }

            return '';
        }

        function psfmLocale() {
            var htmlLang = (d.documentElement.getAttribute('lang') || '').trim();

            if (htmlLang) {
                return htmlLang;
            }

            return d.documentElement.getAttribute('dir') === 'rtl' ? 'ar' : 'en';
        }

        function psfmHrefPath(href) {
            if (!href || href.indexOf('tel:') === 0 || href.indexOf('mailto:') === 0) {
                return '';
            }

            try {
                return new URL(href, w.location.href).pathname || '';
            } catch (error) {
                return '';
            }
        }

        function psfmInferCity(value) {
            var normalized = String(value || '').toLowerCase();
            var cities = [
                ['al-khobar', 'khobar'],
                ['khobar', 'khobar'],
                ['jeddah', 'jeddah'],
                ['riyadh', 'riyadh'],
                ['dammam', 'dammam'],
                ['makkah', 'makkah'],
                ['mecca', 'makkah'],
                ['madinah', 'madinah'],
                ['medina', 'madinah'],
                ['jubail', 'jubail'],
                ['yanbu', 'yanbu'],
                ['tabuk', 'tabuk'],
                ['taif', 'taif'],
                ['abha', 'abha'],
                ['qassim', 'qassim']
            ];
            var match = cities.find(function(city) {
                return normalized.indexOf(city[0]) !== -1;
            });

            return match ? match[1] : '';
        }

        function psfmInferService(value) {
            var normalized = String(value || '').toLowerCase();
            var services = [
                ['facility-management', 'facilities-management'],
                ['facilities-management', 'facilities-management'],
                ['manpower-supply', 'manpower-supply-services'],
                ['cleaning', 'specialized-cleaning-services'],
                ['housekeeping', 'housekeeping-services'],
                ['maintenance', 'maintenance-operation-services'],
                ['hvac', 'maintenance-operation-services'],
                ['mep', 'mep-services'],
                ['civil', 'civil-construction'],
                ['construction', 'civil-construction'],
                ['plumbing', 'plumbing-services'],
                ['electrical', 'electrical-services'],
                ['contracting', 'contracting-solutions'],
                ['industrial', 'industrial-support-services'],
                ['heavy-equipment', 'heavy-equipment-support-services'],
                ['warehouse', 'warehouse-logistics-manpower'],
                ['loading', 'loading-unloading-labour'],
                ['event', 'event-support-manpower'],
                ['uniform', 'uniform-supply-workwear']
            ];
            var match = services.find(function(service) {
                return normalized.indexOf(service[0]) !== -1;
            });

            return match ? match[1] : '';
        }

        function psfmInferCta(element, action, href, label) {
            var explicitCta = psfmDataValue(element, 'psfmCta');
            var actionPart;
            var hrefPath;
            var hrefPart;

            if (explicitCta) {
                return psfmTrackingSlug(explicitCta, '_') || explicitCta;
            }

            actionPart = psfmTrackingSlug(action || 'cta', '_') || 'cta';
            hrefPath = psfmHrefPath(href);
            hrefPart = psfmTrackingSlug(hrefPath || href || element.id || element.className || label, '_');

            return [actionPart, hrefPart].filter(Boolean).join('_').slice(0, 120);
        }

        function psfmTrackingContext(element, href, label, action) {
            var pagePath = w.location.pathname;
            var hrefPath = psfmHrefPath(href);
            var explicitService = psfmDataValue(element, ['psfmService', 'service', 'psfmServiceSlug', 'serviceSlug']);
            var explicitCity = psfmDataValue(element, ['psfmCity', 'city']);
            var serviceSource = [explicitService, hrefPath, pagePath, label].filter(Boolean).join(' ');
            var citySource = [explicitCity, hrefPath, pagePath, label].filter(Boolean).join(' ');

            return {
                psfm_cta: psfmInferCta(element, action, href, label),
                psfm_service: psfmTrackingSlug(explicitService, '-') || psfmInferService(serviceSource),
                psfm_city: psfmTrackingSlug(explicitCity, '-') || psfmInferCity(citySource),
                psfm_locale: psfmLocale(),
                page_url: w.location.href,
                page_path: pagePath,
                psfm_href: href,
                psfm_label: label
            };
        }

        function pushGrowthConversion(action, data) {
            w.dataLayer.push(Object.assign({
                event: 'psfm_growth_conversion',
                psfm_action: action,
                psfm_conversion_type: psfmConversionType(action),
                psfm_locale: psfmLocale(),
                page_url: w.location.href,
                page_path: w.location.pathname
            }, data || {}));
        }

        d.addEventListener('click', function(event) {
            var link = event.target && event.target.closest ? event.target.closest('a[href], button[data-psfm-event]') : null;
            var href;
            var label;
            var action;
            var trackingContext;

            if (!link) {
                return;
            }

            href = link.getAttribute('href') || '';
            label = (link.innerText || link.getAttribute('aria-label') || '').trim().replace(/\s+/g, ' ').slice(0, 120);
            action = link.dataset.psfmEvent || '';

            if (!action && href.indexOf('tel:') === 0) {
                action = 'call_click';
            } else if (!action && href.indexOf('mailto:') === 0) {
                action = 'email_click';
            } else if (!action && /wa\.me|whatsapp/i.test(href)) {
                action = 'whatsapp_click';
            } else if (!action && (/contact/i.test(href) || /quote|quotation|عرض/i.test(label))) {
                action = 'quote_or_contact_click';
            } else if (!action && /service/i.test(href)) {
                action = 'service_link_click';
            }

            if (!action) {
                return;
            }

            trackingContext = psfmTrackingContext(link, href, label, action);

            w.dataLayer.push(Object.assign({
                event: 'psfm_cta_interaction',
                psfm_action: action
            }, trackingContext));
            pushGrowthConversion(action, trackingContext);

            if (link.dataset.psfmTrackOnly !== '1') {
                sendLeadClick({
                    event: action,
                    source_event: action,
                    form_type: action,
                    domain_source: 'premium-sa.com',
                    page_url: w.location.href,
                    referrer_url: d.referrer || '',
                    href: href,
                    label: label,
                    service_requested: trackingContext.psfm_service || link.dataset.psfmService || link.dataset.service || label,
                    service_slug: link.dataset.psfmServiceSlug || link.dataset.serviceSlug || trackingContext.psfm_service || '',
                    metadata: {
                        id: link.id || '',
                        classes: link.className || '',
                        text: label,
                        psfm_cta: trackingContext.psfm_cta,
                        psfm_city: trackingContext.psfm_city,
                        psfm_locale: trackingContext.psfm_locale,
                        page_path: trackingContext.page_path
                    }
                });
            }
        }, { passive: true });

        d.addEventListener('submit', function(event) {
            var form = event.target;
            var submitter;

            if (!psfmRecaptchaEnabled || !form || !form.matches('form') || form.dataset.psfmRecaptchaReady === '1') {
                return;
            }

            if (!form.dataset.psfmEvent && !form.classList.contains('psfm-recaptcha-form')) {
                return;
            }

            event.preventDefault();
            submitter = event.submitter || null;

            w.psfmGetRecaptchaToken(psfmRecaptchaAction(form)).then(function(token) {
                if (!token) {
                    alert(recaptchaFailureMessage);
                    return;
                }

                attachRecaptchaToken(form, token);
                form.dataset.psfmRecaptchaReady = '1';
                w.setTimeout(function() {
                    delete form.dataset.psfmRecaptchaReady;
                }, 4000);

                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit(submitter || undefined);
                } else {
                    form.submit();
                }
            });
        }, true);

        d.addEventListener('submit', function(event) {
            var form = event.target;
            var action = '';
            var formAction;
            var formContext;

            if (!form || !form.matches('form')) {
                return;
            }

            action = form.getAttribute('action') || '';
            formAction = form.dataset.psfmEvent || (/vendors-registration/i.test(action) ? 'vendor_registration_submit' : (/contact/i.test(action) ? 'contact_form_submit' : 'form_submit'));
            formContext = psfmTrackingContext(form, action, formAction, formAction);

            w.dataLayer.push(Object.assign({
                event: 'psfm_form_submit',
                psfm_action: formAction,
                psfm_form_action: action
            }, formContext));
            pushGrowthConversion(formAction, Object.assign({
                psfm_form_action: action
            }, formContext));
        });

        function repairCarouselAccessibility() {
            var isRtl = d.documentElement.dir === 'rtl';

            d.querySelectorAll('.owl-prev, .owl-next').forEach(function(button) {
                var role = (button.getAttribute('role') || '').toLowerCase();

                if (role === 'presentation' || role === 'none') {
                    button.removeAttribute('role');
                }

                if (!button.getAttribute('type')) {
                    button.setAttribute('type', 'button');
                }

                if (!button.getAttribute('aria-label')) {
                    button.setAttribute('aria-label', button.classList.contains('owl-prev') ? (isRtl ? 'السابق' : 'Previous') : (isRtl ? 'التالي' : 'Next'));
                }
            });

            d.querySelectorAll('.owl-dots').forEach(function(dots) {
                var buttons = Array.prototype.slice.call(dots.querySelectorAll('button.owl-dot, .owl-dot'));

                buttons.forEach(function(button, index) {
                    var label = (isRtl ? 'انتقل إلى الشريحة ' : 'Go to slide ') + (index + 1);

                    if (button.tagName === 'BUTTON' && !button.getAttribute('type')) {
                        button.setAttribute('type', 'button');
                    }

                    if ((button.getAttribute('role') || '').toLowerCase() === 'button' && button.tagName === 'BUTTON') {
                        button.removeAttribute('role');
                    }

                    button.setAttribute('aria-label', label);
                    button.setAttribute('title', label);

                    if (button.classList.contains('active')) {
                        button.setAttribute('aria-current', 'true');
                    } else {
                        button.removeAttribute('aria-current');
                    }
                });
            });
        }

        function hasCarouselControls() {
            return Boolean(d.querySelector('.owl-prev, .owl-next, .owl-dots'));
        }

        function scheduleCarouselAccessibilityRepair() {
            if (!hasCarouselControls()) {
                return;
            }

            repairCarouselAccessibility();
            w.setTimeout(repairCarouselAccessibility, 500);
            w.setTimeout(repairCarouselAccessibility, 1500);
        }

        scheduleCarouselAccessibilityRepair();

        if (w.jQuery) {
            w.jQuery(d).on('initialized.owl.carousel refreshed.owl.carousel translated.owl.carousel changed.owl.carousel', '.owl-carousel', function() {
                w.setTimeout(scheduleCarouselAccessibilityRepair, 0);
            });
        }

        if (w.matchMedia && w.matchMedia('(max-width: 991.98px)').matches) {
            return;
        }

        d.querySelectorAll('.wave-text').forEach(function(textElement) {
            var textContent = textElement.innerText;

            textElement.innerHTML = '';

            Array.prototype.forEach.call(textContent, function(character, index) {
                var letter = d.createElement('span');

                letter.innerHTML = character === ' ' ? '&nbsp;' : '';

                if (character !== ' ') {
                    letter.innerText = character;
                }

                letter.style.animationDelay = String(index * 0.2) + 's';
                letter.style.opacity = 1;
                textElement.appendChild(letter);
            });
        });
    }

    if (d.readyState === 'loading') {
        d.addEventListener('DOMContentLoaded', initPsfmConversionTracking, { once: true });
    } else {
        initPsfmConversionTracking();
    }
})(window, document);
