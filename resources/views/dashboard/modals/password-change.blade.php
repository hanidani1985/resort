<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-lock" style="font-size: 2rem"></i> Change Password
    </h5>
</div>
<form action="{{route('password.update')}}" method="post" class="mt-3">
    @csrf
    @method('put')

    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Current password:</span><br>
            </div>
            <input type="password" name="current_password" class="form-control">
        </div>
    </div>
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* New password:</span>
            </div>
            <input type="password" name="new_password" class="form-control">
        </div>
    </div>
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* New password re-type:</span>
            </div>
            <input type="password" name="new_password_confirmation" class="form-control">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
    </div>
</form>
