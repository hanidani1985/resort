<p class="mb-5">Please enter your registered email address!</p>
<form method="POST" action="{{route('password.email')}}">
    @csrf
    <div class="form-group">
        <input type="text" name="email" class="form-control text-center" placeholder="Email Address">
    </div>
    <button type="submit" class="btn btn-success btn-block mb-4">Reset password</button>
</form>
<a class="text-light" data-sa-action="login-switch" data-sa-target="#l-login" href="">Back to sign in</a>