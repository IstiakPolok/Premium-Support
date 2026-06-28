@php
    $confirmMessage = $confirm ?? null;
@endphp

<form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" @if($confirmMessage) onsubmit="return confirm('{{ $confirmMessage }}')" @endif>
    @csrf
    <input type="hidden" name="action" value="{{ $action }}">
    <button type="submit" class="dropdown-item">
        <i class="fa-solid {{ $icon }} me-2"></i>{{ $label }}
    </button>
</form>
