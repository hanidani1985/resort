<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-edit-square-feather" style="font-size: 2rem"></i> Edit "{{$chanel->name}}" chanel
    </h5>
</div>
<form action="{{route('booking-chanels.update', $chanel->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Chanel name:</span><br>
            </div>
            <input type="text" name="name" class="form-control" value="{{$chanel->name}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Comission (%):</span><br>
            </div>
            <input type="number" name="comission" step="any" class="form-control" value="{{$chanel->comission}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Auto collect:</span><br>
            </div>
            <select class="form-control" name="auto_collect">
                <option value="0" @if($chanel->auto_collect == 0) selected="selected" @endif>No</option>
                <option value="1" @if($chanel->auto_collect == 1) selected="selected" @endif>Yes</option>
            </select>
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Color (HEX):</span><br>
            </div>
            <input type="text" name="color" class="form-control" value="{{$chanel->color}}">
        </div>
    </div>
    <!-- ; -->
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('bcn edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>

