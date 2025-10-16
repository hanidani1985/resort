<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Guest checkout from reservation #{{$data->id}}
    </h5>
</div>
<form action="{{route('reservations.checkout.store')}}" method="post" class="mt-3">
    @csrf
    @method('POST')
    <input type="hidden" name="event_id" value="{{$data->id}}">
    <input type="hidden" id="serviceIn" value=0>
    <div class="col">
        <h4>Reservation information</h4>
        <table class="table table-bordered mb-4">
            <tbody>
            <tr>
                <td>Reservation ID:</td>
                <td class="text-primary">#{{$data->id}}</td>
            </tr>
            <tr>
                <td>Apartment:</td>
                <td class="text-primary">{{$data->resort->number.'. '.$data->resort->name}}</td>
            </tr>
            <tr>
                <td>Date:</td>
                <td>{{$data->start_date.' - '.$data->end_date}}</td>
            </tr>
            <tr>
                <td>Price:</td>
                <td>{{number_format($data->price, 2, ',', ' ')}} IDR</td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="col">
        <h4>Incomes</h4>
        <p>Optional</p>
        <div id="CheckOutIncomes">

        </div>
    </div>
    <div class="col mb-4">
        <button type="button" class="btn btn-primary btn-block" onclick="addCheckoutIncome()"><i class="zwicon-plus"></i> Add income</button>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('resortdata create'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
