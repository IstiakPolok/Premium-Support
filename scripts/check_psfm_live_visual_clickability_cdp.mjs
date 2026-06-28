import { existsSync, mkdirSync, writeFileSync } from 'node:fs';
import { join, resolve } from 'node:path';
import { spawn } from 'node:child_process';
import { createServer } from 'node:net';

const BASE_URL = 'https://www.premium-sa.com';
const ROOT = resolve('.');
const stamp = new Date().toISOString().replace(/[-:]/g, '').replace(/\..+/, '');
const OUT_DIR = join(ROOT, 'storage', 'app', 'qa', `live-visual-clickability-${stamp}`);
const CHROME_PATHS = [
  'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
  'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
  `${process.env.LOCALAPPDATA || ''}\\Google\\Chrome\\Application\\chrome.exe`,
  'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
  'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
];

const PAGE_MATRIX = [
  '/',
  '/?lang=ar',
  '/about',
  '/industries',
  '/service',
  '/service/facilities-management',
  '/contact',
  '/contact?lang=ar',
  '/blog',
  '/project',
  '/careers',
  '/vendors-registration',
  '/vendors-registration?lang=ar',
  '/clients',
  '/reviews',
  '/locations',
  '/privacy-policy',
  '/payment-policy',
  '/terms-and-conditions',
  '/rfq',
];

const VIEWPORTS = [
  { name: 'desktop', width: 1440, height: 1000, pages: PAGE_MATRIX },
  { name: 'tablet', width: 768, height: 1024, pages: ['/', '/?lang=ar', '/service', '/contact', '/contact?lang=ar', '/vendors-registration', '/vendors-registration?lang=ar'] },
  { name: 'mobile', width: 390, height: 844, pages: ['/', '/?lang=ar', '/service', '/contact', '/contact?lang=ar', '/vendors-registration', '/vendors-registration?lang=ar', '/careers'] },
];

const AI_CHECK_TARGETS = {
  desktop: '/contact',
  tablet: '/contact?lang=ar',
  mobile: '/vendors-registration',
};

function findChrome() {
  const found = CHROME_PATHS.find((path) => path && existsSync(path));
  if (!found) {
    throw new Error('Chrome or Edge executable was not found in the expected Windows install paths.');
  }

  return found;
}

async function freePort() {
  return new Promise((resolvePort, reject) => {
    const server = createServer();
    server.once('error', reject);
    server.listen(0, '127.0.0.1', () => {
      const address = server.address();
      const port = address && typeof address === 'object' ? address.port : null;
      server.close(() => port ? resolvePort(port) : reject(new Error('Unable to allocate a free local port.')));
    });
  });
}

class CdpClient {
  constructor(socket) {
    this.socket = socket;
    this.id = 0;
    this.pending = new Map();
    this.listeners = new Map();

    socket.addEventListener('message', (event) => {
      const message = JSON.parse(event.data);

      if (message.id && this.pending.has(message.id)) {
        const { resolve: resolvePending, reject } = this.pending.get(message.id);
        this.pending.delete(message.id);
        if (message.error) {
          reject(new Error(message.error.message || JSON.stringify(message.error)));
        } else {
          resolvePending(message.result || {});
        }

        return;
      }

      const callbacks = this.listeners.get(message.method) || [];
      callbacks.forEach((callback) => callback(message));
    });
  }

  send(method, params = {}, sessionId = undefined) {
    const id = ++this.id;
    const payload = { id, method, params };
    if (sessionId) {
      payload.sessionId = sessionId;
    }

    return new Promise((resolvePending, reject) => {
      this.pending.set(id, { resolve: resolvePending, reject });
      this.socket.send(JSON.stringify(payload));
    });
  }

  on(method, callback) {
    const callbacks = this.listeners.get(method) || [];
    callbacks.push(callback);
    this.listeners.set(method, callbacks);

    return () => this.off(method, callback);
  }

  off(method, callback) {
    const callbacks = this.listeners.get(method) || [];
    this.listeners.set(method, callbacks.filter((candidate) => candidate !== callback));
  }

  close() {
    this.socket.close();
  }
}

async function launchChrome() {
  mkdirSync(OUT_DIR, { recursive: true });

  const chromePath = findChrome();
  const port = await freePort();
  const profileDir = join(OUT_DIR, 'chrome-profile');
  mkdirSync(profileDir, { recursive: true });

  const chrome = spawn(chromePath, [
    '--headless=new',
    `--remote-debugging-port=${port}`,
    `--user-data-dir=${profileDir}`,
    '--no-first-run',
    '--disable-background-networking',
    '--disable-extensions',
    '--disable-gpu',
    '--hide-scrollbars',
    'about:blank',
  ], {
    stdio: ['ignore', 'pipe', 'pipe'],
    windowsHide: true,
  });

  await waitForDevTools(port, chrome);

  const version = await (await fetch(`http://127.0.0.1:${port}/json/version`)).json();
  const socket = new WebSocket(version.webSocketDebuggerUrl);
  await new Promise((resolveSocket, reject) => {
    socket.addEventListener('open', resolveSocket, { once: true });
    socket.addEventListener('error', reject, { once: true });
  });

  return { chrome, client: new CdpClient(socket) };
}

async function waitForDevTools(port, chrome) {
  const startedAt = Date.now();
  let lastError;

  while (Date.now() - startedAt < 20000) {
    if (chrome.exitCode !== null) {
      throw new Error(`Chrome exited early with code ${chrome.exitCode}.`);
    }

    try {
      const response = await fetch(`http://127.0.0.1:${port}/json/version`);
      if (response.ok) {
        return;
      }
    } catch (error) {
      lastError = error;
    }

    await new Promise((resolveDelay) => setTimeout(resolveDelay, 250));
  }

  throw new Error(`Timed out waiting for Chrome DevTools. Last error: ${lastError?.message || 'unknown'}`);
}

async function createPageSession(client, viewport) {
  const { targetId } = await client.send('Target.createTarget', {
    url: 'about:blank',
  });
  const { sessionId } = await client.send('Target.attachToTarget', {
    targetId,
    flatten: true,
  });

  await client.send('Runtime.enable', {}, sessionId);
  await client.send('Page.enable', {}, sessionId);
  await client.send('Network.enable', {}, sessionId);
  await client.send('Log.enable', {}, sessionId);
  await client.send('Emulation.setDeviceMetricsOverride', {
    width: viewport.width,
    height: viewport.height,
    deviceScaleFactor: viewport.name === 'mobile' ? 2 : 1,
    mobile: viewport.name === 'mobile',
  }, sessionId);

  return { targetId, sessionId };
}

async function navigateAndInspect(client, sessionId, viewport, path) {
  const url = new URL(path, BASE_URL).toString();
  const network = { failed: [], badStatuses: [], documentStatus: null };

  const failureHandler = (message) => {
    if (message.sessionId !== sessionId) return;
    const params = message.params || {};
    network.failed.push({
      url: params.request?.url,
      errorText: params.errorText,
      type: params.type,
    });
  };
  const responseHandler = (message) => {
    if (message.sessionId !== sessionId) return;
    const response = message.params?.response;
    if (!response) return;
    if (message.params.type === 'Document') {
      network.documentStatus = response.status;
    }
    if (response.status >= 400) {
      network.badStatuses.push({
        status: response.status,
        url: response.url,
        mimeType: response.mimeType,
      });
    }
  };
  const offFailure = client.on('Network.loadingFailed', failureHandler);
  const offResponse = client.on('Network.responseReceived', responseHandler);

  const loadPromise = waitForLoad(client, sessionId, 25000);
  await client.send('Page.navigate', { url }, sessionId);
  await loadPromise;
  await client.send('Runtime.evaluate', { expression: 'new Promise(resolve => setTimeout(resolve, 600))', awaitPromise: true }, sessionId);

  const metrics = await evaluate(client, sessionId, pageAuditExpression());
  const screenshotName = `${viewport.name}-${sanitizePath(path)}.png`;
  const screenshotPath = join(OUT_DIR, screenshotName);
  const screenshot = await client.send('Page.captureScreenshot', { format: 'png', fromSurface: true }, sessionId);
  writeFileSync(screenshotPath, Buffer.from(screenshot.data, 'base64'));
  offFailure();
  offResponse();

  return {
    viewport: viewport.name,
    path,
    requested_url: url,
    document_status: network.documentStatus,
    network_bad_statuses: network.badStatuses.slice(0, 20),
    network_failed: network.failed.filter((item) => item.type !== 'Image').slice(0, 20),
    screenshot: screenshotPath,
    ...metrics,
  };
}

async function waitForLoad(client, sessionId, timeoutMs) {
  return new Promise((resolveLoad) => {
    let offLoad = null;
    const finish = () => {
      clearTimeout(timeout);
      if (offLoad) offLoad();
      resolveLoad();
    };
    const timeout = setTimeout(finish, timeoutMs);
    offLoad = client.on('Page.loadEventFired', (message) => {
      if (message.sessionId === sessionId) {
        finish();
      }
    });
  });
}

async function evaluate(client, sessionId, expression) {
  const result = await client.send('Runtime.evaluate', {
    expression,
    awaitPromise: true,
    returnByValue: true,
  }, sessionId);

  return result.result?.value ?? null;
}

function pageAuditExpression() {
  return `(() => {
    const textOf = (el) => (el.innerText || el.value || el.getAttribute('aria-label') || el.getAttribute('title') || [...el.querySelectorAll('img')].map(img => img.alt).filter(Boolean).join(' ') || '').trim().replace(/\\s+/g, ' ');
    const visible = (el) => !!(el.offsetWidth || el.offsetHeight || el.getClientRects().length);
    const actionables = [...document.querySelectorAll('a[href], button, input[type="submit"], input[type="button"]')]
      .filter(visible)
      .map((el) => {
        const rect = el.getBoundingClientRect();
        return {
          tag: el.tagName.toLowerCase(),
          type: el.getAttribute('type') || '',
          text: textOf(el).slice(0, 100),
          href: el.href || el.getAttribute('href') || '',
          disabled: !!el.disabled,
          inDropdown: !!el.closest('.dropdown-menu'),
          offscreen: rect.right < 0 || rect.bottom < 0 || rect.left > innerWidth || rect.top > innerHeight,
          rect: { x: Math.round(rect.x), y: Math.round(rect.y), w: Math.round(rect.width), h: Math.round(rect.height) },
        };
      });
    const emptyActionables = actionables.filter((item) => !item.text && item.tag !== 'input' && !item.inDropdown && !item.offscreen);
    const blockedActions = [...document.querySelectorAll('a[href], button, input[type="submit"], input[type="button"]')]
      .filter((el) => visible(el) && !el.closest('.dropdown-menu'))
      .map((el) => {
        const rect = el.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        if (rect.width < 8 || rect.height < 8 || centerX < 0 || centerY < 0 || centerX > innerWidth || centerY > innerHeight) {
          return null;
        }
        const hit = document.elementFromPoint(centerX, centerY);
        const owner = hit?.closest?.('a[href], button, input[type="submit"], input[type="button"]') || null;
        const blocked = owner !== el && !el.contains(hit);
        return blocked ? {
          tag: el.tagName.toLowerCase(),
          text: textOf(el).slice(0, 100),
          href: el.href || el.getAttribute('href') || '',
          hitTag: hit?.tagName?.toLowerCase() || '',
          hitText: hit ? textOf(hit).slice(0, 80) : '',
          rect: { x: Math.round(rect.x), y: Math.round(rect.y), w: Math.round(rect.width), h: Math.round(rect.height) },
        } : null;
      })
      .filter(Boolean);
    const fileInputs = [...document.querySelectorAll('input[type="file"]')].map((el) => ({
      name: el.name,
      accept: el.accept,
      required: el.required,
      visible: visible(el),
    }));
    const forms = [...document.querySelectorAll('form')].map((form) => ({
      action: form.action || '',
      method: (form.method || 'get').toUpperCase(),
      fileInputs: form.querySelectorAll('input[type="file"]').length,
      submitButtons: form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])').length,
    }));
    const aiLauncher = document.querySelector('.psfm-ai-launcher');
    const aiPanel = document.querySelector('.psfm-ai-panel');
    const launcherRect = aiLauncher ? aiLauncher.getBoundingClientRect() : null;
    const floatingContacts = [...document.querySelectorAll('.footer-floating-contact a')].map((el) => {
      const rect = el.getBoundingClientRect();
      const styles = getComputedStyle(el);
      return {
        text: textOf(el),
        href: el.href || el.getAttribute('href') || '',
        visible: visible(el),
        in_view: rect.left >= 0 && rect.top >= 0 && rect.right <= innerWidth + 1 && rect.bottom <= innerHeight + 1,
        display: styles.display,
        color: styles.color,
        background: styles.backgroundColor,
        rect: { x: Math.round(rect.x), y: Math.round(rect.y), w: Math.round(rect.width), h: Math.round(rect.height) },
      };
    });
    return {
      final_url: location.href,
      title: document.title,
      lang: document.documentElement.lang || '',
      dir: document.documentElement.dir || '',
      h1: document.querySelector('h1')?.innerText?.trim() || '',
      viewport_size: { width: innerWidth, height: innerHeight },
      overflow_x: document.documentElement.scrollWidth > innerWidth + 2,
      action_count: actionables.length,
      disabled_actions: actionables.filter((item) => item.disabled).slice(0, 20),
      offscreen_actions: actionables.filter((item) => item.offscreen).slice(0, 20),
      empty_actionables: emptyActionables.slice(0, 20),
      blocked_actions: blockedActions.slice(0, 20),
      internal_links: [...new Set(actionables.map((item) => item.href).filter((href) => href && href.startsWith('${BASE_URL}')).map((href) => href.replace(location.origin, '')))].slice(0, 160),
      file_inputs: fileInputs,
      forms,
      floating_contacts: floatingContacts,
      ai: {
        launcher_present: !!aiLauncher,
        panel_present: !!aiPanel,
        launcher_visible: aiLauncher ? visible(aiLauncher) : false,
        launcher_text: aiLauncher ? textOf(aiLauncher) : '',
        launcher_rect: launcherRect ? { x: Math.round(launcherRect.x), y: Math.round(launcherRect.y), w: Math.round(launcherRect.width), h: Math.round(launcherRect.height) } : null,
        launcher_in_view: launcherRect ? launcherRect.left >= 0 && launcherRect.top >= 0 && launcherRect.right <= innerWidth + 1 && launcherRect.bottom <= innerHeight + 1 : false,
      },
      console_errors: []
    };
  })()`;
}

async function clickAiAndMessage(client, sessionId) {
  return evaluate(client, sessionId, `(async () => {
    const launcher = document.querySelector('.psfm-ai-launcher');
    if (!launcher) return { launcher_clicked: false, reason: 'launcher missing' };
    launcher.click();
    await new Promise(resolve => setTimeout(resolve, 300));
    const panel = document.querySelector('.psfm-ai-panel');
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let responseStatus = null;
    let responseBody = null;
    let error = null;
    try {
      const response = await fetch('/ai-assistant/message', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({
          message: 'QA live check: Do you provide facility management services in Jeddah?',
          locale: document.documentElement.lang === 'ar' ? 'ar' : 'en',
          page_url: location.href,
        }),
      });
      responseStatus = response.status;
      responseBody = await response.json().catch(async () => ({ raw: await response.text() }));
    } catch (fetchError) {
      error = fetchError.message;
    }
    return {
      launcher_clicked: true,
      panel_open: !!panel && !panel.hidden,
      response_status: responseStatus,
      response_reply_preview: responseBody?.reply ? String(responseBody.reply).slice(0, 180) : null,
      response_fallback: responseBody?.fallback ?? null,
      response_rate_limited: responseBody?.rate_limited ?? null,
      error,
    };
  })()`);
}

async function checkInternalLinks(hrefs) {
  const unique = [...new Set(hrefs)]
    .filter((href) => href && !href.startsWith('#'))
    .map((href) => new URL(href, BASE_URL).toString())
    .filter((url) => new URL(url).origin === BASE_URL)
    .slice(0, 140);
  const rows = [];

  for (const url of unique) {
    try {
      const response = await fetch(url, {
        redirect: 'follow',
        headers: { 'User-Agent': `PSFM-CDP-QA/${stamp}` },
      });
      rows.push({ url, status: response.status, final_url: response.url, ok: response.status < 400 });
    } catch (error) {
      rows.push({ url, status: null, final_url: url, ok: false, error: error.message });
    }
  }

  return rows;
}

function sanitizePath(path) {
  return path.replace(/[^a-z0-9]+/gi, '-').replace(/^-|-$/g, '') || 'home';
}

async function main() {
  const { chrome, client } = await launchChrome();
  const startedAt = new Date().toISOString();
  const pageRows = [];
  const aiChecks = [];

  try {
    for (const viewport of VIEWPORTS) {
      const { sessionId } = await createPageSession(client, viewport);
      for (const path of viewport.pages) {
        const row = await navigateAndInspect(client, sessionId, viewport, path);
        pageRows.push(row);

        if (AI_CHECK_TARGETS[viewport.name] === path) {
          aiChecks.push({
            viewport: viewport.name,
            path,
            ...await clickAiAndMessage(client, sessionId),
          });
        }
      }
    }
  } finally {
    client.close();
    chrome.kill();
  }

  const internalLinks = pageRows.flatMap((row) => row.internal_links || []);
  const linkRows = await checkInternalLinks(internalLinks);
  const issues = [];

  for (const row of pageRows) {
    if (row.document_status && row.document_status >= 400) issues.push(`${row.viewport} ${row.path}: HTTP ${row.document_status}`);
    if (row.overflow_x) issues.push(`${row.viewport} ${row.path}: horizontal overflow`);
    if (row.empty_actionables?.length) issues.push(`${row.viewport} ${row.path}: ${row.empty_actionables.length} visible action(s) without text/label`);
    if (row.disabled_actions?.length) issues.push(`${row.viewport} ${row.path}: ${row.disabled_actions.length} disabled visible action(s)`);
    if (row.blocked_actions?.length) issues.push(`${row.viewport} ${row.path}: ${row.blocked_actions.length} visible action(s) appear obstructed at center point`);
    if (!row.ai?.launcher_present) issues.push(`${row.viewport} ${row.path}: AI launcher missing`);
    if (row.ai?.launcher_present && !row.ai.launcher_in_view) issues.push(`${row.viewport} ${row.path}: AI launcher outside viewport`);
    if (row.floating_contacts?.some((item) => item.visible && !item.text)) issues.push(`${row.viewport} ${row.path}: floating contact control missing visible text`);
    if (row.network_bad_statuses?.some((item) => item.status >= 500)) issues.push(`${row.viewport} ${row.path}: server error resource detected`);
  }

  const brokenLinks = linkRows.filter((row) => !row.ok);
  for (const link of brokenLinks.slice(0, 40)) {
    issues.push(`internal link ${link.url}: ${link.status || link.error}`);
  }

  if (aiChecks.length !== Object.keys(AI_CHECK_TARGETS).length) {
    issues.push(`AI assistant live checks incomplete: expected ${Object.keys(AI_CHECK_TARGETS).length}, got ${aiChecks.length}`);
  }

  for (const aiCheck of aiChecks) {
    if (!aiCheck?.launcher_clicked || !aiCheck?.panel_open || aiCheck?.response_status !== 200) {
      issues.push(`AI assistant live check failed or partial: ${JSON.stringify(aiCheck)}`);
    }
  }

  const report = {
    generated_at: new Date().toISOString(),
    started_at: startedAt,
    base_url: BASE_URL,
    status: issues.length ? 'needs_attention' : 'pass',
    output_dir: OUT_DIR,
    pages_checked: pageRows.length,
    link_count_checked: linkRows.length,
    issue_count: issues.length,
    issues,
    ai_check: aiChecks[0] || null,
    ai_checks: aiChecks,
    pages: pageRows,
    internal_links: linkRows,
  };

  const reportPath = join(OUT_DIR, 'report.json');
  writeFileSync(reportPath, JSON.stringify(report, null, 2), 'utf8');
  console.log(JSON.stringify({
    status: report.status,
    output: reportPath,
    pages_checked: report.pages_checked,
    link_count_checked: report.link_count_checked,
    issue_count: report.issue_count,
    issues: report.issues.slice(0, 30),
    ai_check: report.ai_check,
    ai_checks: report.ai_checks,
  }, null, 2));

  if (report.status !== 'pass') {
    process.exitCode = 1;
  }
}

main().catch((error) => {
  console.error(error);
  process.exit(1);
});
