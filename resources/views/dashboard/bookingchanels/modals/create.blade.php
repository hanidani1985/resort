<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Create a new booking chanel
    </h5>
</div>
<form action="{{route('booking-chanels.store')}}" method="post" class="mt-3">
    @csrf
    @method('POST')
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Chanel name:</span><br>
            </div>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Comission (%):</span><br>
            </div>
            <input type="number" name="comission" step="any" class="form-control" value="0">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Auto collect:</span><br>
            </div>
            <select class="form-control" name="auto_collect">
                <option value="0" selected="selected">No</option>
                <option value="1">Yes</option>
            </select>
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Color (HEX):</span><br>
            </div>
            <input type="text" name="color" class="form-control">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('bcn create'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
