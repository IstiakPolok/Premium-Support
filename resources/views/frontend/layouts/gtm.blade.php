@php
    $tracking = config('psfm.tracking', []);
    $trackingEnabled = filter_var($tracking['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $ga4MeasurementId = trim((string) ($tracking['ga4_measurement_id'] ?? ''));
    $gtmEnabled = filter_var($tracking['gtm_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $gtmWebContainerId = trim((string) ($tracking['gtm_web_container_id'] ?? ''));
    $metaPixelEnabled = filter_var($tracking['meta_pixel_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $metaPixelId = trim((string) ($tracking['meta_pixel_id'] ?? ''));
    $directGa4Setting = $tracking['direct_ga4_enabled'] ?? null;
    $directGa4Enabled = $directGa4Setting === null || $directGa4Setting === ''
        ? ! ($gtmEnabled && $gtmWebContainerId)
        : filter_var($directGa4Setting, FILTER_VALIDATE_BOOLEAN);
@endphp

@if ($trackingEnabled && $directGa4Enabled && $ga4MeasurementId)
    <!-- PSFM GA4: queue tracking immediately, load the external tag after first render. -->
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', @json($ga4MeasurementId), {
            anonymize_ip: true,
            send_page_view: true,
            transport_type: 'beacon'
        });

        window.psfmLoadTrackingScript = window.psfmLoadTrackingScript || function(src, id) {
            if (id && document.getElementById(id)) {
                return;
            }

            var script = document.createElement('script');
            script.async = true;
            script.src = src;
            if (id) {
                script.id = id;
            }
            document.head.appendChild(script);
        };

        window.psfmDeferTracking = window.psfmDeferTracking || function(callback) {
            var run = function() {
                var isMobileViewport = window.matchMedia && window.matchMedia('(max-width: 991.98px)').matches;
                var trackingStarted = false;
                var startTracking = function() {
                    if (trackingStarted) {
                        return;
                    }

                    trackingStarted = true;

                    if ('requestIdleCallback' in window) {
                        window.requestIdleCallback(callback, {
                            timeout: 2200
                        });
                        return;
                    }

                    callback();
                };

                if (isMobileViewport) {
                    ['pointerdown', 'scroll', 'keydown', 'touchstart'].forEach(function(eventName) {
                        window.addEventListener(eventName, startTracking, {
                            once: true,
                            passive: true
                        });
                    });
                }

                window.setTimeout(function() {
                    startTracking();
                }, isMobileViewport ? 12000 : 4200);
            };

            if (document.readyState === 'complete') {
                run();
                return;
            }

            window.addEventListener('load', run, {
                once: true
            });
        };

        window.psfmDeferTracking(function() {
            window.psfmLoadTrackingScript('https://www.googletagmanager.com/gtag/js?id={{ $ga4MeasurementId }}', 'psfm-ga4-script');
        });
    </script>
@endif

@if ($trackingEnabled && $metaPixelEnabled && $metaPixelId)
    <!-- PSFM Meta Pixel: direct fallback because GTM Custom HTML Pixel tags are paused by Google. -->
    <script>
        (function(w, d, pixelId) {
            w.dataLayer = w.dataLayer || [];

            if (w.fbq) {
                w.fbq('track', 'PageView');
                return;
            }

            var fbq = w.fbq = function() {
                fbq.callMethod ? fbq.callMethod.apply(fbq, arguments) : fbq.queue.push(arguments);
            };

            if (!w._fbq) {
                w._fbq = fbq;
            }

            fbq.push = fbq;
            fbq.loaded = true;
            fbq.version = '2.0';
            fbq.queue = [];
            fbq('init', pixelId);
            fbq('track', 'PageView');

            w.psfmLoadTrackingScript = w.psfmLoadTrackingScript || function(src, id) {
                if (id && d.getElementById(id)) {
                    return;
                }

                var script = d.createElement('script');
                script.async = true;
                script.src = src;
                if (id) {
                    script.id = id;
                }
                d.head.appendChild(script);
            };

            w.psfmDeferTracking = w.psfmDeferTracking || function(callback) {
                var run = function() {
                    var isMobileViewport = w.matchMedia && w.matchMedia('(max-width: 991.98px)').matches;
                    var trackingStarted = false;
                    var startTracking = function() {
                        if (trackingStarted) {
                            return;
                        }

                        trackingStarted = true;

                        if ('requestIdleCallback' in w) {
                            w.requestIdleCallback(callback, {
                                timeout: 2200
                            });
                            return;
                        }

                        callback();
                    };

                    if (isMobileViewport) {
                        ['pointerdown', 'scroll', 'keydown', 'touchstart'].forEach(function(eventName) {
                            w.addEventListener(eventName, startTracking, {
                                once: true,
                                passive: true
                            });
                        });
                    }

                    w.setTimeout(function() {
                        startTracking();
                    }, isMobileViewport ? 12000 : 4200);
                };

                if (d.readyState === 'complete') {
                    run();
                    return;
                }

                w.addEventListener('load', run, {
                    once: true
                });
            };

            w.psfmDeferTracking(function() {
                w.psfmLoadTrackingScript('https://connect.facebook.net/en_US/fbevents.js', 'psfm-meta-pixel-script');
            });
        })(window, document, @json($metaPixelId));
    </script>
@endif

@if ($trackingEnabled && $gtmEnabled && $gtmWebContainerId)
    <!-- PSFM GTM: queue the start event, load the container after first render. -->
    <script>
        (function(w, d, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });

            w.psfmLoadTrackingScript = w.psfmLoadTrackingScript || function(src, id) {
                if (id && d.getElementById(id)) {
                    return;
                }

                var script = d.createElement('script');
                script.async = true;
                script.src = src;
                if (id) {
                    script.id = id;
                }
                d.head.appendChild(script);
            };

            w.psfmDeferTracking = w.psfmDeferTracking || function(callback) {
                var run = function() {
                    var isMobileViewport = w.matchMedia && w.matchMedia('(max-width: 991.98px)').matches;
                    var trackingStarted = false;
                    var startTracking = function() {
                        if (trackingStarted) {
                            return;
                        }

                        trackingStarted = true;

                        if ('requestIdleCallback' in w) {
                            w.requestIdleCallback(callback, {
                                timeout: 2200
                            });
                            return;
                        }

                        callback();
                    };

                    if (isMobileViewport) {
                        ['pointerdown', 'scroll', 'keydown', 'touchstart'].forEach(function(eventName) {
                            w.addEventListener(eventName, startTracking, {
                                once: true,
                                passive: true
                            });
                        });
                    }

                    w.setTimeout(function() {
                        startTracking();
                    }, isMobileViewport ? 12000 : 4200);
                };

                if (d.readyState === 'complete') {
                    run();
                    return;
                }

                w.addEventListener('load', run, {
                    once: true
                });
            };

            w.psfmDeferTracking(function() {
                var dl = l !== 'dataLayer' ? '&l=' + l : '';
                w.psfmLoadTrackingScript('https://www.googletagmanager.com/gtm.js?id=' + i + dl, 'psfm-gtm-script');
            });
        })(window, document, 'dataLayer', @json($gtmWebContainerId));
    </script>
@endif
