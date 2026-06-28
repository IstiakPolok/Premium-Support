<div class="modal fade" id="assignLead{{ $lead->id }}" tabindex="-1" aria-labelledby="assignLeadLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="modal-content">
            @csrf
            <input type="hidden" name="action" value="assign">
            <div class="modal-header">
                <h2 class="modal-title h5" id="assignLeadLabel{{ $lead->id }}">Assign Lead</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Assigned Employee</label>
                <select name="assigned_staff_id" class="form-select">
                    <option value="">Unassigned</option>
                    @foreach ($admins as $admin)
                        <option value="{{ $admin->id }}" @selected((string) $lead->assigned_staff_id === (string) $admin->id)>{{ $admin->name ?: $admin->email }}</option>
                    @endforeach
                </select>
                <label class="form-label mt-3">Priority</label>
                <select name="priority" class="form-select">
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority }}" @selected(($lead->priority ?: \App\Models\Lead::PRIORITY_MEDIUM) === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Assignment</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="statusLead{{ $lead->id }}" tabindex="-1" aria-labelledby="statusLeadLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="modal-content">
            @csrf
            <input type="hidden" name="action" value="change_status">
            <div class="modal-header">
                <h2 class="modal-title h5" id="statusLeadLabel{{ $lead->id }}">Change Status</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($lead->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <label class="form-label mt-3">Priority</label>
                <select name="priority" class="form-select">
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority }}" @selected(($lead->priority ?: \App\Models\Lead::PRIORITY_MEDIUM) === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="quarantineLead{{ $lead->id }}" tabindex="-1" aria-labelledby="quarantineLeadLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="modal-content">
            @csrf
            <input type="hidden" name="action" value="quarantine">
            <div class="modal-header">
                <h2 class="modal-title h5" id="quarantineLeadLabel{{ $lead->id }}">Quarantine Lead</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">The lead will remain recoverable in CRM for admin review. No record will be permanently deleted.</p>
                <label class="form-label">Reason</label>
                <textarea name="quarantine_reason" rows="4" class="form-control" required placeholder="Why should this lead be quarantined?">{{ $lead->quarantine_reason }}</textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Quarantine</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="mergeLead{{ $lead->id }}" tabindex="-1" aria-labelledby="mergeLeadLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="modal-content">
            @csrf
            <input type="hidden" name="action" value="merge_duplicate">
            <div class="modal-header">
                <h2 class="modal-title h5" id="mergeLeadLabel{{ $lead->id }}">Merge Duplicate</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">Enter the existing lead ID that should remain as the main record. This lead will be marked Duplicate and retained for audit history.</p>
                <label class="form-label">Target Lead ID</label>
                <input type="number" name="target_lead_id" min="1" class="form-control" value="{{ $lead->duplicate_of_lead_id }}" placeholder="Existing lead numeric ID">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Merge Duplicate</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="noteLead{{ $lead->id }}" tabindex="-1" aria-labelledby="noteLeadLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="modal-content">
            @csrf
            <input type="hidden" name="action" value="add_note">
            <div class="modal-header">
                <h2 class="modal-title h5" id="noteLeadLabel{{ $lead->id }}">Add Note</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Internal Note</label>
                <textarea name="note" rows="5" class="form-control" required placeholder="Add client discussion, qualification outcome, or internal instruction"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Note</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="followLead{{ $lead->id }}" tabindex="-1" aria-labelledby="followLeadLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="modal-content">
            @csrf
            <input type="hidden" name="action" value="add_follow_up">
            <div class="modal-header">
                <h2 class="modal-title h5" id="followLeadLabel{{ $lead->id }}">Add Follow-up</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Next Follow-up Date</label>
                <input type="datetime-local" name="follow_up_date" class="form-control" value="{{ optional($lead->follow_up_date)->format('Y-m-d\\TH:i') }}" required>
                <label class="form-label mt-3">Follow-up Note</label>
                <textarea name="note" rows="4" class="form-control" placeholder="What should the assigned employee do next?"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Schedule Follow-up</button>
            </div>
        </form>
    </div>
</div>
