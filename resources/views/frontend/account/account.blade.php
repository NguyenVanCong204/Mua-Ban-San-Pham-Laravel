@extends('frontend.layout.master')
@section('content')	
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Update user</h2>
						 <div class="signup-form"><!--sign up form-->
						<h2>New User Signup!</h2>
						@if(session('success'))
                            <script>
                            alert("{{ session('success') }}");
                            </script>
                        @endif
						@foreach($errors->all() as $error)
                            <li>{{$error}}</li>
                        @endforeach
						<form enctype="multipart/form-data" method="POST">
							@csrf
							<input type="text" placeholder="Full Name" name="name" value="{{$user->name}}"/>
							<input type="email" placeholder="Email Address" name="email" value="{{$user->email}}" readonly/>
							<input type="password" placeholder="Password" name="password"/>
							<input type="text" placeholder="Phone" name="phone" value="{{$user->phone}}"/>
							<select name="country" value="{{$user->id_country}}"> 
								<option value="">Chọn Country</option>
								@foreach($country as $row)
									<option value="{{$row->id}}"  {{ $row->id == $user->id_country ? 'selected' : '' }} >
										{{$row->name}}
									</option>
								@endforeach
							</select>
							<input type="text" placeholder="Address" name="address" value="{{$user->address}}"/>
							<label>Avatar</label>
							<input type="file" name="avatar"/>
							<button type="submit" class="btn btn-default">Signup</button>
						</form>
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection