@php
    $whatsappUrl = \App\Support\WhatsAppLink::url($phone ?? null, $message ?? '');
    $buttonLabel = $label ?? 'WhatsApp';
@endphp

@if ($whatsappUrl)
    <a class="{{ $class ?? 'btn btn-sm btn-success me-1 mt-1' }}"
        href="{{ $whatsappUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        title="Open WhatsApp message">
        <i class="fa-brands fa-whatsapp me-1"></i>{{ $buttonLabel }}
    </a>
@endif
