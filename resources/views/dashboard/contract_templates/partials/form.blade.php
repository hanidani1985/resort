@php
    $scopes = [
        'global' => 'Global (default for all services)',
        'site' => 'Specific site',
        'service' => 'Specific service',
    ];
@endphp

<div class="card">
    <div class="card-body">
        <div class="form-group">
            <label for="templateName">Name</label>
            <input type="text" class="form-control" id="templateName" name="name" value="{{ old('name', $template->name ?? '') }}" required>
        </div>

        <div class="form-group">
            <label for="templateScope">Scope</label>
            <select class="form-control" id="templateScope" name="scope" required>
                @foreach($scopes as $value => $label)
                    <option value="{{ $value }}" @selected(old('scope', $template->scope ?? 'global') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <small class="form-text text-muted">Choose where this template applies. Assignments for services will be configured on the service editor later.</small>
        </div>

        <div class="form-group scope-dependent scope-site">
            <label for="templateSite">Site</label>
            <select class="form-control" id="templateSite" name="site_id">
                <option value="">Select site</option>
                @foreach($sites as $site)
                    <option value="{{ $site->id }}" @selected(old('site_id', $template->site_id ?? '') == $site->id)>{{ $site->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group scope-dependent scope-service">
            <label for="templateService">Service</label>
            <select class="form-control" id="templateService" name="service_id">
                <option value="">Select service</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" @selected(old('service_id', $template->service_id ?? '') == $service->id)>{{ $service->name }} @if($service->site) ({{ $service->site->name }}) @endif</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="templateStatus">Status</label>
            <select class="form-control" id="templateStatus" name="status">
                <option value="active" @selected(old('status', $template->status ?? 'active') === 'active')>Active</option>
                <option value="inactive" @selected(old('status', $template->status ?? 'active') === 'inactive')>Inactive</option>
            </select>
        </div>

        <div class="form-group">
            <label for="templateBody">Template body (Markdown)</label>
            <textarea class="form-control" id="templateBody" name="body_md" rows="12" required>{{ old('body_md', $template->body_md ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="templateVariables">Variables (JSON)</label>
            <textarea class="form-control" id="templateVariables" name="variables_json" rows="4" placeholder='{"variable":"Example"}'>{{ old('variables_json', isset($template->variables_json) ? json_encode($template->variables_json, JSON_PRETTY_PRINT) : '') }}</textarea>
            <small class="form-text text-muted">Optional key/value pairs available for rendering (JSON format).</small>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        function toggleAssignments() {
            var scope = document.getElementById('templateScope').value;
            document.querySelectorAll('.scope-dependent').forEach(function (el) {
                el.style.display = 'none';
            });
            if (scope === 'site') {
                document.querySelector('.scope-site').style.display = 'block';
            }
            if (scope === 'service') {
                document.querySelector('.scope-service').style.display = 'block';
            }
        }
        document.getElementById('templateScope').addEventListener('change', toggleAssignments);
        toggleAssignments();
    })();
</script>
@endpush
