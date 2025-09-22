@extends('frontend.layout.master')
@section('content')
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-9">
					<div class="table-responsive cart_info">
						<table class="table table-condensed">
							<thead>
								<tr class="cart_menu">
									<th class="image">Id</th>
									<th class="description">Name</th>
									<th class="price">Image</th>
									<th class="total">Price</th>
									<th class="total">Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach($products as $row)
									<tr>
										<td class="cart_price">
											<p>{{$row->id}}</p>
										</td>
										<td class="cart_description">
											<h4>{{$row->name}}</h4>
										</td>
										<td >
											@if(!empty($row->getArrImage))
        										<img src="{{ asset('frontend/uploads/'.$row->getArrImage[0]) }}" alt="">
											@endif
										</td>
									
										<td class="cart_price">
											<p>${{$row->price}}</p>
										</td>
									
										<td class="cart_total">
											<div class="action">
												<a href="{{route('member.updateproduct',$row->id)}}">edit</a>
												<form action="{{route('member.deleteproduct',$row->id)}}" method="POST">
													@csrf
													@method('DELETE')
													<button type="submit" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">delete</button>
												</form>
											</div>
										</td>
									
									</tr>
								@endforeach
							</tbody>
						</table>
						<a class="add_product" href="{{route('member.addproduct')}}">Add Product</a>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection
	