<div class="card">
    <div class="card-body">
        <h4 class="card-title">Location details</h4>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', optional($location)->name) }}" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', optional($location)->slug) }}" placeholder="Auto generated if empty">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Type</label>
                    @php $types = ['airport','resort','marina','city','harbor','landmark']; @endphp
                    <select name="type" class="form-control" required>
                        @foreach($types as $type)
                            <option value="{{ $type }}" @selected(old('type', optional($location)->type) === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="number" step="0.0000001" name="lat" class="form-control" value="{{ old('lat', optional($location)->lat) }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="number" step="0.0000001" name="lng" class="form-control" value="{{ old('lng', optional($location)->lng) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Area</label>
                    <input type="text" name="area" class="form-control" value="{{ old('area', optional($location)->area) }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', optional($location)->description) }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <h4 class="card-title">Gallery</h4>
        <div class="input-group mb-2">
            <div class="custom-file">
                <input type="file" class="custom-file-input" id="location_gallery" multiple>
                <label class="custom-file-label" for="location_gallery">Upload images</label>
            </div>
        </div>

        <div class="row" id="location_gallery_preview">
            @php
                $dbImages = optional($location)->photos_json ?? [];
                $oldImages = old('gallery_images') ? json_decode(old('gallery_images'), true) : [];
                $deletedImages = old('deleted_images') ? json_decode(old('deleted_images'), true) : [];
            @endphp
            @foreach($dbImages as $image)
                @if(!in_array($image, $deletedImages ?? []))
                    <div class="col-md-3 mb-3" id="loc_existing_{{ md5($image) }}">
                        <img src="{{ asset('front/images/locations/'.$image) }}" class="img-thumbnail mx-auto">
                        <button type="button" class="btn btn-danger btn-sm remove-location-image" data-path="{{ $image }}" data-target="loc_existing_{{ md5($image) }}">Remove</button>
                    </div>
                @endif
            @endforeach
            @foreach($oldImages as $temp)
                <div class="col-md-3 mb-3" id="loc_temp_{{ md5($temp) }}">
                    <img src="{{ asset('storage/'.$temp) }}" class="img-thumbnail mx-auto">
                    <button type="button" class="btn btn-danger btn-sm remove-location-image" data-path="{{ $temp }}" data-target="loc_temp_{{ md5($temp) }}">Remove</button>
                </div>
            @endforeach
        </div>
        <input type="hidden" name="gallery_images" id="gallery_images" value="{{ old('gallery_images', '[]') }}">
        <input type="hidden" name="deleted_images" id="deleted_images" value="{{ old('deleted_images', '[]') }}">
    </div>
</div>

<div class="row mt-3">
    <div class="col text-right">
        <button type="submit" class="btn btn-success">Save</button>
    </div>
</div>
