<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.js-blog-auto-seo-fill');

        const field = (id) => document.getElementById(id);
        const read = (id) => (field(id)?.value || '').trim();
        const writeIfEmpty = (id, value) => {
            const input = field(id);

            if (!input || input.value.trim() || !value) {
                return;
            }

            input.value = value;
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        };
        const limit = (value, max) => {
            const clean = String(value || '').replace(/\s+/g, ' ').trim();

            return clean.length > max ? clean.slice(0, max - 1).trim() : clean;
        };
        const uniqueCsv = (items) => Array.from(new Set(items
            .flatMap((item) => String(item || '').split(/[,\|]/))
            .map((item) => item.replace(/[^\p{L}\p{N}\s-]/gu, '').replace(/\s+/g, ' ').trim())
            .filter(Boolean)
        )).slice(0, 10).join(', ');
        const keywordPhrase = (title, categories) => {
            const base = String(title || '').replace(/\s+\|\s*PSFM.*$/i, '').trim();
            const category = String(categories || '').split(',')[0]?.trim();

            return base || category || 'facility management Saudi Arabia';
        };

        buttons.forEach((button) => {
            button.addEventListener('click', function () {
                const title = read('title');
                const titleAr = read('title_ar');
                const categories = read('categories');
                const focus = keywordPhrase(title, categories);
                const englishKeywords = uniqueCsv([
                    focus,
                    categories,
                    'facility management Saudi Arabia',
                    'manpower supply Saudi Arabia',
                    'maintenance services',
                    'cleaning services',
                    'PSFM'
                ]);
                const englishDescription = limit(
                    `PSFM insight on ${focus} for Saudi facility operations, manpower supply, maintenance, cleaning, and reliable service planning.`,
                    155
                );

                writeIfEmpty('h1', title);
                writeIfEmpty('meta_title', limit(`${title || focus} | PSFM`, 68));
                writeIfEmpty('focus_keyword', focus);
                writeIfEmpty('meta_keywords', englishKeywords);
                writeIfEmpty('secondary_keywords', uniqueCsv([categories, 'Saudi Arabia facility management, Jeddah operations support, PSFM services']));
                writeIfEmpty('sort_description', englishDescription);
                writeIfEmpty('meta_description', englishDescription);
                writeIfEmpty('image_alt', limit(`${title || focus} by PSFM Saudi Arabia`, 125));
                writeIfEmpty('og_title', limit(`${title || focus} | PSFM`, 68));
                writeIfEmpty('twitter_title', limit(`${title || focus} | PSFM`, 68));
                writeIfEmpty('og_description', englishDescription);
                writeIfEmpty('twitter_description', englishDescription);

                if (titleAr) {
                    const arabicDescription = limit(
                        `دليل من PSFM حول ${titleAr} لدعم إدارة المرافق والتشغيل والصيانة وخدمات القوى العاملة في السعودية.`,
                        155
                    );

                    writeIfEmpty('h1_ar', titleAr);
                    writeIfEmpty('meta_title_ar', limit(`${titleAr} | PSFM`, 68));
                    writeIfEmpty('focus_keyword_ar', titleAr);
                    writeIfEmpty('meta_keywords_ar', uniqueCsv([titleAr, categories, 'إدارة المرافق في السعودية, خدمات الصيانة, خدمات النظافة, PSFM']));
                    writeIfEmpty('secondary_keywords_ar', uniqueCsv(['إدارة المرافق في السعودية', 'خدمات القوى العاملة', 'الصيانة والتشغيل', 'PSFM']));
                    writeIfEmpty('sort_description_ar', arabicDescription);
                    writeIfEmpty('meta_description_ar', arabicDescription);
                    writeIfEmpty('image_alt_ar', limit(`${titleAr} من PSFM السعودية`, 125));
                    writeIfEmpty('og_title_ar', limit(`${titleAr} | PSFM`, 68));
                    writeIfEmpty('twitter_title_ar', limit(`${titleAr} | PSFM`, 68));
                    writeIfEmpty('og_description_ar', arabicDescription);
                    writeIfEmpty('twitter_description_ar', arabicDescription);
                }

                button.classList.remove('btn-outline-success');
                button.classList.add('btn-success');
                button.innerHTML = '<i class="fa-solid fa-check me-1"></i>SEO Filled';
            });
        });
    });
</script>
