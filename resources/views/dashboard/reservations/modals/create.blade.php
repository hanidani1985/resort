<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Create a reservation to<br>
        "{{$resort->name}}" apartment
    </h5>
</div>
<form action="{{route('reservations.store')}}" method="post" class="mt-3">
    @csrf
    @method('POST')
    <input type="hidden" name="resort_id" value="{{$resort->id}}">
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">*<i class="zwicon-calendar-never mr-1"></i> Start date:</span>
            </div>
            <input type="text" name="start_date" class="form-control date-picker" placeholder="Pick a date" @if(isset($start)) value="{{$start}}" @endif>
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">*<i class="zwicon-calendar-never mr-1"></i> End date:</span>
            </div>
            <input type="text" name="end_date" class="form-control date-picker" placeholder="Pick a date">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Booking channel:</span><br>
            </div>
            <select class="form-control" name="chanel_id">
                <option value="0" selected="selected">Please select...</option>
                @foreach($chanels as $chanel)
                    <option value="{{$chanel->id}}">{{$chanel->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Price:</span><br>
            </div>
            <input type="number" step="any" name="price" class="form-control">
            <div class="input-group-append">
                <span class="input-group-text">IDR</span><br>
            </div>
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Persons:</span><br>
            </div>
            <input type="number" step="1" name="persons" class="form-control">
        </div>
        <div class="form-group">
            <label>Description (the owner cannot see):</label>
            <textarea class="form-control" name="description"></textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('resortdata create'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
