@extends('frontend.layout.master')
@section('content')	
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Latest From our Blog</h2>
						<div class="single-blog-post">
							<h3>{{$blog->title}}</h3>
							<div class="post-meta">
								<ul>
									<li><i class="fa fa-user"></i> Mac Doe</li>
									<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
									<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
								</ul>
								<!-- <span>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star-half-o"></i>
								</span> -->
							</div>
							<a href="">
								<img src="{{asset('admin/uploads/'.$blog->image)}}" alt="">
							</a>
							<div>
								{!! $blog->content !!}
							</div>
							<div class="pager-area">
								<ul class="pager pull-right">
									@if($previous)
            							<li><a href="{{ route('member.bloglist', $previous->id) }}">Prev</a></li>
        							@endif

        							@if($next)
            							<li><a href="{{ route('member.bloglist', $next->id) }}">Next</a></li>
        							@endif
								</ul>
							</div>
						</div>
					</div><!--/blog-post-area-->

					<div class="rate" data-blog="{{ $blog->id }}" data-avg="{{round($avg)}}">
                		<div class="vote">
                    		<div class="star_1 ratings_stars"><input value="1" type="hidden"></div>
                    		<div class="star_2 ratings_stars"><input value="2" type="hidden"></div>
                    		<div class="star_3 ratings_stars"><input value="3" type="hidden"></div>
                    		<div class="star_4 ratings_stars"><input value="4" type="hidden"></div>
                    		<div class="star_5 ratings_stars"><input value="5" type="hidden"></div>
                    		<span class="rate-np">{{$avg}}</span>
                		</div> 
            		</div>


					<div class="socials-share">
						<a href=""><img src="{{asset('frontend/images/blog/socials.png')}}" alt=""></a>
					</div><!--/socials-share-->

					<!-- <div class="media commnets">
						<a class="pull-left" href="#">
							<img class="media-object" src="images/blog/man-one.jpg" alt="">
						</a>
						<div class="media-body">
							<h4 class="media-heading">Annie Davis</h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.  Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
							<div class="blog-socials">
								<ul>
									<li><a href=""><i class="fa fa-facebook"></i></a></li>
									<li><a href=""><i class="fa fa-twitter"></i></a></li>
									<li><a href=""><i class="fa fa-dribbble"></i></a></li>
									<li><a href=""><i class="fa fa-google-plus"></i></a></li>
								</ul>
								<a class="btn btn-primary" href="">Other Posts</a>
							</div>
						</div>
					</div> --><!--Comments-->
					<div class="response-area">
						<h2 class="countcomment">{{$countcomment}} RESPONSES</h2>
						<ul class="media-list">
								@foreach($comment as $row)
								@if($row->level==0)
									<li class="media">
										<a class="pull-left" href="#">
											<img class="media-object" src="{{asset('admin/uploads/'.$row->avatar)}}" alt="" style="width: 150px; height: 100px;">
										</a>
										<div class="media-body">
											<ul class="sinlge-post-meta">
												<li><i class="fa fa-user"></i>{{$row->name}}</li>
												<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
												<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
											</ul>
											<p>{{$row->comment}}</p>
											<a class="btn btn-primary reply-btn" href="" data-id="{{ $row->id }}" data-blog="{{$blog->id}}"><i class="fa fa-reply" ></i>Replay</a>
											<div class="reply-form-container"></div>
										</div>
									</li>
								@endif
								@foreach($comment as $replay)
									@if($row->id==$replay->level)
										<li class="media second-media">
											<a class="pull-left" href="#">
												<img class="media-object" src="{{asset('admin/uploads/'.$replay->avatar)}} " style="width: 150px; height: 100px;" alt="">
											</a>
											<div class="media-body">
											<ul class="sinlge-post-meta">
												<li><i class="fa fa-user"></i>{{$replay->name}}</li>
												<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
												<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
											</ul>
											<p>{{$replay->comment}}</p>
											<a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>
											</div>
										</li>
									@endif							
								@endforeach
								@endforeach
						</ul>		
					</div><!--/Response-area-->
					<div class="replay-box">
						<div class="row">
							<div class="col-sm-12">
								<h2>Leave a replay</h2>
								<div class="text-area">
									<div class="blank-arrow">
										<label>Your Name</label>
									</div>
									<span>*</span>
									<form class="commentForm" action="">
										@csrf
										<textarea class="message" name="message" rows="11"></textarea>
										<input type="hidden" name="blog_id" value="{{ $blog->id }}">
										<button type="submit" class="btn btn-primary">post comment</button>
									</form>
								</div>
							</div>
						</div>
					</div><!--/Repaly Box-->
				</div>	
			</div>
		</div>
	</section>
@endsection

@section("rate")
 <script>
        $(document).ready(function(){
            let avg=$('.rate').data('avg');
            if(avg>0){
                $('.ratings_stars').each(function(){
                    let value=$(this).find('input').val();
                    if(value<=avg){
                        $(this).addClass('ratings_over');
                    }
                })
            }
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            let checkLogin  = '{{Auth::Check()}}';
            $('.ratings_stars').click(function(e){
                e.preventDefault();
                if(checkLogin){
                    let rate=$(this).find('input').val();
                    let blogId=$('.rate').data('blog');
					let $star = $(this);
                    $.ajax({
                        type:'POST',
                        url:'{{url("/member/bloglist/rate")}}',
                        data:{
                            rate:rate,
                            user_id:'{{Auth::id()}}',
                            blog_id:blogId
                        },
                        success:function(res){
                            if(res.success){
								$('.rate-np').text(rate);
								$('.ratings_stars').removeClass('ratings_over');
                        		$star.prevAll().andSelf().addClass('ratings_over');
								$('.ratings_stars').off('click');

								console.log(res);
								alert(res.message);
							}
							else{
								console.log(res);
								alert(res.message);
							}
                        }
                    })
                }
                else{
                    alert("Vui lòng login để rate");
                }
            })
		})
</script>
@endsection

@section("cmt")
 <script>
        $(document).ready(function(){
			$.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            let checkLogin  = '{{Auth::Check()}}';

            $('.commentForm').on('submit',function(e){
                e.preventDefault();
                if(checkLogin){
                    $.ajax({
                        url: "{{ route('member.comment') }}",
                        method: "POST",
                        data: $(this).serialize(),
                        success: function(res){
                            if(res.success){
                                console.log(res);
                                $('.countcomment').text(res.countcomment+" RESPONSES");
                                let newComment=
                                `<li class="media">
									<a class="pull-left" href="#">
										<img class="media-object" src="{{asset('admin/uploads/${res.avatar}')}}" alt="" style="width: 150px; height: 100px;">
									</a>
									<div class="media-body">
										<ul class="sinlge-post-meta">
											<li><i class="fa fa-user"></i>${res.name}</li>
											<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
											<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
										</ul>
										<p>${res.comment}</p>
										<a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>
									</div>
								</li>
                                `
                                $('.media-list').prepend(newComment);
                                $('.message').val("");
                            }
                            else{
                                alert("Có lỗi xảy ra!");
                            }
                        }
                    })
                }
                else{
                    alert("Vui lòng login để comment");
                }
            })
            $('.reply-btn').click(function(e){
                e.preventDefault();
                if(checkLogin){
                    let commentId = $(this).data('id');
                    let blogId=$(this).data('blog');
                    let container = $(this).closest('.media-body').find('.reply-form-container');
                    if(container.find('form').length){
                        container.empty();
                        return;
                    }
                    let formHtml = `
                        <form class="replyForm">
                            @csrf
                            <input type="hidden" name="level" value="${commentId}">
                            <input type="hidden" name="blog_id" value="${blogId}">
                            <textarea name="message" rows="3" class="form-control mb-2 message" placeholder="Nhập phản hồi..."></textarea>
                            <button type="submit" class="btn btn-sm btn-success">Gửi phản hồi</button>
                        </form>
                        `;
                    container.html(formHtml);
                }
                else{
                    alert("Vui lòng login để comment");
                }
            })
            $(document).on('submit', '.replyForm', function(e){
                e.preventDefault();
                if(checkLogin){
                    let $form = $(this);
                    $.ajax({
                        url: "{{ route('member.commentlevel') }}",
                        method: "POST",
                        data: $(this).serialize(),
                        success: function(res){
                            if(res.success){
                                console.log(res);
                                $('.countcomment').text(res.countcomment+" RESPONSES");
                                let formHtml=
                                `<li class="media second-media">
											<a class="pull-left" href="#">
												<img class="media-object" src="{{asset('admin/uploads/${res.avatar}')}} " style="width: 150px; height: 100px;" alt="">
											</a>
											<div class="media-body">
											<ul class="sinlge-post-meta">
												<li><i class="fa fa-user"></i>${res.name}</li>
												<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
												<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
											</ul>
											<p>${res.comment}</p>
											<a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>
											</div>
								</li>
                                `
                                $form.closest('.media').after(formHtml);
                                $form.closest('.reply-form-container').empty();
                                $form.find('.message').val("");
                            }
                            else{
                                alert("Có lỗi xảy ra!");
                            }
                        }
                    })
                }
                else{
                    alert("Vui lòng login để comment");
                }
            });
        })
    </script>
@endsection