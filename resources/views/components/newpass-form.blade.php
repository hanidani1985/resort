<form method="POST" action="{{route('password.store')}}">
    @csrf
    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{$data->route('token')}}">

    <div class="form-group">
        <input type="text" name="email" class="form-control text-center" placeholder="Email Address" value="{{old('email', $data->email)}}">
    </div>
    <div class="form-group">
        <input type="password" name="password" class="form-control text-center" placeholder="New password">
    </div>
    <div class="form-group">
        <input type="password" name="password_confirmation" class="form-control text-center" placeholder="Password retype">
    </div>
    <button type="submit" class="btn btn-success btn-block">Set new password</button>
</form>




