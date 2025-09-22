@extends('frontend.layout.master')
@section('content')
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
@if(session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif
	<section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#">Home</a></li>
				  <li class="active">Check out</li>
				</ol>
			</div><!--/breadcrums-->

			<div class="step-one">
				<h2 class="heading">Step1</h2>
			</div>
			<div class="checkout-options">
				<h3>New User</h3>
				<p>Checkout options</p>
				<ul class="nav">
					<li>
						<label><input type="checkbox"> Register Account</label>
					</li>
					<li>
						<label><input type="checkbox"> Guest Checkout</label>
					</li>
					<li>
						<a href=""><i class="fa fa-times"></i>Cancel</a>
					</li>
				</ul>
			</div><!--/checkout-options-->

			<div class="register-req">
				<p>Please use Register And Checkout to easily get access to your order history, or use Checkout as Guest</p>
			</div><!--/register-req-->

			<div class="shopper-informations">
				<div class="row">
					<div class="col-sm-3">
						<div class="shopper-info">
							<p>Shopper Information</p>
							<form>
								<input type="text" placeholder="Display Name">
								<input type="text" placeholder="User Name">
								<input type="password" placeholder="Password">
								<input type="password" placeholder="Confirm password">
							</form>
							<a class="btn btn-primary" href="">Get Quotes</a>
							<a class="btn btn-primary" href="">Continue</a>
						</div>
					</div>
					<div class="col-sm-5 clearfix">
						<div class="bill-to">
							<p>Bill To</p>
							<div class="form-one">
								<form>
									<input type="text" placeholder="Company Name">
									<input type="text" placeholder="Email*">
									<input type="text" placeholder="Title">
									<input type="text" placeholder="First Name *">
									<input type="text" placeholder="Middle Name">
									<input type="text" placeholder="Last Name *">
									<input type="text" placeholder="Address 1 *">
									<input type="text" placeholder="Address 2">
								</form>
							</div>
							<div class="form-two">
								<form>
									<input type="text" placeholder="Zip / Postal Code *">
									<select>
										<option>-- Country --</option>
										<option>United States</option>
										<option>Bangladesh</option>
										<option>UK</option>
										<option>India</option>
										<option>Pakistan</option>
										<option>Ucrane</option>
										<option>Canada</option>
										<option>Dubai</option>
									</select>
									<select>
										<option>-- State / Province / Region --</option>
										<option>United States</option>
										<option>Bangladesh</option>
										<option>UK</option>
										<option>India</option>
										<option>Pakistan</option>
										<option>Ucrane</option>
										<option>Canada</option>
										<option>Dubai</option>
									</select>
									<input type="password" placeholder="Confirm password">
									<input type="text" placeholder="Phone *">
									<input type="text" placeholder="Mobile Phone">
									<input type="text" placeholder="Fax">
								</form>
							</div>
						</div>
					</div>
					<div class="col-sm-4">
						<div class="order-message">
							<p>Shipping Order</p>
							<textarea name="message"  placeholder="Notes about your order, Special Notes for Delivery" rows="16"></textarea>
							<label><input type="checkbox"> Shipping to bill address</label>
						</div>	
					</div>					
				</div>
			</div>
			<div class="review-payment">
				<h2>Review & Payment</h2>
			</div>

			<div class="table-responsive cart_info">
				<table class="table-cart table-condensed">
					<thead>
						<tr class="cart_menu">
							<td class="image">Item</td>
							<td class="description">Description</td>
							<td class="price">Price</td>
							<td class="quantity">Quantity</td>
							<td class="total">Total</td>
							<td></td>
						</tr>
					</thead>
					<tbody>
						@foreach($carts as $row)
						<tr>
							@if(!empty($row['img']))
							<td class="cart_product">
								<a href=""><img src="{{asset('frontend/uploads/'.$row['img'][0])}}" alt="" style="width: 100px; height: 100px;"></a>
							</td>
							@endif
							<td class="cart_description">
								<h4><a href="">{{$row['name']}}</a></h4>
								<p>Web ID: {{$row['id']}}</p>
							</td>
							<td class="cart_price">
								<p>${{$row['price']}}</p>
							</td>
							<td class="cart_quantity">
								<div class="cart_quantity_button">
									<a class="cart_quantity_up" href="" data-id="{{$row['id']}}"> + </a>
									<input class="cart_quantity_input" type="text" name="quantity" value="{{$row['qty']}}" autocomplete="off" size="2">
									<a class="cart_quantity_down" href="" data-id="{{$row['id']}}"> - </a>
								</div>
							</td>
							<td class="cart_total">
								<p class="cart_total_price">${{$row['qty']*$row['price']}}</p>
							</td>
							<td class="cart_delete">
								<a class="cart_quantity_delete" href=""><i class="fa fa-times"></i></a>
							</td>
						</tr>
						@endforeach
						@php
								$totalAll = 0;
							@endphp
							@foreach($carts as $row)
								@php
									$total=$row['qty']*$row['price'];
									$totalAll += $total;
								@endphp
							@endforeach
						<tr>
							<td colspan="4">&nbsp;</td>
							<td colspan="2">
								<table class="table table-condensed total-result">
									<tr>
										<td>Cart Sub Total</td>
										<td class="total">${{$totalAll}}</td>
									</tr>
									<tr>
										<td>Exo Tax</td>
										<td>$2</td>
									</tr>
									<tr class="shipping-cost">
										<td>Shipping Cost</td>
										<td>Free</td>										
									</tr>
									<tr>
										<td>Total</td>
										<td><span class="totalAll">${{$totalAll+2}}</span></td>
									</tr>
								</table>
							</td>
						</tr>
					</tbody>
				</table>
				@if(Auth::check())
    				<form action="{{route('member.order')}}" method="POST">
        				@csrf
        				<button type="submit" class="btn btn-primary Order">Đặt hàng</button>
    				</form>
				@else
    				<div id="quick-register">
        				<h3>Đăng ký nhanh để hoàn tất đơn hàng</h3>
        				<form id="quickRegisterForm" action="{{route('member.registerandorder')}}" method="POST" enctype="multipart/form-data">
							@if($errors->any())
                            	<div class="alter alter-danger">
                                	<ul>
                                	@foreach($errors->all() as $error)
                                    	<li>{{$error}}</li>
                                	@endforeach
                                	</ul>
                            	</div>
                        	@endif
            				@csrf
            				<input type="text" name="name" placeholder="Họ tên" >
            				<input type="email" name="email" placeholder="Email" >
            				<input type="password" name="password" placeholder="Mật khẩu" >
							<input type="text" name="phone" placeholder="Phone" >
							<input type="text" name="address" placeholder="Address" >
							<select name="id_country" class="order-country">
								<option value="">Chọn country</option>
								@foreach($country as $row)
									<option value="{{$row->id	}}">{{$row->name}}</option>
								@endforeach
							</select>
							<input type="file" name="avatar"  >
            				<button type="submit" class="btn btn-success register_order">Đăng ký & Đặt hàng</button>
        				</form>
    				</div>
				@endif
			</div>
			<div class="payment-options">
					<span>
						<label><input type="checkbox"> Direct Bank Transfer</label>
					</span>
					<span>
						<label><input type="checkbox"> Check Payment</label>
					</span>
					<span>
						<label><input type="checkbox"> Paypal</label>
					</span>
				</div>
		</div>
	</section> <!--/#cart_items-->
@endsection
@section('quaty_cart')
	<script>
		$(document).ready(function(){
			$.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
			$('.cart_quantity_up').click(function(e){
				e.preventDefault();
				let productId=$(this).data('id');
				let cart=$(this);
				$.ajax({
					url:"{{route('member.upqualty')}}",
					method:"POST",
					dataType: "json",
					data:{id:productId},
					success: function(response){
                		if(response.success){
							alert('Đã tăng');
							cart.closest('.cart_quantity_button').find('.cart_quantity_input').val(response.qty);
							cart.closest('tr').find('.cart_total_price').text('$'+response.total)
							$('.total').text('$'+response.totalAll);
							$('.totalAll').text('$'+parseInt(response.totalAll+2));
						}
						else{
							alert('Có lỗi xảy ra');
						}
            		},
					error: function(xhr){
        				alert('Lỗi hệ thống, vui lòng thử lại');
    				}
				})
			})
			$('.cart_quantity_down').click(function(e){
				e.preventDefault();
				let productId=$(this).data('id');
				let cart=$(this);
				$.ajax({
					url:"{{route('member.downqualty')}}",
					method:"POST",
					dataType: "json",
					data:{id:productId},
					success: function(response){
                		if(response.success){
							alert('Đã Giảm');
							cart.closest('.cart_quantity_button').find('.cart_quantity_input').val(response.qty);
							cart.closest('tr').find('.cart_total_price').text('$'+response.total);
							$('.total').text('$'+response.totalAll);
							$('.totalAll').text('$'+response.totalAll+2);
						}
						else{
							alert('Có lỗi xảy ra');
						}
            		},
					error: function(xhr){
        				alert('Lỗi hệ thống, vui lòng thử lại');
    				}
				})
			})
			
		})
	</script>
@endsection