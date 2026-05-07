@extends('frontend.layouts.app')
@section('content')
					<div class="blog-post-area">
						<h2 class="title text-center">Latest From our Blog</h2>
						<div class="single-blog-post">
							<h3>{{$data['title']}}</h3>
							<div class="post-meta">
								<ul>
									<li><i class="fa fa-user"></i> Mac Doe</li>
									<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
									<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
								</ul>
								<div class="rate">
									<div class="vote">
										<div class="star_1 ratings_stars {{$rate>=1 ? 'ratings_over':''}}"><input value="1" type="hidden"></div>
									    <div class="star_2 ratings_stars {{$rate>=2 ? 'ratings_over':''}}"><input value="2" type="hidden"></div>
									    <div class="star_3 ratings_stars {{$rate>=3 ? 'ratings_over':''}}"><input value="3" type="hidden"></div>
									    <div class="star_4 ratings_stars {{$rate>=4 ? 'ratings_over':''}}"><input value="4" type="hidden"></div>
									    <div class="star_5 ratings_stars {{$rate>=5 ? 'ratings_over':''}}"><input value="5" type="hidden"></div>
										<span class="rate-np">{{$tbc_rate}}</span>
									</div> 
								</div>
							</div>
							<a href="">
								<img src="{{ asset('upload/blog/'.$data['image']) }}" alt="" style="width: 500px;heght: 300px">
							</a>
							<p>{{$data['content']}}</p> 
							<div class="pager-area">
								<ul class="pager pull-right">
									@if($prev)
									<li><a href="{{route('frontend.blog-detail',$prev->id)}}">Pre</a></li>
									@endif
									@if($next)
									<li><a href="{{route('frontend.blog-detail',$next->id)}}">Next</a></li>
									@endif
								</ul>
							</div>
						</div>
					</div>

					<div class="rating-area">
						<div class="rate">
							<div class="rate-this">Rate this item:</div>
							<div class="vote">
								<div class="star_1 ratings_stars {{$user_rate>=1 ? 'ratings_over' : ''}}" data-id="{{$data['id']}}"><input value="1" type="hidden"></div>
								<div class="star_2 ratings_stars {{$user_rate>=2 ? 'ratings_over' : ''}}" data-id="{{$data['id']}}"><input value="2" type="hidden"></div>
								<div class="star_3 ratings_stars {{$user_rate>=3 ? 'ratings_over' : ''}}" data-id="{{$data['id']}}"><input value="3" type="hidden"></div>
								<div class="star_4 ratings_stars {{$user_rate>=4 ? 'ratings_over' : ''}}" data-id="{{$data['id']}}"><input value="4" type="hidden"></div>
								<div class="star_5 ratings_stars {{$user_rate>=5 ? 'ratings_over' : ''}}" data-id="{{$data['id']}}"><input value="5" type="hidden"></div>
								<span class="rate-np">4.5</span>
							</div> 
						</div>
						<ul class="tag">
							<li>TAG:</li>
							<li><a class="color" href="">Pink <span>/</span></a></li>
							<li><a class="color" href="">T-Shirt <span>/</span></a></li>
							<li><a class="color" href="">Girls</a></li>
						</ul>
					</div>

					<div class="socials-share">
						<a href=""><img src="images/blog/socials.png" alt=""></a>
					</div>

					<div class="response-area">
						<h2>3 RESPONSES</h2>
						<ul class="media-list">
							@foreach($comment as $value)
							<li class="media">			
								<a class="pull-left" href="#">
									<img class="media-object" src="images/blog/man-two.jpg" alt="">
								</a>
								<div class="media-body">
									<ul class="sinlge-post-meta">
										<li><i class="fa fa-user"></i>{{$value->name_user}}</li>
										<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
									<p>{{$value->cmt}}</p>
									<button class="btn btn-primary btn-reply" data-id="{{$value->id}}"><i class="fa fa-reply"></i> Reply</button>
								</div>
							</li>
							@foreach($comment_child as $child)
							@if($child->level == $value->id)
							<li class="media second-media">
								<a class="pull-left" href="#">
									<img class="media-object" src="images/blog/man-three.jpg" alt="">
								</a>
								<div class="media-body">
									<ul class="sinlge-post-meta">
										<li><i class="fa fa-user"></i>{{$child->name_user}}</li>
										<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
									<p>{{$child->cmt}}</p>
									<button class="btn btn-primary btn-reply" data-id="{{$value->id}}"><i class="fa fa-reply"></i> Reply</button>
								</div>
							</li>
							@endif
							@endforeach
							@endforeach
						</ul>					
					</div>
					<div class="replay-box">
						<div class="row">
							<div class="col-sm-12">
								<h2>Leave a replay</h2>
								<div class="text-area">
									<div class="blank-arrow">
										<label>Your Name</label>
									</div>
									<span>*</span>
									<input type="hidden" class="parent_id" value="0">
									<textarea class="cmt-content" name="message" rows="11"></textarea>
									<a class="btn btn-primary btn-cmt" href="" data-id="{{$data['id']}}">post comment</a>
								</div>
							</div>
						</div>
					</div>
@endsection

@section('js')
<script>
	$(document).ready(function(){
				$.ajaxSetup({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					}
				})
				//vote
				$('.ratings_stars').hover(
					// Handles the mouseover
					function() {
						$(this).prevAll().andSelf().addClass('ratings_hover');
						// $(this).nextAll().removeClass('ratings_vote'); 
					},
					function() {
						$(this).prevAll().andSelf().removeClass('ratings_hover');
						// set_votes($(this).parent());
					}
				);
	
				$('.ratings_stars').click(function(){
					var checkLogin="{{Auth::check()}}";
					console.log(checkLogin);
					if(checkLogin){
						var rate =  $(this).find("input").val();
						var id_blog=$(this).data("id");
						alert(rate);
						if ($(this).hasClass('ratings_over')) {
							$('.ratings_stars').removeClass('ratings_over');
							$(this).prevAll().andSelf().addClass('ratings_over');
						} else {
							$(this).prevAll().andSelf().addClass('ratings_over');
						}
						$.ajax({
							type: 'POST',
							url: '{{ url("frontend/blog/rate/ajax") }}',
							data:{
								rate:rate,
								id_blog:id_blog
							},
							success:function(data){
								console.log(data);
							}
						});
					}else{
						alert("Vui long login de danh gia");
					}
				});

				$('.btn-reply').click(function(e){
					e.preventDefault();
					var id_parent=$(this).data('id');
					$('.parent_id').val(id_parent);
					var html = `
					<div class="group-cmt">
					<textarea class="cmt-content form-control" name="message" rows="4" placeholder="Nhập reply..."></textarea>
					<br>
					<a class="btn btn-primary btn-cmt" data-id="{{$data['id']}}">Post comment</a>
					</div>
					`;
					$(this).closest('.media').after(html);
				})
				
				$(document).on('click','.btn-cmt',function(e){
					e.preventDefault();
					var checkLogin="{{Auth::check()}}";
					if(checkLogin){
						var cmt = $(this).prevAll('.cmt-content').first().val();
						var id_blog=$(this).data("id");
						var id_parent=$('.parent_id').val();
						$.ajax({
							type: 'POST',
							url: '{{ url("frontend/blog/cmt/ajax") }}',
							data:{
								cmt:cmt,
								id_blog:id_blog,
								level:id_parent
							},
							success:function(data){
								console.log(data);
								var html =`
								<li class="media ${id_parent != 0 ? 'second-media' : ''}">			
								<a class="pull-left" href="#">
									<img class="media-object" src="images/blog/${data.avatar_user}" alt="">
								</a>
								<div class="media-body">
									<ul class="sinlge-post-meta">
										<li><i class="fa fa-user"></i>${data.name_user}</li>
										<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
									<p>${data.cmt}</p>
									<button class="btn btn-primary btn-reply" data-id="${data.id}"><i class="fa fa-reply"></i> Reply</button>
								</div>
							</li>
								`;
								if(id_parent == 0){
									$('ul.media-list').append(html);
								}else{
									$('button[data-id="'+id_parent+'"]').closest('.media').after(html);
								}

								$(e.target).closest('.group-cmt').remove();
								$('.cmt-content').val('');
								$('.parent_id').val(0);
							}
						});
					}else{
						alert("Vui long login de comment");
					}
				})
			});
</script>
@endsection


