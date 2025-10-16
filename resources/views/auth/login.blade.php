<x-login-layout>
    <div class="login">
        <!-- Login -->
        <div class="login__block active" id="l-login">
            <img src="{{asset('admin/resources/img/ox_rm_logo.png')}}" class="img-fluid p-3">
            <div class="login__block__header">
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />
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
                <x-login-form />
            </div>
        </div>

        <!-- Forgot Password -->
        <div class="login__block" id="l-forget-password">
            <div class="login__block__header">
                <i class="zwicon-user-circle"></i>
                Forgot Password?
            </div>
            <div class="login__block__body">
                <x-passwordreset-form />
            </div>
        </div>
    </div>
</x-login-layout>
