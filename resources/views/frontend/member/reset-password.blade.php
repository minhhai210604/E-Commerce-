@extends('frontend.layouts.app')
@section('content')
<div className="col-sm-4 col-sm-offset-1">
        <div className="Reset-password-form">
            <h2>Reset Password</h2>
            <form action="#" method="POST">
            @csrf
            <input type="password" placeholder="Mật khẩu mới" name="password" style="padding: 10px; margin-bottom: 10px; width: 50%;"/>
            @error('email')
            <div style="color:red">{{ $message }}</div>
            @enderror
            <br>
            <input type="password" placeholder="Nhập lại mật khẩu mới" name="password-again" style="padding: 10px; margin-bottom: 10px; width: 50%;" />
            @error('password')
            <div style="color:red">{{ $message }}</div>
            @enderror
            <br>
            <button type="submit" className="btn btn-default">Submit</button>
          </form>
        </div>
      </div>
@endsection