@extends('frontend.layouts.app')
@section('content')
<div className="col-sm-4 col-sm-offset-1">
        <div className="forget-password-form">
            <h2>Forget Password</h2>
            <form action="#" method="POST">
            @csrf
            <input type="email" placeholder="Email Address" name="email" style="padding: 10px; margin-bottom: 10px; width: 50%;"/>
            @error('email')
            <div style="color:red">{{ $message }}</div>
            @enderror
            <br>
            <button type="submit" className="btn btn-default">Send Email</button>
          </form>
        </div>
      </div>
@endsection