<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section id="cart_items">
		<div class="container">
			<div class="review-payment">
				<h2>Review & Payment</h2>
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
						</tr>
					</thead>
					<tbody>
                        @foreach($cart as $item)
						<tr>
                            @php
                            $images=json_decode($item->images,true)
                            @endphp
							<td class="cart_product">
								<a href=""><img src="{{asset('upload/product/'.$images[0])}}" alt="" style="width: 100px"></a>
							</td>
							<td class="cart_description">
								<h4><a href="">{{$item['name']}}</a></h4>
								<p>{{$item['id']}}</p>
							</td>
							<td class="cart_price">
								<p>${{$item['price']}}</p>
							</td>
                            @php
                            $total=$item['price'] *$item['qty'];
                            @endphp
							<td class="cart_quantity">
								<div class="cart_quantity_button">
									<input class="cart_quantity_input" type="text" name="quantity" value="{{$item['qty']}}" autocomplete="off" size="2">
								</div>
							</td>
							<td class="cart_total">
								<p class="cart_total_price">${{$total}}</p>
							</td>
						</tr>
                        @endforeach
						<tr>
							<td colspan="4">&nbsp;</td>
							<td colspan="2">
								<table class="table table-condensed total-result">
									<tr>
										<td>Cart Sub Total</td>
										<td>${{$sumAll}}</td>
									</tr>
									<tr>
										<td>Exo Tax</td>
										<td>${{$ecoTax}}</td>
									</tr>
									<tr class="shipping-cost">
										<td>Shipping Cost</td>
										<td>Free</td>										
									</tr>
									<tr>
										<td>Total</td>
										<td><span>${{$sumTotal}}</span></td>
									</tr>
								</table>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
	</section> <!--/#cart_items-->
</body>
</html>