<?php
    use Carbon\Carbon;
?>
<x-front-layout>
    <x-slot name="title">
        {{$data->house->name}}
    </x-slot>
    <x-slot name="head_extend">
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css">
    </x-slot>
    <div class="container mt-4 colored-container">
        <div class="row">
            <div class="col-12">
                <h1 class="top-h1">{{$data->house->name}}</h1>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <p class="alert alert-info">{!!  nl2br($data->short_desc) !!}</p>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-8">
                <div class="gallery-container">
                    <button class="nav-arrow left">&#10094;</button>
                    <img id="mainImage" src="{{$data->main_img}}" alt="{{$data->house->name.'-cover'}}">
                    <button class="nav-arrow right">&#10095;</button>
                </div>
                <div class="position-relative mt-3">
                    <button class="thumb-nav left">&#10094;</button>
                    <div class="thumbnail-container">
                        <img src="{{asset('front/images/houses/'.$data->main_img)}}" data-index="0" alt="{{$data->house->name.'-cover'}}">
                        @php
                            $galleryImages = is_array($data->images) ? $data->images : [];
                        @endphp
                        @foreach($galleryImages as $k => $img)
                            <img src="{{asset('front/images/houses/'.$img)}}" data-index="{{$k+1}}" alt="{{$data->house->name.'-'.($k+1)}}">
                        @endforeach
                    </div>
                    <button class="thumb-nav right">&#10095;</button>
                </div>
            </div>
            <div class="col-md-4">
                @php
                    $bedroomOne = is_array($data->bedroom_1) ? $data->bedroom_1 : ['size' => 0];
                    $bedroomTwo = is_array($data->bedroom_2) ? $data->bedroom_2 : ['size' => 0];
                    $bedroomThree = is_array($data->bedroom_3) ? $data->bedroom_3 : ['size' => 0];

                    $bedrooms = 0;
                    if(($bedroomOne['size'] ?? 0) > 0): $bedrooms++; endif;
                    if(($bedroomTwo['size'] ?? 0) > 0): $bedrooms++; endif;
                    if(($bedroomThree['size'] ?? 0) > 0): $bedrooms++; endif;

                    $bathrooms = 0;
                    if($data->bathroom_1 != 0): $bathrooms++; endif;
                    if($data->bathroom_2 != 0): $bathrooms++; endif;
                    if($data->bathroom_3 != 0): $bathrooms++; endif;
                @endphp
                <ul class="list-group">
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-house"></i> House type: <b>{{config('house_types.'.$data->type)}}</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-up-right-and-down-left-from-center"></i> Property size:  <b>{{$data->size}}m<sup>2</sup></b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-person"></i><i class="fa-solid fa-person"></i> Max Occupancy: <b>{{$data->max_occupancy}}</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-kitchen-set"></i> Kitchen type: <b>{{config('house_kitchen_types.'.$data->kitchen_type)}}</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-bed"></i> Number of bedrooms: <b>{{$bedrooms}}</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-shower"></i> Number of bathrooms: <b>{{$bathrooms}}</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-binoculars"></i> View: <b>{{config('house_views.'.$data->view)}}</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-broom"></i> Room service: <b>Free</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-umbrella-beach"></i> Distance from Beach: <b>{{$data->d_beach}}m</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-water-ladder"></i> Distance from closest Pool: <b>{{$data->d_pool}}m</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-utensils"></i> Distance from closest Restaurant: <b>{{$data->d_restaurant}}m</b></li>
                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-dumbbell"></i> Gym access: <b>@if($data->gym == 0) Free @else Paid @endif</b></li>

                    @if($data->pool_size > 0)
                        <li class="list-group-item list-group-item-info"><i class="fa-solid fa-water-ladder"></i> Private pool size:  <b>{{$data->pool_size}}m<sup>2</sup></b></li>
                    @endif
                    @if($data->pool_size > 0)
                        <li class="list-group-item list-group-item-info"><i class="fa-solid fa-tree"></i> Private garden size:  <b>{{$data->garden_size}}m<sup>2</sup></b></li>
                    @endif

                    <li class="list-group-item list-group-item-info"><i class="fa-solid fa-ban-smoking"></i> <b>NON Smoking room</b></li>
                </ul>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <ul class="list-group list-group-md-horizontal">
                    @if($data->bedroom_1['size'] > 0)
                        <li class="list-group-item list-group-item-info flex-fill">
                            <h5 class="text-center"><i class="fa-solid fa-bed"></i> Bedroom 1</h5>
                            <p>
                                <i class="fa-solid fa-up-right-and-down-left-from-center"></i> Room size: <b>{{$data->bedroom_1['size']}}m<sup>2</sup></b><br>
                                <i class="fa-solid fa-bed"></i> No of beds: <b>{{$data->bedroom_1['number']}}</b><br>
                                <i class="fa-solid fa-bed"></i> Bed type: <b>{{config('house_bed_types.'.$data->bedroom_1['bed_type'])}}</b>
                            </p>
                        </li>
                    @endif
                    @if($data->bedroom_2['size'] > 0)
                        <li class="list-group-item list-group-item-info flex-fill">
                            <h5 class="text-center"><i class="fa-solid fa-bed"></i> Bedroom 2</h5>
                            <p>
                                <i class="fa-solid fa-up-right-and-down-left-from-center"></i> Room size: <b>{{$data->bedroom_2['size']}}m<sup>2</sup></b><br>
                                <i class="fa-solid fa-bed"></i> No of beds: <b>{{$data->bedroom_2['number']}}</b><br>
                                <i class="fa-solid fa-bed"></i> Bed type: <b>{{config('house_bed_types.'.$data->bedroom_2['bed_type'])}}</b>
                            </p>
                        </li>
                    @endif
                    @if($data->bedroom_3['size'] > 0)
                        <li class="list-group-item list-group-item-info flex-fill">
                            <h5 class="text-center"><i class="fa-solid fa-bed"></i> Bedroom 3</h5>
                            <p>
                                <i class="fa-solid fa-up-right-and-down-left-from-center"></i> Room size: <b>{{$data->bedroom_3['size']}}m<sup>2</sup></b><br>
                                <i class="fa-solid fa-bed"></i> No of beds: <b>{{$data->bedroom_3['number']}}</b><br>
                                <i class="fa-solid fa-bed"></i> Bed type: <b>{{config('house_bed_types.'.$data->bedroom_3['bed_type'])}}</b>
                            </p>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <ul class="list-group list-group-md-horizontal">
                    @if($data->bathroom_1 != 0)
                        <li class="list-group-item list-group-item-info flex-fill">
                            <h5 class="text-center"><i class="fa-solid fa-shower"></i> Bathroom 1</h5>
                            <p>
                                <i class="fa-solid fa-shower"></i> Bathroom type: <b>{{config('house_bathroom_types.'.$data->bathroom_1)}}</b>
                            </p>
                        </li>
                    @endif
                    @if($data->bathroom_2 != 0)
                        <li class="list-group-item list-group-item-info flex-fill">
                            <h5 class="text-center"><i class="fa-solid fa-shower"></i> Bathroom 2</h5>
                            <p>
                                <i class="fa-solid fa-shower"></i> Bathroom type: <b>{{config('house_bathroom_types.'.$data->bathroom_2)}}</b>
                            </p>
                        </li>
                    @endif
                    @if($data->bathroom_3 != 0)
                        <li class="list-group-item list-group-item-info flex-fill">
                            <h5 class="text-center"><i class="fa-solid fa-shower"></i> Bathroom 3</h5>
                            <p>
                                <i class="fa-solid fa-shower"></i> Bathroom type: <b>{{config('house_bathroom_types.'.$data->bathroom_3)}}</b>
                            </p>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <p class="alert alert-info">{!!  nl2br($data->long_desc) !!}</p>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <ul class="list-group list-group-md-horizontal">
                    <li class="list-group-item list-group-item-info">
                        <h5 class="text-center"><i class="fa-solid fa-info-circle"></i> Room amenities</h5>
                        <ul class="list-unstyled">
                            <li><i class="fa-solid fa-check"></i> Air Conditioner</li>
                            <li><i class="fa-solid fa-check"></i> Fan</li>
                            <li><i class="fa-solid fa-check"></i> Fridge</li>
                            <li><i class="fa-solid fa-check"></i> Smart TV</li>
                            <li><i class="fa-solid fa-check"></i> Drinking Water Dispenser</li>
                            <li><i class="fa-solid fa-check"></i> Umbrella</li>
                            <li><i class="fa-solid fa-check"></i> USB wall plug</li>
                        </ul>
                    </li>
                    <li class="list-group-item list-group-item-info">
                        <h5 class="text-center"><i class="fa-solid fa-shower"></i> Batroom amenities</h5>
                        <ul class="list-unstyled">
                            <li><i class="fa-solid fa-check"></i> Toilet with Bidet</li>
                            <li><i class="fa-solid fa-check"></i> Hairdryer</li>
                            <li><i class="fa-solid fa-check"></i> Shampo</li>
                            <li><i class="fa-solid fa-check"></i> Conditioner</li>
                            <li><i class="fa-solid fa-check"></i> Body Wash</li>
                            <li><i class="fa-solid fa-check"></i> Towels</li>
                        </ul>
                    </li>
                    <li class="list-group-item list-group-item-info">
                        <h5 class="text-center"><i class="fa-solid fa-lock"></i> Safety</h5>
                        <ul class="list-unstyled">
                            <li><i class="fa-solid fa-check"></i> Laptop size Safe</li>
                            <li><i class="fa-solid fa-check"></i> Fire Extinguisher</li>
                            <li><i class="fa-solid fa-check"></i> Smoke Alarm</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <ul class="list-group list-group-md-horizontal">
                    @if($data->kitchen_equip != null)
                        @if(count($data->kitchen_equip) > 0)
                            <li class="list-group-item list-group-item-info flex-fill">
                                <h5 class="text-center"><i class="fa-solid fa-kitchen-set"></i> Kitchen Equipment</h5>
                                <ul class="list-unstyled">
                                    @foreach($data->kitchen_equip as $item)
                                        <li><i class="fa-solid fa-check"></i> {{config('house_kitchen_equipments.'.$item)}}</li>
                                    @endforeach
                                </ul>
                            </li>
                        @endif
                    @endif
                    @if($data->garden_equip != null)
                        @if(count($data->garden_equip) > 0)
                            <li class="list-group-item list-group-item-info flex-fill">
                                <h5 class="text-center"><i class="fa-solid fa-kitchen-set"></i> Garden aminities</h5>
                                <ul class="list-unstyled">
                                    @foreach($data->garden_equip as $item)
                                        <li><i class="fa-solid fa-check"></i> {{config('house_garden_equipments.'.$item)}}</li>
                                    @endforeach
                                </ul>
                            </li>
                        @endif
                    @endif
                </ul>
            </div>
        </div>
    </div>


    @if($data->roomtype_id != null)
        <!-- Book now -->
        <?php
            $start = Carbon::now()->addDay()->format('d-m-Y');
            $end = Carbon::now()->addDay(2)->format('d-m-Y');
        ?>

        <div class="fixed-date-picker">
            <div class="container">
                <form name="_resBBBox" action="https://live.ipms247.com/booking/book-rooms-sumbaparadisebeachresort" target="_blank" method="post">
                    <div class="d-flex gap-2">
                        <!-- Hidden field to filter only the specific room type -->
                        <input type="hidden" name="roomtypeunkid" value="{{$data->roomtype_id}}">
                        <input type="hidden" name="acturl" id="acturl" value="https://live.ipms247.com/booking/book-rooms-sumbaparadisebeachresort">
                        <div class="input-group">
                            <span class="input-group-text">Check in:</span>
                            <input type="text" class="form-control datepicker" id="datepicker-1" name="eZ_chkin" value="{{ $start }}">
                        </div>
                        <div class="input-group">
                            <span class="input-group-text">Check out:</span>
                            <input type="text" class="form-control datepicker" id="datepicker-2" name="eZ_chkout" value="{{ $end }}">
                        </div>
                        <input type="button" name="bb_resBtn" value="Book Now" class="btn btn-success w-100" onclick="BB_valiDateFomData();">
                    </div>
                </form>
            </div>
        </div>
        <!-- /. Book now -->
    @endif

    <!-- Image lightbox -->
    <div class="lightbox" id="lightbox" style="display: none">
        <button class="nav-arrow left">&#10094;</button>
        <img id="lightboxImage" src="" alt="Lightbox kép">
        <button class="nav-arrow right">&#10095;</button>
        <button class="close-btn">×</button>
    </div>
    <!-- /. Image lightbox -->

    @if($data->roomtype_id != null)
        <x-slot name="footer_extend">
            <script src="https://live.ipms247.com/themes/reservation/js/bookingbtn/common.js" type="text/javascript"></script>
            <script src="https://live.ipms247.com/themes/reservation/js/bookingbtn/resui_resbookingbox.js" type="text/javascript"></script>
            <script src="{{asset('front/js/book.js?v=1.1')}}"></script>
        </x-slot>
    @endif
</x-front-layout>
