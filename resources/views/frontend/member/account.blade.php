@extends('frontend.layouts.app')
@section('content')
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<div class="left-sidebar">
						<h2>Account</h2>
						<div class="panel-group category-products" id="accordian"><!--category-productsr-->
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="{{url('frontend/account/update')}}">account</a></h4>
								</div>
							</div>
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="{{url('frontend/account/my-product')}}">My product</a></h4>
								</div>
							</div>
							
						</div><!--/category-products-->
					
					</div>
				</div>
				<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Update user</h2>
						 <div class="signup-form"><!--sign up form-->
						<h2>New User Signup!</h2>
						<form action="#" method="POST" enctype="multipart/form-data">
                            @csrf
							<input type="text" placeholder="Name" name="name" value="{{$user->name}}"/>
							<input type="email" placeholder="Email Address" name="email" value="{{$user->email}}"/>
							<input type="password" placeholder="Password" name="password"/>
							<input type="text" placeholder="Address" name="address" value="{{$user->address}}"/>
                            <select name="id_country">
                                <option value="">--select country--</option>
                                @foreach($countries as $value)
                                <option value="{{ $value->id }}"
                                {{ $value->id == $user->id_country ? 'selected' : '' }}>
                                {{ $value->name }}
                                </option>
                                @endforeach
                            </select>  
							<input type="text" placeholder="phone" name="phone" value="{{$user->phone}}"/>
                            <input type="file" name="avatar">
							<button type="submit" class="btn btn-default">Update</button>
						</form>
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection