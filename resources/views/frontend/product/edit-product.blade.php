@extends('frontend.layout.master')
@section('content')
	<section>
		<div class="container">
			<div class="row">
				
				<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Update Product</h2>
						 <div class="signup-form"><!--sign up form-->
						<h2>Update Product!</h2>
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
							<input type="text" placeholder="Name" name="name" value="{{$product->name}}"/>
							<input type="text" placeholder="Price" name="price" value="{{$product->price}}"/>
							<select name="category">
								<option value="">Chọn Category</option>
								@foreach($category as $row)
									<option value="{{$row->id}}" {{$row->id == $product->category_id ? 'selected' : ''}}>
                                        {{$row->name}}
                                    </option>
								@endforeach
							</select>
							<select name="brand">
								<option value="">Chọn Brand</option>
								@foreach($brand as $row)
									<option value="{{$row->id}}" {{ $row->id == $product->brand_id ? 'selected' : '' }}>
                                        {{$row->name}}
                                    </option>
								@endforeach
							</select>
							<select class="status" name="status">
								<option value="0" {{ $product->status==0 ? 'selected' : '' }}>
                                    New
                                </option>
								<option value="1" {{ $product->status==1 ? 'selected' : '' }}>
                                    Sale
                                </option>
							</select>
							<input type="text" placeholder="0%" class="discount" name="sale" value="{{$product->sale}}"/>
							<input type="text" placeholder="Company profile" name="company" value="{{$product->company}}"/>
							<input type="file" multiple name="avatar[]"/>
                            <div style="display: flex;">
                            @if(!empty($getArrImage))
                                @for($i=0;$i< count($getArrImage) ;$i++)                                
                                        <div style="display: flex;flex-direction: column;;align-items: center;">
                                            <img style="width: 100px; height: 100px; margin:5px 10px;" src="{{ asset('frontend/uploads/'.$getArrImage[$i]) }}" alt="">
                                            <input style=" width: 18px; height: 18px;" type="checkbox" name="dataImgDelete[]" value="{{ $getArrImage[$i] }}">
                                        </div>
                                @endfor
                            @endif
                            </div>
							<button type="submit" class="btn btn-default">Update Product</button>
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
			$('.status').on('change',function(){
				if($(this).val()==1){
					$('.discount').show();
				}
				else{
					$('.discount').hide();
				}
			})
            $('.status').trigger('change');
		})
	</script>
@endsection
