<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Add new user
    </h5>
</div>
<form action="{{route('users.store')}}" method="post" class="mt-3">
    @csrf
    @method('POST')
    <div class="col">
        <p>After create a new user is system generate password to user and send to user email.</p>
    </div>
    <div class="col">
        <div class="input-group mb-2">
            <div class="input-group-prepend">
                <span class="input-group-text">* Name:</span><br>
            </div>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="input-group mb-2">
            <div class="input-group-prepend">
                <span class="input-group-text">* Email:</span><br>
            </div>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Role:</span><br>
            </div>
            <select class="form-control" name="role">
                <option value="0" selected="selected">Not selected...</option>
                @foreach($roles as $role)
                    <option value="{{$role->name}}">{{$role->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('user create'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>

