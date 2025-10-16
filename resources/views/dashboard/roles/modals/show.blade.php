<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-edit-circle" style="font-size: 2rem"></i> Edit "{{$data->name}}" role
    </h5>
</div>
<form action="{{route('roles.update', $data->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <input type="hidden" name="edit_type" value="1">
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Role name:</span><br>
            </div>
            <input type="text" name="role_name" class="form-control" value="{{$data->name}}" @if(Auth::user()->hasPermissionTo('role edit')) @else disabled="disabled" @endif>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('role edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
