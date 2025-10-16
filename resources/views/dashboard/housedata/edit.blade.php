<x-dashboard-layout>
    <x-slot name="title">
        {{$data->house->name}} - Data sheet
    </x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'active' => 'Edit data sheet']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{$data->house->name}} - Data Sheet Edit</h4>
            <h6 class="card-subtitle">
                Here you can enter the data for each house, which will be used to generate the house profile page accessible to users.<br>
                Fields marked with * are required!
            </h6>
            <form action="{{route('housedata.update', $data->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="del_main_img" id="delMainImg" value='0'>
                <!-- Basic Data START -->
                <div class="row">
                    <div class="col-sm-12 pt-2 card mb-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h4>Basic data</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>* House Type:</label>
                                    <select class="form-control {{$errors->has('house_type') ? 'is-invalid' : ''}}" name="house_type">
                                        <option value="0" @if(old('house_type', $data->type) == 0) selected @endif>Please select house type...</option>
                                        @foreach(config('house_types') as $k => $houseType)
                                            <option value="{{$k}}" @if(old('house_type', $data->type) == $k) selected @endif>{{$houseType}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>* Property size:</label>
                                    <input type="number" step="any" name="property_size" class="form-control {{$errors->has('property_size') ? 'is-invalid' : ''}}" value="{{old('property_size', $data->size)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>* Max Occupancy:</label>
                                    <input type="number" step="1" name="max_occupancy" class="form-control {{$errors->has('max_occupancy') ? 'is-invalid' : ''}}" value="{{old('max_occupancy', $data->max_occupancy)}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>* View:</label>
                                    <select class="form-control {{$errors->has('view') ? 'is-invalid' : ''}}" name="view">
                                        <option value="0" @if(old('view', $data->view) == 0) selected @endif>Please select view...</option>
                                        @foreach(config('house_views') as $k => $views)
                                            <option value="{{$k}}" @if(old('view', $data->view) == $k) selected @endif>{{$views}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>* Kitchen type:</label>
                                    <select class="form-control {{$errors->has('kitchen_type') ? 'is-invalid' : ''}}" name="kitchen_type">
                                        <option value="0" @if(old('kitchen_type', $data->kitchen_type) == 0) selected @endif>Please select kitchen type...</option>
                                        @foreach(config('house_kitchen_types') as $k => $kitchen)
                                            <option value="{{$k}}" @if(old('kitchen_type', $data->kitchen_type) == $k) selected @endif>{{$kitchen}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>Gym access:</label>
                                    <select class="form-control" name="gym_access">
                                        <option value="0" @if(old('gym_access', $data->gym_access) == 0) selected @endif>Free</option>
                                        <option value="1" @if(old('gym_access', $data->gym_access) == 1) selected @endif>Paid</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">* Distance from Beach</span>
                                    </div>
                                    <input type="number" step="1" name="d_beach" class="form-control {{$errors->has('d_beach') ? 'is-invalid' : ''}}" value="{{old('d_beach', $data->d_beach)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">* Distance from closest Pool</span>
                                    </div>
                                    <input type="number" step="1" name="d_pool" class="form-control {{$errors->has('d_pool') ? 'is-invalid' : ''}}" value="{{old('d_pool', $data->d_pool)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">* Distance from closest Restaurant</span>
                                    </div>
                                    <input type="number" step="1" name="d_restaurant" class="form-control {{$errors->has('d_restaurant') ? 'is-invalid' : ''}}" value="{{old('d_restaurant', $data->d_restaurant)}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-2 mt-2">
                                <h5>Optional data</h5>
                                <p>Please fill in the fields. If not applicable, enter 0.</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Private pool size</span>
                                    </div>
                                    <input type="number" step="1" name="pool_size" class="form-control {{$errors->has('pool_size') ? 'is-invalid' : ''}}" value="{{old('pool_size', $data->pool_size)}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Private garden size</span>
                                    </div>
                                    <input type="number" step="1" name="garden_size" class="form-control {{$errors->has('garden_size') ? 'is-invalid' : ''}}" value="{{old('garden_size', $data->garden_size)}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Room type id (channel manager)</span>
                                    </div>
                                    <input type="text" name="roomtype_id" class="form-control" value="{{old('roomtype_id', $data->roomtype_id)}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /. Basic Data END -->

                <!-- Bedrooms START -->
                <div class="row">
                    <div class="col-sm-12 pt-2 card mb-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h4>Bedrooms</h4>
                            </div>
                        </div>
                        <div class="row">
                            @php $i = 1; @endphp
                            @while($i <= 3)
                                <div class="col-md-4">
                                    <div class="card p-2">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <p>
                                                    Bedroom {{$i}}<br>
                                                    <small>If not available, leave it empty.</small>
                                                </p>
                                                <div class="form-group mb-3">
                                                    <label>Room size:</label>
                                                    <input type="number" step="any" name="bedroom_size[{{$i}}]" class="form-control" value="{{old('bedroom_size.'.$i, $data->{'bedroom_'.$i}['size'])}}">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label>Number of beds:</label>
                                                    <select class="form-control" name="bed_number[{{$i}}]">
                                                        <option value="0" @if(old('bed_number.'.$i, $data->{'bedroom_'.$i}['number']) == 0) selected @endif>None</option>
                                                        <option value="1" @if(old('bed_number.'.$i, $data->{'bedroom_'.$i}['number']) == 1) selected @endif>1</option>
                                                        <option value="2" @if(old('bed_number.'.$i, $data->{'bedroom_'.$i}['number']) == 2) selected @endif>2</option>
                                                        <option value="3" @if(old('bed_number.'.$i, $data->{'bedroom_'.$i}['number']) == 3) selected @endif>3</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label>Bed type:</label>
                                                    <select class="form-control" name="bed_type[{{$i}}]">
                                                        <option value="0" @if(old('bed_type.'.$i, $data->{'bedroom_'.$i}['bed_type']) == 0) selected @endif>None selected</option>
                                                        @foreach(config('house_bed_types') as $k => $type)
                                                            <option value="{{$k}}" @if(old('bed_type.'.$i, $data->{'bedroom_'.$i}['bed_type']) == $k) selected @endif>{{$type}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php $i++ @endphp
                            @endwhile
                        </div>
                    </div>
                </div>
                <!-- /. Bedrooms END -->

                <!-- Bathrooms START -->
                <div class="row">
                    <div class="col-sm-12 pt-2 card mb-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h4>Bathrooms</h4>
                            </div>
                        </div>
                        <div class="row">
                            @php $i = 1; @endphp
                            @while($i <= 3)
                                <div class="col-md-4">
                                    <div class="card p-2">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <p>
                                                    Bathroom {{$i}}<br>
                                                    <small>If not available, leave the 'None selected' option.</small>
                                                </p>
                                                <div class="form-group mb-3">
                                                    <label>Bathroom type:</label>
                                                    <select class="form-control" name="bathroom_type[{{$i}}]">
                                                        <option value="0" @if(old('bathroom_type.'.$i, $data->{'bathroom_'.$i}) == 0) selected @endif>None selected</option>
                                                        @foreach(config('house_bathroom_types') as $k => $type)
                                                            <option value="{{$k}}" @if(old('bathroom_type.'.$i, $data->{'bathroom_'.$i}) == $k) selected @endif>{{$type}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php $i++ @endphp
                            @endwhile
                        </div>
                    </div>
                </div>
                <!-- /. Bathrooms END -->

                <!-- Equipments START -->
                <div class="row">
                    <div class="col-sm-12 pt-2 card mb-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h4>Equipments</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card p-2">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <h6 class="mb-3">Kitchen equipments</h6>
                                            @php
                                                $oldEquipments = old('kitchen_equip') ?? $data->kitchen_equip ?? [];
                                            @endphp

                                            @foreach(config('house_kitchen_equipments') as $k => $item)
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="checkbox" class="custom-control-input" id="kitchen_equip_{{$k}}" name="kitchen_equip[{{$k}}]" value="{{$k}}"{{ in_array($k, (array) $oldEquipments) ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="kitchen_equip_{{$k}}">{{$item}}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card p-2">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <h6 class="mb-3">Garden aminities</h6>
                                            @php
                                                $oldEquipments = old('garden_equip') ?? $data->garden_equip ?? [];
                                            @endphp

                                            @foreach(config('house_garden_equipments') as $k => $item)
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="checkbox" class="custom-control-input" id="garden_equip_{{$k}}" name="garden_equip[{{$k}}]" value="{{$k}}"{{ in_array($k, (array) $oldEquipments) ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="garden_equip_{{$k}}">{{$item}}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /. Equipments END -->

                <!-- Description START -->
                <div class="row">
                    <div class="col-sm-12 pt-2 card mb-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h4>Descriptions</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Short Description: </label>
                                    <textarea name="short_desc" class="form-control" rows="6">{{old('short_desc', $data->short_desc)}}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Long description: </label>
                                    <textarea name="long_desc" class="form-control" rows="15">{{old('long_desc', $data->long_desc)}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /. Description END -->

                <!-- SEO START -->
                <div class="row">
                    <div class="col-sm-12 pt-2 card mb-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h4>SEO Content</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Title</span>
                                    </div>
                                    <input type="text" name="seo_title" class="form-control" value="{{old('seo_title', $data->seo_meta['title'])}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Description</span>
                                    </div>
                                    <input type="text" name="seo_desc" class="form-control" value="{{old('seo_desc', $data->seo_meta['desc'])}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /. SEO END -->

                <!-- Img upload START -->
                <div class="row">
                    <div class="col-sm-12 pt-2 card mb-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h4>Images</h4>
                            </div>
                        </div>
                        <div class="row">
                            <!-- Main img upload-->
                            <div class="col-md-6">
                                <div class="input-group mb-2">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="main_image" id="main_image">
                                        <input type="hidden" name="main_image" id="main_image_path" value="{{ old('main_image') }}">
                                        <label class="custom-file-label" for="main_image">Main image</label>
                                    </div>
                                </div>
                                <div class="card p-3">
                                    <div>
                                        <p>
                                            Main image preview:
                                        </p>
                                        @php
                                            $mainImage = old('main_image') ? asset('storage/'. old('main_image')) : ($data->main_img ? asset('front/images/houses/' . $data->main_img) : null);
                                        @endphp
                                        <div id="main_image_preview">
                                            @if($mainImage)
                                                <img src="{{$mainImage}}" class="img-thumbnail mx-auto">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Other imgs upload-->
                            <div class="col-md-6">
                                <div class="input-group mb-2">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="additional_images[]" id="additional_images" multiple>
                                        <input type="hidden" name="additional_images" id="additional_images_paths" value="{{ old('additional_images') }}">
                                        <label class="custom-file-label" for="additional_images">Additional images</label>
                                    </div>
                                </div>
                                <div class="card p-3">
                                    <div>
                                        <p>
                                            Additional images preview:
                                        </p>
                                    </div>

                                    <div id="additional_preview" class="row">
                                        @php
                                            // Old() képek
                                            $oldImages = old('additional_images') ? json_decode(old('additional_images')) : [];

                                            // Adatbázisból érkező képek
                                            $dbImages = $data->images ? $data->images : [];

                                            // Törlésre jelölt képek
                                            $deletedImages = old('deleted_images') ? json_decode(old('deleted_images')) : [];
                                        @endphp

                                        {{-- Old() képek betöltése --}}
                                        @if(!empty($oldImages))
                                            @foreach($oldImages as $k => $imgPath)
                                                <div id="prev_{{$k}}" class="col-md-4 mb-3">
                                                    <img src="{{asset('storage/'.$imgPath)}}" class="img-thumbnail mx-auto">
                                                    <button type="button" class="remove-image btn btn-danger rmv-btn" data-path="{{$imgPath}}" data-id="{{$k}}">X</button>
                                                </div>
                                            @endforeach
                                        @endif

                                        {{-- Adatbázisból érkező képek betöltése --}}
                                        @if(!empty($dbImages))
                                            @foreach($dbImages as $k => $imgPath)
                                                {{-- Csak ha nem törlésre jelölt --}}
                                                @if(!in_array($imgPath, $deletedImages))
                                                    <div id="prev_{{$k}}" class="col-md-4 mb-3">
                                                        <img src="{{asset('front/images/houses/'.$imgPath)}}" class="img-thumbnail mx-auto">
                                                        <button type="button" class="remove-image btn btn-danger rmv-btn" data-path="{{$imgPath}}" data-id="prev_{{$k}}">X</button>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>

                                    {{-- Hidden input a törlésre jelölt képekhez --}}
                                    <input type="hidden" name="deleted_images" id="deleted_images" value="{{ old('deleted_images', '[]') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /. Img upload  END -->

                <div class="row mt-3">
                    <div class="col text-right">
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <x-slot name="footer_extend">
        <script>
            let oldMainImage = "{{ old('main_image') }}"; // A régi fő kép tárolása, hogy törölni tudjuk
            let tempFiles = @json(old('additional_images') ? json_decode(old('additional_images')) : []); // Ideiglenesen feltöltött fájlok listája
            let deletedImages = JSON.parse(document.getElementById('deleted_images').value || '[]');
        </script>
        <script src="{{asset('admin/resources/js/house-img-upload.js?v=1.0')}}"></script>
    </x-slot>
</x-dashboard-layout>