@extends('frontend.layouts.app')
@section('content')
<div class="features_items"><!--features_items-->
						<h2 class="title text-center">Features Items</h2>
                        @foreach($data as $item)
						<div class="col-sm-4">
							<div class="product-image-wrapper" id="{{$item->id}}">
								<div class="single-products">
										<div class="productinfo text-center">
                                            @php
                                            $images=json_decode($item->images, true);
                                            @endphp
											<img src="{{asset('upload/product/'.$images[0])}}" alt="" />
											<h2>${{$item->price}}</h2>
											<p>{{$item->name}}</p>
											<a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
										</div>
										<div class="product-overlay">
											<div class="overlay-content">
												<h2>${{$item->price}}</h2>
												<p>{{$item->name}}</p>
												<a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
											</div>
										</div>
								</div>
								<div class="choose">
									<ul class="nav nav-pills nav-justified">
										<li><a href="#"><i class="fa fa-plus-square"></i>Add to wishlist</a></li>
										<li><a href="{{url('frontend/product-detail/'.$item->id)}}"><i class="fa fa-plus-square"></i>Add to compare</a></li>
									</ul>
								</div>
							</div>
						</div>		
                        @endforeach
					</div><!--features_items-->
@endsection