@extends('frontend.layouts.app')
@section('content')
<div className="col-sm-4 col-sm-offset-1">
        <div className="login-form">
            <h2>Login to your account</h2>
            <form action="#" method="POST">
            @csrf
            <input type="email" placeholder="Email Address" name="email" style="padding: 10px; margin-bottom: 10px; width: 50%;"/>
            @error('email')
            <div style="color:red">{{ $message }}</div>
            @enderror
            <br>
            <input type="password" placeholder="Password" name="password" style="padding: 10px; margin-bottom: 10px; width: 50%;" />
            @error('password')
            <div style="color:red">{{ $message }}</div>
            @enderror
            <br>
            <span>
              <input type="checkbox" className="checkbox" name="remember_me"/> 
              Keep me signed in
            </span>
            <br>
            <button type="submit" className="btn btn-default">Login</button>
          </form>
        </div>
      </div>
@endsection