<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Create a new permission
    </h5>
</div>
<form action="{{route('permissions.store')}}" method="post" class="mt-3">
    @csrf
    @method('POST')

    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Permissions name:</span><br>
            </div>
            <input type="text" name="permission_name" class="form-control" @if(Auth::user()->hasPermissionTo('permission create')) @else disabled="disabled" @endif>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('permission create'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
