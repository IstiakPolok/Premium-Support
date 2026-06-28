@php
    $selectedPreset = old('role_preset', $admin->role_preset ?? 'full_admin');
    $selectedPermissions = old('permissions', $admin->permissions ?? []);
    $selectedPermissions = \App\Support\AdminPermissions::expandLegacyPermissions(is_array($selectedPermissions) ? $selectedPermissions : []);
    $presetPayload = collect($rolePresets)->map(fn ($preset) => \App\Support\AdminPermissions::expandLegacyPermissions($preset['permissions']))->toArray();
    $moduleMenuGroups = \App\Support\AdminPermissions::menuGroups();
@endphp

<div class="mb-4 card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h4 class="mb-0">
                <i class="fa-solid fa-user-shield me-2"></i>
                Page-Level Access Control
            </h4>
            <small class="text-muted">Control exactly which PSFM admin pages and actions this user can access.</small>
        </div>
        <span class="badge bg-primary">Granular Permissions</span>
    </div>
    <div class="card-body">
        <div class="row gx-3">
            <div class="mb-3 col-lg-5">
                <label class="form-label" for="role_preset">
                    Role Preset <span class="text-danger">*</span>
                </label>
                <select name="role_preset" class="form-select" id="role_preset">
                    @foreach ($rolePresets as $presetKey => $preset)
                        <option value="{{ $presetKey }}" {{ $selectedPreset === $presetKey ? 'selected' : '' }}>
                            {{ $preset['label'] }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted d-block mt-2" id="rolePresetHelp">
                    {{ $rolePresets[$selectedPreset]['description'] ?? 'Use the selected permissions below.' }}
                </small>
            </div>
            <div class="mb-3 col-lg-4">
                <label class="form-label" for="permissionSearch">Search permissions</label>
                <input type="search" class="form-control" id="permissionSearch" placeholder="Search page, module, or action">
                <small class="text-muted d-block mt-2">Use Custom Access to manually select individual pages.</small>
            </div>
            <div class="mb-3 col-lg-3">
                <label class="form-label">Visible menu preview</label>
                <div class="p-3 border rounded bg-light">
                    <strong id="visibleMenuCount">0</strong>
                    <span class="text-muted">admin menu item(s) visible</span>
                </div>
            </div>
        </div>

        <div class="alert alert-info border-0">
            <strong>Recommended:</strong> use preset roles for Sales, Operations, HR, Content, and Settings. Use
            <strong>Custom Access</strong> only when a staff member needs selected pages such as Blogs only, SEO only, or view-only reports.
        </div>

        <div class="row gx-3">
            @foreach ($permissionGroups as $groupName => $permissions)
                <div class="mb-3 col-xl-6 permission-group" data-group="{{ strtolower($groupName) }}">
                    <div class="h-100 border rounded p-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <h5 class="mb-0">{{ $groupName }}</h5>
                            <div class="btn-group btn-group-sm" role="group" aria-label="{{ $groupName }} quick select">
                                <button type="button" class="btn btn-outline-secondary permission-group-view">View</button>
                                <button type="button" class="btn btn-outline-secondary permission-group-manage">Manage</button>
                                <button type="button" class="btn btn-outline-secondary permission-group-clear">Clear</button>
                            </div>
                        </div>
                        @foreach ($permissions as $permissionKey => $permissionLabel)
                            @php
                                $safeId = 'permission_' . str_replace(['.', '_'], '-', $permissionKey);
                                $action = str($permissionKey)->afterLast('.')->toString();
                            @endphp
                            <div class="form-check mb-2 permission-row" data-search="{{ strtolower($permissionKey . ' ' . $permissionLabel . ' ' . $groupName) }}" data-action="{{ $action }}">
                                <input
                                    class="form-check-input admin-permission-checkbox"
                                    type="checkbox"
                                    name="permissions[]"
                                    id="{{ $safeId }}"
                                    value="{{ $permissionKey }}"
                                    {{ in_array($permissionKey, $selectedPermissions, true) ? 'checked' : '' }}
                                >
                                <label class="form-check-label d-flex flex-wrap align-items-center gap-2" for="{{ $safeId }}">
                                    <span>{{ $permissionLabel }}</span>
                                    <code class="small">{{ $permissionKey }}</code>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var presetSelect = document.getElementById('role_preset');
        var helpText = document.getElementById('rolePresetHelp');
        var searchInput = document.getElementById('permissionSearch');
        var visibleMenuCount = document.getElementById('visibleMenuCount');
        var checkboxes = Array.prototype.slice.call(document.querySelectorAll('.admin-permission-checkbox'));
        var groups = Array.prototype.slice.call(document.querySelectorAll('.permission-group'));
        var presets = @json($presetPayload);
        var presetDescriptions = @json(collect($rolePresets)->map(fn ($preset) => $preset['description'])->toArray());
        var menuGroups = @json($moduleMenuGroups);

        function isCustom() {
            return presetSelect && presetSelect.value === 'custom';
        }

        function selectedValues() {
            return checkboxes.filter(function (checkbox) {
                return checkbox.checked;
            }).map(function (checkbox) {
                return checkbox.value;
            });
        }

        function canSeeItem(item, selected) {
            return item.permissions.some(function (permission) {
                if (selected.indexOf(permission) !== -1) {
                    return true;
                }

                if (permission.slice(-5) === '.view') {
                    return selected.indexOf(permission.replace('.view', '.manage')) !== -1;
                }

                return false;
            });
        }

        function updateVisibleMenuCount() {
            if (!visibleMenuCount) {
                return;
            }

            var selected = selectedValues();
            var count = 0;

            Object.keys(menuGroups).forEach(function (groupName) {
                menuGroups[groupName].forEach(function (item) {
                    if (selected.indexOf('*') !== -1 || canSeeItem(item, selected)) {
                        count++;
                    }
                });
            });

            visibleMenuCount.textContent = count;
        }

        function applyPreset() {
            var selectedPreset = presetSelect.value;
            var permissions = presets[selectedPreset] || [];
            var fullAccess = permissions.indexOf('*') !== -1;

            if (helpText) {
                helpText.textContent = presetDescriptions[selectedPreset] || 'Use the selected permissions below.';
            }

            checkboxes.forEach(function (checkbox) {
                if (!isCustom()) {
                    checkbox.checked = fullAccess || permissions.indexOf(checkbox.value) !== -1;
                }

                checkbox.disabled = !isCustom();
            });

            updateVisibleMenuCount();
        }

        function applySearch() {
            var term = (searchInput ? searchInput.value : '').toLowerCase().trim();

            groups.forEach(function (group) {
                var rows = Array.prototype.slice.call(group.querySelectorAll('.permission-row'));
                var visibleRows = 0;

                rows.forEach(function (row) {
                    var matches = !term || row.getAttribute('data-search').indexOf(term) !== -1;
                    row.style.display = matches ? '' : 'none';
                    if (matches) {
                        visibleRows++;
                    }
                });

                group.style.display = visibleRows ? '' : 'none';
            });
        }

        document.querySelectorAll('.permission-group-view, .permission-group-manage, .permission-group-clear').forEach(function (button) {
            button.addEventListener('click', function () {
                if (!isCustom()) {
                    return;
                }

                var group = button.closest('.permission-group');
                var mode = button.classList.contains('permission-group-view') ? 'view' : (button.classList.contains('permission-group-manage') ? 'manage' : 'clear');

                group.querySelectorAll('.admin-permission-checkbox').forEach(function (checkbox) {
                    var row = checkbox.closest('.permission-row');
                    var action = row ? row.getAttribute('data-action') : '';
                    checkbox.checked = mode === 'clear' ? false : action === mode;
                });

                updateVisibleMenuCount();
            });
        });

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateVisibleMenuCount);
        });

        if (presetSelect) {
            presetSelect.addEventListener('change', applyPreset);
            applyPreset();
        }

        if (searchInput) {
            searchInput.addEventListener('input', applySearch);
        }

        updateVisibleMenuCount();
    });
</script>
