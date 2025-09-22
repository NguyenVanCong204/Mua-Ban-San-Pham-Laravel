@extends('frontend.layout.master')
@section('content')
<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Latest From our Blog</h2>
						@foreach($blog as $row)
							<div class="single-blog-post">
								<h3>{{$row->title}}</h3>
								<div class="post-meta">
									<ul>
										<li><i class="fa fa-user"></i> Mac Doe</li>
										<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
									<span>
										<i class="fa fa-star"></i>
										<i class="fa fa-star"></i>
										<i class="fa fa-star"></i>
										<i class="fa fa-star"></i>
										<i class="fa fa-star-half-o"></i>
									</span>
								</div>
								<a href="">
								<img src="{{asset('admin/uploads/'.$row->image)}}" alt="">
								</a>
								<p>{{$row->description}}</p>
									<a  class="btn btn-primary" href="/member/bloglist/{{$row->id}}">Read More</a>
							</div>
						@endforeach
						<div class="pagination-area">
							{!! $blog->links('pagination::bootstrap-4') !!}
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection
	