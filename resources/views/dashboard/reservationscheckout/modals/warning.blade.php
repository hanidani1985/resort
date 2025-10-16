<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-exclamation-triangle" style="font-size: 2rem"></i> Delete "#{{$data->reservation_id}}" reservation check out data
    </h5>
</div>
<form action="{{route('reservations.checkout.destroy', $data->reservation_id)}}" method="post" class="mt-3">
    @csrf
    @method('DELETE')
    <div class="col">
        <p class="alert alert-danger">
            Warning!<br>
            The delete is final and irrevocable!<br>
            Are you sure you want to delete it?
        </p>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('resortdata delete'))
            <button type="submit" class="btn btn-theme btn-outline-danger">Delete</button>
        @endif
    </div>
</form>
