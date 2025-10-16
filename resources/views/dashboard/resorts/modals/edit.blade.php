<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-edit-square-feather" style="font-size: 2rem"></i> Edit "{{$resort->name}}" house
    </h5>
</div>
<form action="{{route('houses.update', $resort->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    <div class="col">
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">House number:</span><br>
            </div>
            <input type="number" name="resort_number" class="form-control" value="{{$resort->number}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Land number:</span><br>
            </div>
            <input type="text" name="resort_land_number" class="form-control" value="{{$resort->land_number}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* House name:</span><br>
            </div>
            <input type="text" name="resort_name" class="form-control" value="{{$resort->name}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">* Owner:</span><br>
            </div>
            <select class="form-control" name="owner">
                @if($resort->owner_id == 0)
                    <option value="0" selected="selected">Not selected...</option>
                @endif
                @foreach($users as $user)
                    <option value="{{$user->id}}" @if($resort->owner_id == $user->id) selected="selected" @endif>{{$user->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Tax (%):</span><br>
            </div>
            <input type="number" name="tax" step="any" class="form-control" value="{{$resort->tax}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Comission (%):</span><br>
            </div>
            <input type="number" name="comission" step="any" class="form-control" value="{{$resort->comission}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Trashold (IDR):</span><br>
            </div>
            <input type="number" name="trashold" step="any" class="form-control" value="{{$resort->trashold}}">
        </div>
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Electric meter number:</span><br>
            </div>
            <input type="text" name="electric_m_number" class="form-control" value="{{$resort->electric_m_number}}">
        </div>
    </div>
    <!-- ; -->
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Cancel</button>
        @if(Auth::user()->hasPermissionTo('resort edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Save</button>
        @endif
    </div>
</form>

