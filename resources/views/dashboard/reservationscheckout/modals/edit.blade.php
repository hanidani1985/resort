<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Edit guest checkout from reservation #{{$data->reservation->id}}
    </h5>
</div>
<form action="{{route('reservations.checkout.update', $data->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <input type="hidden" id="serviceIn" value={{count($data->services)+1}}>
    <div class="col">
        <h4>Reservation information</h4>
        <table class="table table-bordered mb-4">
            <tbody>
            <tr>
                <td>Reservation ID:</td>
                <td class="text-primary">#{{$data->reservation->id}}</td>
            </tr>
            <tr>
                <td>Apartment:</td>
                <td class="text-primary">{{$data->resort->number.'. '.$data->resort->name}}</td>
            </tr>
            <tr>
                <td>Date:</td>
                <td>{{$data->reservation->start_date.' - '.$data->reservation->end_date}}</td>
            </tr>
            <tr>
                <td>Price:</td>
                <td>{{number_format($data->reservation->price, 2, ',', ' ')}} IDR</td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="col">
        <h4>Incomes</h4>
        <p>Optional</p>
        <div id="CheckOutIncomes">
            @forelse($data->services as $rowId => $item)
                <div class="input-group mb-2" id="incomeRowId-{{$rowId}}">
                    <div class="input-group-prepend">
                        <select class="form-control" name="service[]">
                            @foreach(config('extra_services') as $k => $service)
                                <option value="{{$k}}" @if($item['service'] == $k) selected @endif>{{ucfirst($service)}}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="number" step="any" name="price[]" class="form-control" placeholder="Price (IDR)" value="{{$item['price']}}">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-danger btn-block" onclick="removeCheckoutIncome({{$rowId}})"><i class="zwicon-trash"></i></button>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>
    <div class="col mb-4">
        <button type="button" class="btn btn-primary btn-block" onclick="addCheckoutIncome()"><i class="zwicon-plus"></i> Add income</button>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('resortdata edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
