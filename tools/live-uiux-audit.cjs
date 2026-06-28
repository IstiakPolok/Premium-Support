const fs = require('fs');
const path = require('path');
const puppeteer = require('puppeteer-core');

const root = process.cwd();
const stamp = new Date().toISOString().replace(/[-:]/g, '').replace(/\..+/, '').replace('T', '-');
const outDir = path.join(root, 'outputs', `live-uiux-visual-audit-${stamp}`);
fs.mkdirSync(outDir, { recursive: true });

const base = 'https://www.premium-sa.com';
const pages = [
  ['home', '/'],
  ['home-ar', '/?lang=ar'],
  ['about', '/about'],
  ['about-ar', '/about?lang=ar'],
  ['services', '/service'],
  ['services-ar', '/service?lang=ar'],
  ['contact', '/contact'],
  ['contact-ar', '/contact?lang=ar'],
  ['rfq', '/rfq'],
  ['rfq-ar', '/rfq?lang=ar'],
  ['vendors', '/vendors-registration'],
  ['vendors-ar', '/vendors-registration?lang=ar'],
  ['blog', '/blog'],
  ['blog-ar', '/blog?lang=ar'],
  ['projects', '/project'],
  ['projects-ar', '/project?lang=ar'],
  ['careers', '/careers'],
  ['careers-ar', '/careers?lang=ar'],
  ['locations', '/locations'],
  ['locations-ar', '/locations?lang=ar'],
  ['privacy', '/privacy-policy'],
  ['terms', '/terms-and-conditions'],
  ['payment', '/payment-policy'],
];

const devices = [
  ['desktop', { width: 1440, height: 900, isMobile: false }],
  ['tablet', { width: 820, height: 1180, isMobile: false }],
  ['mobile', { width: 390, height: 844, isMobile: true }],
];

function safeName(value) {
  return value.replace(/[^a-z0-9_-]+/gi, '-').replace(/^-+|-+$/g, '').toLowerCase();
}

async function auditPage(page, pageName, route, deviceName) {
  const url = `${base}${route}`;
  const consoleErrors = [];
  const pageErrors = [];
  const badResponses = [];

  const onConsole = (msg) => {
    if (['error', 'warning'].includes(msg.type())) {
      consoleErrors.push({ type: msg.type(), text: msg.text().slice(0, 300) });
    }
  };
  const onPageError = (err) => pageErrors.push(String(err.message || err).slice(0, 300));
  const onResponse = (response) => {
    const status = response.status();
    const resUrl = response.url();
    if (status >= 400 && !resUrl.includes('favicon.ico')) {
      badResponses.push({ status, url: resUrl.slice(0, 300) });
    }
  };

  page.on('console', onConsole);
  page.on('pageerror', onPageError);
  page.on('response', onResponse);

  let status = null;
  let finalUrl = url;
  let navError = null;
  try {
    const response = await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 35000 });
    status = response ? response.status() : null;
    await page.waitForNetworkIdle({ timeout: 12000 }).catch(() => {});
    await new Promise((resolve) => setTimeout(resolve, 1000));
    finalUrl = page.url();
  } catch (err) {
    navError = String(err.message || err).slice(0, 500);
  }

  const screenshot = `${deviceName}-${safeName(pageName)}.png`;
  const screenshotPath = path.join(outDir, screenshot);
  try {
    await page.screenshot({ path: screenshotPath, fullPage: true });
  } catch (err) {
    fs.writeFileSync(path.join(outDir, `${deviceName}-${safeName(pageName)}-screenshot-error.txt`), String(err.stack || err));
  }

  const metrics = await page.evaluate(() => {
    const viewportWidth = window.innerWidth;
    const doc = document.documentElement;
    const body = document.body;
    const docWidth = Math.max(doc.scrollWidth, body ? body.scrollWidth : 0);
    const docHeight = Math.max(doc.scrollHeight, body ? body.scrollHeight : 0);
    const visible = (el) => {
      const style = window.getComputedStyle(el);
      const rect = el.getBoundingClientRect();
      return style.visibility !== 'hidden' && style.display !== 'none' && rect.width > 0 && rect.height > 0;
    };
    const textOf = (el) => (el.innerText || el.textContent || el.getAttribute('aria-label') || el.getAttribute('title') || '').trim().replace(/\s+/g, ' ').slice(0, 140);
    const selectorOf = (el) => {
      const tag = el.tagName.toLowerCase();
      const id = el.id ? `#${el.id}` : '';
      const cls = String(el.className || '').split(/\s+/).filter(Boolean).slice(0, 3).map((c) => `.${c}`).join('');
      return `${tag}${id}${cls}`;
    };
    const overflowElements = Array.from(document.querySelectorAll('body *')).filter((el) => {
      if (!visible(el)) return false;
      const rect = el.getBoundingClientRect();
      return rect.right > viewportWidth + 4 || rect.left < -4;
    }).slice(0, 12).map((el) => {
      const rect = el.getBoundingClientRect();
      return { selector: selectorOf(el), text: textOf(el), left: Math.round(rect.left), right: Math.round(rect.right), width: Math.round(rect.width) };
    });
    const clippedText = Array.from(document.querySelectorAll('a,button,input,textarea,select,.btn,.theme-btn,.primary-btn,.cta')).filter((el) => {
      if (!visible(el)) return false;
      return el.scrollWidth > el.clientWidth + 2 || el.scrollHeight > el.clientHeight + 2;
    }).slice(0, 12).map((el) => ({ selector: selectorOf(el), text: textOf(el), scrollWidth: el.scrollWidth, clientWidth: el.clientWidth, scrollHeight: el.scrollHeight, clientHeight: el.clientHeight }));
    const missingAlt = Array.from(document.images).filter((img) => visible(img) && !img.hasAttribute('alt')).slice(0, 20).map((img) => ({ src: img.currentSrc || img.src, width: img.naturalWidth, height: img.naturalHeight }));
    const emptyAltDecorative = Array.from(document.images).filter((img) => visible(img) && img.getAttribute('alt') === '').length;
    const unsafeLinks = Array.from(document.querySelectorAll('a[href]')).map((a) => ({ href: a.getAttribute('href'), text: textOf(a) })).filter((a) => a.href === '#' || /^javascript:/i.test(a.href)).slice(0, 20);
    const buttons = Array.from(document.querySelectorAll('a,button,input[type="submit"],input[type="button"]')).filter(visible).map((el) => {
      const rect = el.getBoundingClientRect();
      return { selector: selectorOf(el), text: textOf(el), href: el.getAttribute('href') || '', top: Math.round(rect.top), left: Math.round(rect.left), width: Math.round(rect.width), height: Math.round(rect.height) };
    });
    const forms = Array.from(document.forms).map((form) => ({
      action: form.getAttribute('action') || '',
      method: form.getAttribute('method') || 'get',
      inputs: Array.from(form.querySelectorAll('input,select,textarea')).map((el) => ({ name: el.getAttribute('name') || '', type: el.getAttribute('type') || el.tagName.toLowerCase(), required: el.required, accept: el.getAttribute('accept') || '' })),
    }));
    const aiLauncher = Array.from(document.querySelectorAll('button,a,[role="button"]')).find((el) => /ai|assistant|chat|support/i.test(textOf(el) + ' ' + el.className + ' ' + (el.id || '')));
    const h1 = Array.from(document.querySelectorAll('h1')).map((el) => textOf(el)).filter(Boolean);
    const h2Count = document.querySelectorAll('h2').length;
    return {
      title: document.title,
      lang: document.documentElement.lang || '',
      dir: document.documentElement.dir || '',
      h1,
      h2Count,
      viewportWidth,
      docWidth,
      docHeight,
      horizontalOverflow: docWidth > viewportWidth + 4,
      overflowElements,
      clippedText,
      missingAlt,
      emptyAltDecorative,
      unsafeLinks,
      buttons: buttons.slice(0, 40),
      buttonCount: buttons.length,
      forms,
      aiLauncher: aiLauncher ? { text: textOf(aiLauncher), selector: selectorOf(aiLauncher) } : null,
    };
  }).catch((err) => ({ evaluateError: String(err.message || err) }));

  page.off('console', onConsole);
  page.off('pageerror', onPageError);
  page.off('response', onResponse);

  return {
    pageName,
    route,
    deviceName,
    url,
    finalUrl,
    status,
    navError,
    screenshot,
    consoleErrors: consoleErrors.slice(0, 20),
    pageErrors: pageErrors.slice(0, 20),
    badResponses: badResponses.slice(0, 20),
    metrics,
  };
}

(async () => {
  const chromeCandidates = [
    process.env.PSFM_CHROME_EXECUTABLE,
    'C:\\Users\\alaud\\AppData\\Local\\ms-playwright\\chromium-1223\\chrome-win64\\chrome.exe',
    'C:\\Users\\alaud\\AppData\\Local\\ms-playwright\\chromium-1200\\chrome-win64\\chrome.exe',
    'C:\\Users\\alaud\\AppData\\Local\\ms-playwright\\chromium-1181\\chrome-win\\chrome.exe',
  ].filter(Boolean);
  const executablePath = chromeCandidates.find((candidate) => fs.existsSync(candidate));
  if (!executablePath) {
    throw new Error(`No Chromium executable found. Checked: ${chromeCandidates.join(', ')}`);
  }
  const browser = await puppeteer.launch({
    headless: true,
    executablePath,
    args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-dev-shm-usage'],
  });
  const results = [];
  for (const [deviceName, viewport] of devices) {
    const page = await browser.newPage();
    await page.setViewport({ width: viewport.width, height: viewport.height, isMobile: viewport.isMobile, deviceScaleFactor: 1 });
    await page.setUserAgent(`Mozilla/5.0 PSFM-Live-UIUX-Audit/${deviceName}`);
    for (const [pageName, route] of pages) {
      process.stdout.write(`AUDIT ${deviceName} ${pageName} ${route}\n`);
      results.push(await auditPage(page, pageName, route, deviceName));
    }
    await page.close();
  }
  await browser.close();

  const report = {
    auditedAt: new Date().toISOString(),
    base,
    devices: devices.map(([name, vp]) => ({ name, ...vp })),
    pages: pages.map(([name, route]) => ({ name, route })),
    results,
  };
  fs.writeFileSync(path.join(outDir, 'audit-results.json'), JSON.stringify(report, null, 2));

  const issues = [];
  for (const r of results) {
    const m = r.metrics || {};
    const context = `${r.deviceName} ${r.pageName}`;
    if (r.navError || !r.status || r.status >= 400) issues.push({ severity: 'P0', context, issue: `Navigation/status problem: ${r.status || 'none'} ${r.navError || ''}`.trim(), screenshot: r.screenshot });
    if (m.horizontalOverflow) issues.push({ severity: 'P1', context, issue: `Horizontal overflow: document ${m.docWidth}px on ${m.viewportWidth}px viewport`, detail: m.overflowElements, screenshot: r.screenshot });
    if ((r.pageErrors || []).length) issues.push({ severity: 'P1', context, issue: `JavaScript page errors: ${r.pageErrors.length}`, detail: r.pageErrors, screenshot: r.screenshot });
    const criticalResponses = (r.badResponses || []).filter((b) => !/\.(webp|png|jpg|jpeg|gif|svg|woff2?|map)(\?|$)/i.test(b.url));
    if (criticalResponses.length) issues.push({ severity: 'P1', context, issue: `HTTP 4xx/5xx app responses: ${criticalResponses.length}`, detail: criticalResponses, screenshot: r.screenshot });
    if ((r.badResponses || []).some((b) => /\.(webp|png|jpg|jpeg|gif|svg)(\?|$)/i.test(b.url))) issues.push({ severity: 'P2', context, issue: 'Some image assets returned 4xx/5xx', detail: r.badResponses.filter((b) => /\.(webp|png|jpg|jpeg|gif|svg)(\?|$)/i.test(b.url)).slice(0, 5), screenshot: r.screenshot });
    if ((m.clippedText || []).length) issues.push({ severity: 'P2', context, issue: `Possible clipped button/form text: ${m.clippedText.length}`, detail: m.clippedText, screenshot: r.screenshot });
    if ((m.missingAlt || []).length) issues.push({ severity: 'P2', context, issue: `Visible images missing alt attributes: ${m.missingAlt.length}`, detail: m.missingAlt.slice(0, 5), screenshot: r.screenshot });
    if ((m.unsafeLinks || []).length) issues.push({ severity: 'P3', context, issue: `Placeholder/javascript links visible: ${m.unsafeLinks.length}`, detail: m.unsafeLinks.slice(0, 5), screenshot: r.screenshot });
    if (r.route.includes('lang=ar') && m.dir && m.dir.toLowerCase() !== 'rtl') issues.push({ severity: 'P2', context, issue: `Arabic page dir is "${m.dir}", expected rtl`, screenshot: r.screenshot });
  }

  fs.writeFileSync(path.join(outDir, 'issues.json'), JSON.stringify(issues, null, 2));
  const lines = [
    '# PSFM Live UI/UX Visual Audit',
    '',
    `- Audited at: ${report.auditedAt}`,
    `- Base: ${base}`,
    `- Pages: ${pages.length}`,
    `- Devices: ${devices.map(([name, vp]) => `${name} ${vp.width}x${vp.height}`).join(', ')}`,
    `- Screenshots: ${results.length}`,
    `- Detected issue signals: ${issues.length}`,
    '',
    '## Issue Signals',
    '',
    ...issues.slice(0, 80).map((issue, i) => `${i + 1}. **${issue.severity}** ${issue.context}: ${issue.issue} (${issue.screenshot})`),
    '',
    '## Screenshots',
    '',
    ...results.map((r) => `- ${r.deviceName} ${r.pageName}: ${r.screenshot}`),
  ];
  fs.writeFileSync(path.join(outDir, 'audit-report.md'), lines.join('\n'));
  console.log(JSON.stringify({ outDir, results: results.length, issues: issues.length }, null, 2));
})().catch((err) => {
  console.error(err.stack || err);
  process.exit(1);
});
