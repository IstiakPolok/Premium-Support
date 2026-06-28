(function () {
    const root = document.querySelector('.psfm-ai-assistant');

    if (!root) {
        return;
    }

    const labels = JSON.parse(root.dataset.labels || '{}');
    const locale = root.dataset.locale || 'en';
    const launcher = root.querySelector('.psfm-ai-launcher');
    const panel = root.querySelector('.psfm-ai-panel');
    const close = root.querySelector('.psfm-ai-close');
    const messages = root.querySelector('.psfm-ai-messages');
    const inputForm = root.querySelector('.psfm-ai-input-row');
    const input = inputForm.querySelector('textarea[name="message"]');
    const leadForm = root.querySelector('.psfm-ai-lead-form');
    const quickServicesWrap = root.querySelector('.psfm-ai-quick-actions-wrap');
    const quickServicesToggle = root.querySelector('.psfm-ai-quick-actions-toggle');
    const quickServices = root.querySelector('.psfm-ai-quick-actions');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const conversation = [];
    const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
    const normalizedPath = currentPath.replace(/^\/(en|ar)(?=\/|$)/, '') || '/';
    const mobileCompactQuery = window.matchMedia('(max-width: 575.98px)');
    const firstViewportQuery = window.matchMedia('(max-width: 991.98px)');
    const quickServicesIdleDelay = 1600;
    let userClosed = false;
    let isUserTyping = false;
    let isAssistantReplying = false;
    let manualQuickServicesHidden = false;
    let quickServicesIdleTimer = null;
    let suppressNextInputFocusHide = false;
    const leadStepKeys = [
        'company_name',
        'contact_person',
        'mobile',
        'email',
        'required_service',
        'project_location',
        'site_type',
        'manpower_quantity_or_scope',
        'duty_hours',
        'expected_start_date',
        'contract_duration',
        'special_requirements',
    ];
    const leadFlow = {
        active: false,
        index: 0,
        data: {},
    };

    if (normalizedPath === '/') {
        root.classList.add('is-home-page');
    }

    const compactMobilePaths = ['/', '/about', '/careers', '/jobs', '/contact', '/vendors-registration', '/vendor-registration', '/vendors'];
    const conversionCriticalPaths = compactMobilePaths;

    if (compactMobilePaths.includes(normalizedPath)) {
        root.classList.add('is-mobile-compact-page');
    }

    if (conversionCriticalPaths.includes(normalizedPath)) {
        root.classList.add('is-conversion-critical-page');
    }

    function syncHomeMobileFirstViewportState() {
        const shouldTrackHomeFirstViewport = root.classList.contains('is-home-page')
            && firstViewportQuery.matches;
        const shouldDeferFloatingControls = root.classList.contains('is-home-page')
            && firstViewportQuery.matches
            && window.scrollY < 220
            && !root.classList.contains('is-open');

        document.documentElement.classList.toggle('psfm-ai-assistant-viewport-ready', shouldTrackHomeFirstViewport);
        root.classList.toggle('is-home-mobile-first-viewport', shouldDeferFloatingControls);
        document.documentElement.classList.toggle('psfm-home-mobile-first-viewport', shouldDeferFloatingControls);
    }

    panel.hidden = true;
    root.classList.remove('is-open', 'is-auto-opened');
    launcher.setAttribute('aria-expanded', 'false');

    function isMobileCompactViewport() {
        return root.classList.contains('is-mobile-compact-page') && mobileCompactQuery.matches;
    }

    function togglePanel(force) {
        const open = typeof force === 'boolean' ? force : panel.hidden;
        panel.hidden = !open;
        root.classList.toggle('is-open', open);
        launcher.setAttribute('aria-expanded', String(open));
        syncHomeMobileFirstViewportState();
        if (open) {
            resetQuickServicesForOpen();
            suppressNextInputFocusHide = true;
            window.setTimeout(() => input.focus(), 80);
            window.setTimeout(() => {
                suppressNextInputFocusHide = false;
            }, 220);
        }
    }

    function clearQuickServicesIdleTimer() {
        if (quickServicesIdleTimer) {
            window.clearTimeout(quickServicesIdleTimer);
            quickServicesIdleTimer = null;
        }
    }

    function syncQuickServicesToggle() {
        if (!quickServicesToggle) {
            return;
        }

        const busy = isUserTyping || isAssistantReplying;
        quickServicesToggle.disabled = busy;
        quickServicesToggle.setAttribute('aria-expanded', String(!quickServicesWrap?.classList.contains('is-hidden')));
    }

    function setQuickServicesVisible(visible) {
        if (!quickServicesWrap || !quickServices) {
            return;
        }

        const shouldShow = Boolean(visible) && !isUserTyping && !isAssistantReplying;
        quickServicesWrap.classList.toggle('is-hidden', !shouldShow);
        quickServices.setAttribute('aria-hidden', String(!shouldShow));
        syncQuickServicesToggle();
    }

    function scheduleQuickServicesReturn() {
        clearQuickServicesIdleTimer();

        if (panel.hidden || manualQuickServicesHidden) {
            syncQuickServicesToggle();
            return;
        }

        quickServicesIdleTimer = window.setTimeout(() => {
            isUserTyping = false;

            if (!isAssistantReplying && !manualQuickServicesHidden && !panel.hidden) {
                setQuickServicesVisible(true);
            } else {
                syncQuickServicesToggle();
            }
        }, quickServicesIdleDelay);
    }

    function hideQuickServicesForActivity(options = {}) {
        clearQuickServicesIdleTimer();

        if (options.typing) {
            isUserTyping = true;
        }

        if (options.assistant) {
            isAssistantReplying = true;
        }

        setQuickServicesVisible(false);

        if (options.typing && !options.assistant) {
            scheduleQuickServicesReturn();
        }
    }

    function resetQuickServicesForOpen() {
        clearQuickServicesIdleTimer();
        isUserTyping = false;
        isAssistantReplying = false;
        manualQuickServicesHidden = false;
        setQuickServicesVisible(true);
    }

    function addMessage(text, type) {
        const item = document.createElement('article');
        item.className = `psfm-ai-message is-${type || 'bot'}`;
        item.textContent = text;
        if (isArabicText(text)) {
            item.dir = 'rtl';
            item.lang = 'ar';
            item.classList.add('is-rtl');
        } else {
            item.dir = 'ltr';
            item.lang = 'en';
        }
        messages.appendChild(item);
        messages.scrollTop = messages.scrollHeight;
        return item;
    }

    function isArabicText(text) {
        return /[\u0600-\u06FF]/.test(String(text || ''));
    }

    function addTypingIndicator() {
        const item = document.createElement('article');
        const label = document.createElement('span');
        const dots = document.createElement('span');

        item.className = 'psfm-ai-message is-status is-typing';
        item.setAttribute('role', 'status');
        item.setAttribute('aria-live', 'polite');

        label.className = 'psfm-ai-typing-label';
        label.textContent = labels.typing || 'PSFM is reviewing';

        dots.className = 'psfm-ai-typing-dots';
        dots.setAttribute('aria-hidden', 'true');
        dots.innerHTML = '<span></span><span></span><span></span>';

        item.append(label, dots);
        messages.appendChild(item);
        messages.scrollTop = messages.scrollHeight;

        return item;
    }

    function removeFollowups() {
        messages.querySelectorAll('.psfm-ai-followups').forEach((item) => item.remove());
    }

    function collectConversationSummary() {
        return conversation.slice(-8).map((entry) => `${entry.role}: ${entry.text}`).join('\n').slice(0, 2300);
    }

    function latestCustomerMessage(seed) {
        const latest = conversation.slice().reverse().find((entry) => entry.role === 'customer');
        return (seed || latest?.text || '').trim();
    }

    function updateLeadSummary(seed) {
        const summary = leadForm.querySelector('.psfm-ai-lead-summary');
        const body = summary?.querySelector('em');
        const requestText = latestCustomerMessage(seed);

        if (!summary || !body) {
            return;
        }

        body.textContent = requestText || labels.summaryEmpty || '';
        summary.hidden = false;
    }

    function maybeShowLeadForm(show, seed) {
        if (show) {
            startLeadFlow(seed);
        }
    }

    function isGenericLeadPrompt(text) {
        return /quote|quotation|request quote|contact psfm|whatsapp|عرض|سعر|تواصل|واتساب/i.test(String(text || ''));
    }

    function startLeadFlow(seed) {
        if (leadFlow.active) {
            return;
        }

        leadFlow.active = true;
        leadFlow.index = 0;
        leadFlow.data = {};

        const seedText = String(seed || '').trim();
        if (seedText && !isGenericLeadPrompt(seedText)) {
            leadFlow.data.required_service = seedText.slice(0, 255);
        }

        leadForm.hidden = true;
        addMessage(labels.leadStart || 'I will collect the details step by step for a formal quotation review.', 'bot');
        conversation.push({ role: 'assistant', text: labels.leadStart || 'I will collect the details step by step for a formal quotation review.' });
        askNextLeadQuestion();
    }

    function askNextLeadQuestion() {
        while (leadFlow.index < leadStepKeys.length && leadFlow.data[leadStepKeys[leadFlow.index]]) {
            leadFlow.index += 1;
        }

        if (leadFlow.index >= leadStepKeys.length) {
            submitLeadFlow();
            return;
        }

        const key = leadStepKeys[leadFlow.index];
        const question = labels.leadQuestions?.[key] || 'Please share the next enquiry detail.';
        addMessage(question, 'bot');
        conversation.push({ role: 'assistant', text: question });
    }

    async function handleLeadFlowMessage(message) {
        addMessage(message, 'user');
        conversation.push({ role: 'customer', text: message });
        input.value = '';

        const key = leadStepKeys[leadFlow.index];
        if (key) {
            leadFlow.data[key] = message.slice(0, key === 'special_requirements' ? 1200 : 700);
            leadFlow.index += 1;
        }

        askNextLeadQuestion();
    }

    function buildLeadSummary() {
        const fieldLabels = {
            company_name: 'Company Name',
            contact_person: 'Contact Person',
            mobile: 'Mobile',
            email: 'Email',
            required_service: 'Required Service',
            project_location: 'Project Location',
            site_type: 'Site Type / Sector',
            manpower_quantity_or_scope: 'Manpower Quantity or Scope',
            duty_hours: 'Duty Hours / Shift',
            expected_start_date: 'Expected Start Date',
            contract_duration: 'Contract Duration',
            special_requirements: 'IFM Scope / Special Requirements',
        };

        return leadStepKeys
            .filter((key) => leadFlow.data[key])
            .map((key) => `${fieldLabels[key]}: ${leadFlow.data[key]}`)
            .join('\n');
    }

    async function submitLeadFlow() {
        const status = addTypingIndicator();
        const payload = {
            ...leadFlow.data,
            name: leadFlow.data.contact_person,
            phone: leadFlow.data.mobile,
            address: leadFlow.data.project_location,
            reason: leadFlow.data.required_service,
            service_market: 'saudi-arabia',
            locale,
            source_page: window.location.href,
            conversation_summary: collectConversationSummary(),
            message: buildLeadSummary(),
        };

        if (typeof window.psfmGetRecaptchaToken === 'function') {
            payload.recaptcha_token = await window.psfmGetRecaptchaToken('psfm_ai_lead_submit');
        }

        try {
            const data = await postJson(root.dataset.leadUrl, payload);
            status.remove();
            const savedMessage = data.message || labels.leadSaved || labels.saved;
            addMessage(savedMessage, 'bot');
            conversation.push({ role: 'assistant', text: savedMessage });
            leadFlow.active = false;

            if (data.whatsapp_url) {
                window.open(data.whatsapp_url, '_blank', 'noopener');
            }
        } catch (error) {
            status.remove();
            const fallback = error.message || labels.error;
            addMessage(fallback, 'bot');
            conversation.push({ role: 'assistant', text: fallback });
            leadFlow.active = false;
            showFollowups(buildLeadSummary());
        }
    }

    async function postJson(url, payload) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(data.message || data.reply || labels.error || 'Request failed');
        }

        return data;
    }

    function showFollowups(seed) {
        const actions = [
            {
                label: labels.followupQuote || labels.quote || 'Request Quote',
                event: 'quote_click',
                cta: 'ai_followup_quote',
                action: () => startLeadFlow(seed),
            },
            {
                label: labels.followupDetails || 'Send Details',
                event: 'assistant_details_click',
                cta: 'ai_followup_details',
                trackOnly: true,
                action: () => {
                    startLeadFlow(seed);
                },
            },
            {
                label: labels.followupWhatsApp || labels.whatsapp || 'Open WhatsApp',
                event: 'whatsapp_click',
                cta: 'ai_followup_whatsapp',
                action: () => window.open(root.dataset.whatsappUrl || '#', '_blank', 'noopener'),
            },
            {
                label: labels.followupTeam || 'Talk to PSFM Team',
                event: 'whatsapp_click',
                cta: 'ai_followup_team_whatsapp',
                action: () => window.open(root.dataset.whatsappUrl || '#', '_blank', 'noopener'),
            },
        ];

        removeFollowups();

        const wrapper = document.createElement('div');
        wrapper.className = 'psfm-ai-followups';
        wrapper.setAttribute('role', 'group');
        wrapper.setAttribute('aria-label', labels.leadTitle || labels.title || 'PSFM support actions');

        actions.forEach((item) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = item.label;
            button.dataset.psfmEvent = item.event;
            button.dataset.psfmCta = item.cta;
            button.dataset.psfmService = 'ai-assistant';
            if (item.trackOnly) {
                button.dataset.psfmTrackOnly = '1';
            }
            button.addEventListener('click', item.action);
            wrapper.appendChild(button);
        });

        messages.appendChild(wrapper);
        messages.scrollTop = messages.scrollHeight;
    }

    async function sendMessage(text) {
        const message = text.trim();

        if (!message) {
            return;
        }

        if (leadFlow.active) {
            await handleLeadFlowMessage(message);
            return;
        }

        root.classList.remove('is-auto-opened');
        hideQuickServicesForActivity({ assistant: true });
        removeFollowups();
        addMessage(message, 'user');
        conversation.push({ role: 'customer', text: message });
        input.value = '';
        const status = addTypingIndicator();

        try {
            const data = await postJson(root.dataset.messageUrl, {
                message,
                locale,
                page_url: window.location.href,
            });

            status.remove();
            addMessage(data.reply || '', 'bot');
            conversation.push({ role: 'assistant', text: data.reply || '' });
            showFollowups(message);
            if (data.lead_prompt) {
                startLeadFlow(message);
            }
        } catch (error) {
            status.remove();
            const fallback = error.message || labels.fallback || labels.error;
            addMessage(fallback, 'bot');
            conversation.push({ role: 'assistant', text: fallback });
            showFollowups(message);
        } finally {
            isAssistantReplying = false;
            scheduleQuickServicesReturn();
        }
    }

    launcher.addEventListener('click', () => {
        if (!panel.hidden) {
            userClosed = true;
        } else {
            root.classList.remove('is-auto-opened');
        }

        togglePanel();
    });
    close.addEventListener('click', () => {
        userClosed = true;
        clearQuickServicesIdleTimer();
        togglePanel(false);
    });

    function buildContextAction() {
        const candidates = [
            { test: /\/service\//, label: labels.pageService },
            { test: /\/locations\//, label: labels.pageLocation },
            { test: /\/contact$/, label: labels.pageContact },
            { test: /\/blog\//, label: labels.pageBlog },
        ];
        const match = candidates.find((candidate) => candidate.test.test(normalizedPath));

        if (!match || !match.label) {
            return;
        }

        const quickActions = root.querySelector('.psfm-ai-quick-actions');
        const firstButton = quickActions?.querySelector('button');

        if (!quickActions || !firstButton || Array.from(quickActions.querySelectorAll('button')).some((button) => button.textContent.trim() === match.label)) {
            return;
        }

        const button = document.createElement('button');
        button.type = 'button';
        button.dataset.aiPrompt = match.label;
        button.textContent = match.label;
        button.addEventListener('click', () => sendMessage(match.label));
        quickActions.insertBefore(button, firstButton);
    }

    root.querySelectorAll('[data-ai-prompt]').forEach((button) => {
        button.addEventListener('click', () => {
            root.classList.remove('is-auto-opened');
            const prompt = button.dataset.aiPrompt || button.textContent || '';

            if (/whatsapp|واتساب/i.test(prompt)) {
                window.open(root.dataset.whatsappUrl || '#', '_blank', 'noopener');
                return;
            }

            if (/our services|خدماتنا/i.test(prompt)) {
                window.location.href = root.dataset.servicesUrl || '/service';
                return;
            }

            if (/contact psfm|تواصل/i.test(prompt)) {
                window.location.href = root.dataset.contactUrl || '/contact';
                return;
            }

            if (/quote|quotation|عرض|سعر/i.test(prompt)) {
                hideQuickServicesForActivity({ assistant: true });
                startLeadFlow(prompt);
                return;
            }

            hideQuickServicesForActivity({ assistant: true });
            sendMessage(prompt);
        });
    });

    inputForm.addEventListener('submit', (event) => {
        event.preventDefault();
        isUserTyping = false;
        hideQuickServicesForActivity({ assistant: true });
        sendMessage(input.value);
    });

    input.addEventListener('focus', () => {
        if (suppressNextInputFocusHide) {
            return;
        }

        hideQuickServicesForActivity({ typing: true });
    });

    input.addEventListener('input', () => {
        input.dir = isArabicText(input.value) ? 'rtl' : 'ltr';
        hideQuickServicesForActivity({ typing: true });
    });

    if (quickServicesToggle) {
        quickServicesToggle.addEventListener('click', () => {
            if (isUserTyping || isAssistantReplying) {
                syncQuickServicesToggle();
                return;
            }

            const isHidden = quickServicesWrap?.classList.contains('is-hidden');
            manualQuickServicesHidden = !isHidden;
            setQuickServicesVisible(isHidden);
        });
    }

    leadForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const submit = leadForm.querySelector('button[type="submit"]');
        const formData = new FormData(leadForm);
        const payload = Object.fromEntries(formData.entries());

        payload.locale = locale;
        payload.source_page = window.location.href;
        payload.conversation_summary = collectConversationSummary();

        if (typeof window.psfmGetRecaptchaToken === 'function') {
            payload.recaptcha_token = await window.psfmGetRecaptchaToken('psfm_ai_lead_submit');
        }

        if (!payload.manpower_quantity) {
            delete payload.manpower_quantity;
        }

        if (!payload.preferred_start_date) {
            delete payload.preferred_start_date;
        }

        submit.disabled = true;

        try {
            const data = await postJson(root.dataset.leadUrl, payload);
            addMessage(data.message || labels.saved, 'bot');
            conversation.push({ role: 'assistant', text: data.message || labels.saved });

            if (data.whatsapp_url) {
                window.open(data.whatsapp_url, '_blank', 'noopener');
            }
        } catch (error) {
            addMessage(error.message || labels.error, 'bot');
        } finally {
            submit.disabled = false;
        }
    });

    buildContextAction();
    syncHomeMobileFirstViewportState();
    window.addEventListener('scroll', syncHomeMobileFirstViewportState, { passive: true });
    if (typeof mobileCompactQuery.addEventListener === 'function') {
        mobileCompactQuery.addEventListener('change', syncHomeMobileFirstViewportState);
    } else {
        mobileCompactQuery.addListener(syncHomeMobileFirstViewportState);
    }
    if (typeof firstViewportQuery.addEventListener === 'function') {
        firstViewportQuery.addEventListener('change', syncHomeMobileFirstViewportState);
    } else {
        firstViewportQuery.addListener(syncHomeMobileFirstViewportState);
    }
})();
