@extends('frontend.layout.master')
@section('content')
	<section>
		<div class="container">
			<div class="row">
				
				<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Add Product</h2>
						 <div class="signup-form"><!--sign up form-->
						<h2>New Product!</h2>
						<form method="POST" enctype="multipart/form-data">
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
							<input type="text" placeholder="Name" name="name"/>
							<input type="text" placeholder="Price" name="price"/>
							<select name="category_id">
								<option value="">Chọn Category</option>
								@foreach($category as $row)
									<option value="{{$row->id}}">{{$row->name}}</option>
								@endforeach
							</select>
							<select name="brand_id">
								<option value="">Chọn Brand</option>
								@foreach($brand as $row)
									<option value="{{$row->id}}">{{$row->name}}</option>
								@endforeach
							</select>
							<select class="status" name="status">
								<option value="0">New</option>
								<option value="1">Sale</option>
							</select>
							<input type="text" placeholder="0%" class="discount" name="sale"/>
							<input type="text" placeholder="Company profile" name="company"/>
							<input type="file" multiple name="avatar[]"/>
							<button type="submit" class="btn btn-default">Add Product</button>
						</form>
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection
	
@section("sale")
	<script>
		$(document).ready(function(){
			$('.discount').hide();
			$('.status').on('change',function(){
				if($(this).val()==1){
					$('.discount').show();
				}
				else{
					$('.discount').hide();
				}
			})
		})
	</script>
@endsection