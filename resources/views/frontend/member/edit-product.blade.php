@extends('frontend.layouts.app')
@section('content')
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<div class="left-sidebar">
						<h2>Account</h2>
						<div class="panel-group category-products" id="accordian"><!--category-productsr-->
							
							
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="{{url('frontend/account/update')}}">account</a></h4>
								</div>
							</div>
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="{{url('frontend/account/my-product')}}">My product</a></h4>
								</div>
							</div>
							
						</div><!--/category-products-->
					
					</div>
				</div>
                <div class="col-sm-9">
					<div class="signup-form"><!--sign up form-->
						<h2>New User Signup!</h2>
                                <form class="form-horizontal form-material" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <input type="text" placeholder="name" value="{{$data->name}}" name="name" class="form-control form-control-line">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <input type="text" placeholder="price" name="price" value="{{$data->price}}" class="form-control form-control-line">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <select name="category_id">
                                                <option value="">--select category--</option>
                                                @foreach($categories as $cate)
                                                <option value="{{$cate->id}}" {{$cate->id==$data->category_id ? 'selected': ''}}>
                                                    {{$cate->name}}</option>
                                                @endforeach
                                            </select> 
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <select name="brand_id">
                                                <option value="">--select brand--</option>   
                                                @foreach($brand as $bra)
                                                <option value="{{$bra->id}}" {{$bra->id==$data->brand_id ? 'selected': ''}}>
                                                    {{$bra->name}}</option>
                                                @endforeach
                                            </select> 
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <select name="is_sale" id="is_sale">                                  
                                                <option value="0" {{ $data->is_sale == 0 ? 'selected' : '' }}>New</option>
                                                <option value="1" {{ $data->is_sale == 1 ? 'selected' : '' }}>sale</option>
                                            </select> 
                                        </div>
                                        <div id="sale_price_box" style="{{ $data->is_sale == 1 ? '' : 'display:none;' }}">
                                            <input type="text" name="sale_price" placeholder="Sale price">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <input type="text" value="{{$data->company_profile}}" name="company_profile" placeholder="company_profile" class="form-control form-control-line">
                                        </div>   
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <input type="file" name="images[]" multiple>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;gap: 10px">
                                        @php
                                        $images = json_decode($data->images, true);
                                        @endphp

                                        @foreach($images as $img)
                                        <div >
                                            <img src="{{ asset('upload/product/'.$img) }}" width="80" height="80">
                                            <input type="checkbox" name="hinhxoa[]" value="{{ $img }}">
                                        </div>
                                        @endforeach
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <textarea name="detail" placeholder="Detail" id="">{{$data->detail}}</textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success">Add</button>
                                        </div>
                                    </div>
                                </form>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection
@section('js')
<script>
    document.getElementById('is_sale').addEventListener('change', function () {
        let box = document.getElementById('sale_price_box');
        box.style.display = this.value == 1 ? 'block' : 'none';
});
</script>
@endsection