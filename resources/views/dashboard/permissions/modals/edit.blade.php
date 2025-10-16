<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-edit-square" style="font-size: 2rem"></i> Edit "{{$permission->name}}" permission
    </h5>
</div>
<form action="{{route('permissions.update', $permission->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Permission name:</span><br>
            </div>
            <input type="text" name="permission_name" class="form-control" value="{{$permission->name}}" @if(Auth::user()->hasPermissionTo('permission edit')) @else disabled="disabled" @endif>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('permission edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
