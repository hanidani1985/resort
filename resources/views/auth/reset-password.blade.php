<x-login-layout>
    <div class="login">
        <!-- Login -->
        <div class="login__block active" id="l-login">
            <img src="{{asset('admin/resources/img/ox_rm_logo.png')}}" class="img-fluid p-3">
            <div class="login__block__header">
                Set your new password!
            </div>
            <div class="login__block__body">
                @if(count($errors) > 0)
                    <div class="alert alert-danger fade show text-left">
                        Ooops! Something wrent wrong...<br>
                        @foreach($errors->all() as $error)
                            - {{$error}} <br>
                        @endforeach
                    </div>
                @endif
                <x-newpass-form :data=$request />
            </div>
        </div>
    </div>
</x-login-layout>
