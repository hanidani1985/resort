<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Edit "{{$user->name}}" user data
    </h5>
</div>
<form action="{{route('users.update', $user->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <div class="col">
        <div class="input-group mb-2">
            <div class="input-group-prepend">
                <span class="input-group-text">* Name:</span><br>
            </div>
            <input type="text" name="name" class="form-control" value="{{$user->name}}">
        </div>
        <div class="input-group mb-2">
            <div class="input-group-prepend">
                <span class="input-group-text">* Email:</span><br>
            </div>
            <input type="email" name="email" class="form-control" value="{{$user->email}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Role:</span><br>
            </div>
            <select class="form-control" name="role">
                <option value="0" @if(count($user->getRoleNames()) == 0) selected="selected" @endif>Not selected...</option>
                @foreach($roles as $role)
                    <option value="{{$role->name}}" @if($user->hasRole($role->name)) selected="selected" @endif>{{$role->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('user edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
