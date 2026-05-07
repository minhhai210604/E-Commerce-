@extends('frontend.layouts.app')
@section('content')
	<section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#">Home</a></li>
				  <li class="active">Shopping Cart</li>
				</ol>
			</div>
			<div class="table-responsive cart_info">
				<table class="table table-condensed">
					<thead>
						<tr class="cart_menu">
							<td class="image">Item</td>
							<td class="description"></td>
							<td class="price">Price</td>
							<td class="quantity">Quantity</td>
							<td class="total">Total</td>
							<td></td>
						</tr>
					</thead>
					<tbody>
                        @foreach($cart as $item)
						<tr data-id="{{$item->id}}">
                            @php
							$images=json_decode($item->images, true);
							@endphp
							<td class="cart_product">
								<a href=""><img src="{{asset('upload/product/'.$images[0])}}" alt="" style="width: 100px"></a>
							</td>
							<td class="cart_description">
								<h4><a href="">{{$item->name}}</a></h4>
								<p>Web ID: {{$item->id}}</p>
							</td>
							<td class="cart_price">
								<p>${{$item->price}}</p>
							</td>
                            @php
                            $total=$item->qty * $item->price;
                            @endphp
							<td class="cart_quantity">
								<div class="cart_quantity_button">
									<a class="cart_quantity_up" data-id="{{$item->id}}" data-action="plus" href=""> + </a>
									<input class="cart_quantity_input" type="text" name="quantity" value="{{$item->qty}}" autocomplete="off" size="2">
									<a class="cart_quantity_down" data-id="{{$item->id}}" data-action="minus" href=""> - </a>
								</div>
							</td>
							<td class="cart_total">
								<p class="cart_total_price">${{$total}}</p>
							</td>
							<td class="cart_delete">
								<a class="cart_quantity_delete" data-id="{{$item->id}}" data-action="delete" href=""><i class="fa fa-times"></i></a>
							</td>
						</tr>
                        @endforeach
					</tbody>
				</table>
			</div>
		</div>
	</section> <!--/#cart_items-->

	<section id="do_action">
		<div class="container">
			<div class="heading">
				<h3>What would you like to do next?</h3>
				<p>Choose if you have a discount code or reward points you want to use or would like to estimate your delivery cost.</p>
			</div>
			<div class="row">
				<div class="col-sm-6">
					<div class="chose_area">
						<ul class="user_option">
							<li>
								<input type="checkbox">
								<label>Use Coupon Code</label>
							</li>
							<li>
								<input type="checkbox">
								<label>Use Gift Voucher</label>
							</li>
							<li>
								<input type="checkbox">
								<label>Estimate Shipping & Taxes</label>
							</li>
						</ul>
						<ul class="user_info">
							<li class="single_field">
								<label>Country:</label>
								<select>
									<option>United States</option>
									<option>Bangladesh</option>
									<option>UK</option>
									<option>India</option>
									<option>Pakistan</option>
									<option>Ucrane</option>
									<option>Canada</option>
									<option>Dubai</option>
								</select>
								
							</li>
							<li class="single_field">
								<label>Region / State:</label>
								<select>
									<option>Select</option>
									<option>Dhaka</option>
									<option>London</option>
									<option>Dillih</option>
									<option>Lahore</option>
									<option>Alaska</option>
									<option>Canada</option>
									<option>Dubai</option>
								</select>
							
							</li>
							<li class="single_field zip-field">
								<label>Zip Code:</label>
								<input type="text">
							</li>
						</ul>
						<a class="btn btn-default update" href="">Get Quotes</a>
						<a class="btn btn-default check_out" href="">Continue</a>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="total_area">
						<ul>
							<li>Cart Sub Total <span id="cart_sub_total">$59</span></li>
							<li>Eco Tax <span>$2</span></li>
							<li>Shipping Cost <span>Free</span></li>
							<li>Total <span id="cart_total">$61</span></li>
						</ul>
							<a class="btn btn-default update" href="">Update</a>
							<a href="{{url('frontend/checkout')}}" class="btn btn-default check_out" href="">Check Out</a>
					</div>
				</div>
			</div>
		</div>
	</section><!--/#do_action-->
@endsection
@section('js')
<script>
    document.querySelectorAll(".cart_quantity_up").forEach(function(btn){
		btn.addEventListener("click",updateCart);
	});
	document.querySelectorAll(".cart_quantity_down").forEach(function(btn){
		btn.addEventListener("click",updateCart);
	});
	document.querySelectorAll(".cart_quantity_delete").forEach(function(btn){
		btn.addEventListener("click",updateCart);
	});

    async function updateCart(e){
        e.preventDefault();
        const id=this.dataset.id;
        const action=this.dataset.action;
        const row=this.closest("tr");

        $.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		})
		$.ajax({
			url: "{{route('updateCart')}}",
			type: "POST",
			data: {id: id,action: action},
			success: function(data){
				console.log(data);
				if(data.status){
					$("#cart").text(data.totalQty);
				}
                if(action=="delete"){
                    row.remove();
                }else{
                    row.querySelector(".cart_quantity_input").value=data.qty;
                    row.querySelector(".cart_total_price").innerText="$"+data.total;
                }
                document.querySelector("#cart_sub_total").innerText="$"+data.sumAll;
                document.querySelector("#cart_total").innerText="$"+data.sumTotal;
			}

		})
    }
</script>
@endsection