<form method="POST" action="{{route('login')}}">
    @csrf
    <div class="form-group">
        <input type="text" name="email" class="form-control text-center" placeholder="Email Address">
    </div>
    <div class="form-group">
        <input type="password" name="password"class="form-control text-center" placeholder="Password">
    </div>
    <div class="custom-control custom-checkbox mb-4 text-left">
        <input type="checkbox" name="remember" class="custom-control-input" id="customCheck1" >
        <label class="custom-control-label" for="customCheck1">Remember me!</label>
    </div>
    <button type="submit" class="btn btn-success mt-2 btn-block mb-4">Sign in</button>
</form>
<a class="text-light" data-sa-action="login-switch" data-sa-target="#l-forget-password" href="">Forgot your password?</a>