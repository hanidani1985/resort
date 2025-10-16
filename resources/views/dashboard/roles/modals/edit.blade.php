<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-edit-square-feather" style="font-size: 2rem"></i> Edit "{{$role->name}}" role permissions
    </h5>
</div>
<form action="{{route('roles.update', $role->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <input type="hidden" name="edit_type" value="2">
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Role name:</span><br>
            </div>
            <input type="text" name="role_name" class="form-control" value="{{$role->name}}" disabled>
        </div>
    </div>
    <div class="col">
        <hr />
        <p>Permissions:</p>
    </div>
    <div class="col mb-5">
        @foreach($permissions as $item)
            <div class="custom-control custom-checkbox custom-control-inline mb-2">
                <input name="added_permissions[]" type="checkbox" class="custom-control-input" value="{{$item->name}}" id="customCheckInline-{{$item->id}}" @if($role->hasPermissionTo($item->name)) checked @endif @if(Auth::user()->hasPermissionTo('role edit')) @else disabled="disabled" @endif>
                <label class="custom-control-label" for="customCheckInline-{{$item->id}}">{{$item->name}}</label>
            </div>
        @endforeach
    </div>
    <!-- ; -->
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('role edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
