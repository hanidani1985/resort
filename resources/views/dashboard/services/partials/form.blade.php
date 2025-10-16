<div class="card">
    <div class="card-body">
        <h4 class="card-title">Service details</h4>
        @php $locationsList = $locations ?? collect(); @endphp

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', optional($service)->name) }}" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        @foreach(['rentsumba','dive','fishing','atv','spa','kitchen'] as $category)
                            <option value="{{ $category }}" @selected(old('category', optional($service)->category) === $category)>{{ ucfirst($category) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        @foreach(['draft','active','inactive'] as $status)
                            <option value="{{ $status }}" @selected(old('status', optional($service)->status ?? 'draft') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', optional($service)->slug) }}" placeholder="Auto generated if empty">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Default duration (minutes)</label>
                    <input type="number" name="default_duration_min" class="form-control" value="{{ old('default_duration_min', optional($service)->default_duration_min) }}" min="0">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Capacity</label>
                    <input type="number" name="capacity" class="form-control" value="{{ old('capacity', optional($service)->capacity) }}" min="0">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Start location</label>
                    <select name="start_location_id" class="form-control">
                        <option value="">— Select —</option>
                        @foreach($locationsList as $loc)
                            <option value="{{ $loc->id }}" @selected(old('start_location_id', optional($service)->start_location_id) == $loc->id)>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>End location</label>
                    <select name="end_location_id" class="form-control">
                        <option value="">— Select —</option>
                        @foreach($locationsList as $loc)
                            <option value="{{ $loc->id }}" @selected(old('end_location_id', optional($service)->end_location_id) == $loc->id)>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Beds24 widget URL</label>
                    <input type="url" name="beds24_widget_url" class="form-control" value="{{ old('beds24_widget_url', optional($service)->beds24_widget_url) }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', optional($service)->description) }}</textarea>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-theme">Save</button>
        </div>
    </div>
</div>
