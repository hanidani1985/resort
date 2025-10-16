<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-add-item" style="font-size: 2rem"></i> Edit expense
    </h5>
</div>
<form action="{{route('resortdata.update', $expense->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Designation:</span><br>
            </div>
            <input type="text" name="name" class="form-control" value="{{$expense->name}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Price:</span><br>
            </div>
            <input type="number" step="any" name="price" class="form-control" value="{{$expense->price}}">
            <div class="input-group-append">
                <span class="input-group-text">IDR</span><br>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('resortdata edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>
