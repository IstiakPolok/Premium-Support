<div class="dropdown-menu dropdown-menu-end admin-ai-assistant-menu" aria-labelledby="{{ $assistantDropdownId ?? 'dropdownAiAssistant' }}">
    <div class="admin-ai-assistant-header">
        <span class="admin-eyebrow">Smart Operations</span>
        <h2 class="h6 mb-1">PSFM AI Assistant</h2>
        <p class="mb-0">Open the right review screen for sales, SEO, operations, HR, and site health. AI suggestions remain human-approved.</p>
    </div>
    @foreach ($visibleAssistantGroups as $group)
        <div class="admin-ai-assistant-group">
            <span class="admin-ai-assistant-group-title">{{ $group['label'] }}</span>
            @foreach ($group['items'] as $item)
                <a class="admin-ai-assistant-item" href="{{ route($item['route']) }}">
                    <span class="admin-ai-assistant-item-icon">
                        <i class="fa-solid {{ $item['icon'] }}"></i>
                    </span>
                    <span>
                        <strong>{{ $item['label'] }}</strong>
                        <small>{{ $item['description'] }}</small>
                    </span>
                </a>
            @endforeach
        </div>
    @endforeach
    <div class="admin-ai-assistant-footer">
        Recommended next integrations: OpenAI drafts, Apollo/Demandbase prospecting, Close CRM follow-up, Notion/Linear/GitHub work tracking, Vercel/Network Solutions governance, and Data Visualization dashboards.
    </div>
</div>
