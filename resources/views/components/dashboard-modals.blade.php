{{-- Delete Modal --}}
<div class="modal fade" id="delete-center-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" id="delete-content">
        </div>
    </div>
</div>

{{-- Quick Edit Modal --}}
<div class="modal fade" id="quick-center-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" id="quick-content">
        </div>
    </div>
</div>

{{-- Error Modal --}}
@if(count($errors) > 0)
    <div class="modal fade" id="alert-center-modal" tabindex="-1" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="zwicon-exclamation-triangle" style="font-size: 2rem"></i> Ooops! Operation failed...
                    </h5>
                </div>
                <div class="modal-body">
                    @foreach($errors->all() as $error)
                        - {{$error}} <br>
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-theme" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- Success Modal --}}
@if(session('status') != null)
    <div class="modal fade" id="success-center-modal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">
                        <i class="zwicon-checkmark-circle" style="font-size: 2rem"></i> Great job!
                    </h5>
                </div>
                <div class="modal-body">
                    {{session('status')}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-theme" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
@endif