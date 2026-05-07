@extends('frontend.layouts.app')
@section('content')
					<div class="features_items"><!--features_items-->
						<h2 class="title text-center">Features Items</h2>
                        <div class="col-sm-12 search-container">
                            <form method="POST" action="{{ route('frontend.search-advance') }}">
                                @csrf
                                <div class="search-group">
                                    <input type="text" name="name" placeholder="name">
                                </div>
                                <div class="search-group">
                                    <select name="price" id="price">
                                        <option value="">Vui long chon</option>
                                        <option value="0-100"> < 100</option>
                                        <option value="100-300">100 - 300</option>
                                    </select>
                                </div>
                                <div class="search-group">
                                    <select name="category">
                                        <option value="">Category</option>
                                        @foreach($categories as $cate)
                                        <option value="{{$cate['id']}}">{{$cate['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="search-group">
                                    <select name="brand">
                                        <option value="">Brand</option>
                                        @foreach($brand as $bra)
                                        <option value="{{$bra['id']}}">{{$bra['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="search-group">
                                    <select name="is_sale" id="is_sale">
                                        <option value="">Status</option>
                                        <option value="0">New</option>
                                        <option value="1">sale</option>
                                    </select> 
                                </div>
                                <button type="submit" class="btn btn-primary">Search</button>
                            </form>
						</div>
                        @foreach($product as $item)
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