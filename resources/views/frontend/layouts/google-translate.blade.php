{{-- <div style="position:fixed; top:10px; right:10px; z-index:9999;">
    <div id="google_translate_element"></div>
</div>

<!-- Google Translate -->
<div id="google_translate_element"></div>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
                pageLanguage: 'en', // your default site language
                includedLanguages: 'en,bn,ar,fr,de,hi,es,zh-CN,ru', // choose languages you want
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: true
            },
            'google_translate_element'
        );
    }
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
</script>
<style>
    <style>

    /* Hide Google Translate top bar popup */
    .goog-te-banner-frame.skiptranslate {
        display: none !important;
    }

    /* Remove top page shift caused by the banner */
    body {
        top: 0px !important;
    }
</style>

</style> --}}


<div style="position:fixed; top:10px; right:10px; z-index:9999;">
    <div id="google_translate_element"></div>
</div>

<!-- Google Translate -->
<div id="google_translate_element"></div>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,bn,ar,fr,de,hi,es,zh-CN,ru',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            },
            'google_translate_element'
        );

        // Modify after Translate renders
        setTimeout(function() {
            // Remove the icon
            document.querySelectorAll(".goog-te-gadget-simple img").forEach(function(img) {
                img.style.display = "none";
            });

            // Replace "Select Language" text with "Language"
            document.querySelectorAll(".goog-te-gadget-simple span").forEach(function(span) {
                if (span.textContent.trim() === "Select Language") {
                    span.textContent = "Language";
                }
            });
        }, 500);
    }
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
</script>
<style>
    body.VIpgJd-ZVi9od-ORHb {
        display: none !important;
    }

    /* Hide Google Translate top bar popup */
    .goog-te-banner-frame.skiptranslate {
        display: none !important;
    }

    /* Remove top page shift caused by the banner */
    body {
        top: 0px !important;
    }
</style>

</style>
