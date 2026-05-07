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
					<div class="table-responsive cart_info">
						<table class="table table-condensed">
							<thead style="background-color: orange">
								<tr class="cart_menu">
									<td class="image">id</td>
									<td class="image">image</td>
									<td class="description">name</td>
									<td class="price">price</td>
									
									<td class="total">action</td>
									
								</tr>
							</thead>
							<tbody>
								@foreach($data as $item)
								<tr>
                                    <td class="cart_id">
										<p>{{$item->id}}</p>
									</td>
									@php
									$images=json_decode($item->images, true);
									@endphp
									<td class="cart_product">
										<a href=""><img src="{{asset('upload/product/'.$images[0])}}" width="80" alt=""></a>
									</td>
									<td class="cart_description">
										<h4><a href="">{{$item->detail}}</a></h4>
										
									</td>
									<td class="cart_price">
										<p>{{$item->price}}</p>
									</td>
									
									<td class="cart_total">
										<a href="{{url('frontend/account/edit-product/'.$item->id)}}">edit</a>
										<a href="{{url('frontend/account/delete-product/'.$item->id)}}">delete</a>
									</td>
									
								</tr>
								@endforeach
							</tbody>
						</table>
                        <div style="text-align: right;">
                            <a href="{{url('frontend/account/add-product')}}" style="background-color: orange;padding: 10px;color: #fff;">Add Product</a>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection