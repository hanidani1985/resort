<div class="input-group mb-2" id="incomeRowId-{{$rowId}}">
    <div class="input-group-prepend">
        <select class="form-control" name="service[]">
            <option value="0" selected="selected">Please select service...</option>
            @foreach(config('extra_services') as $k => $service)
                <option value="{{$k}}">{{ucfirst($service)}}</option>
            @endforeach
        </select>
    </div>
    <input type="number" step="any" name="price[]" class="form-control" placeholder="Price (IDR)">
    <div class="input-group-append">
        <button type="button" class="btn btn-outline-danger btn-block" onclick="removeCheckoutIncome({{$rowId}})"><i class="zwicon-trash"></i></button>
    </div>
</div>