@extends('admin.layouts.app')
@section('content')
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Country</h4>
                    </div>
                    <div class="col-7 align-self-center">
                        <div class="d-flex align-items-center justify-content-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="#">Home</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Create Blog</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="table-responsive">
                                <form method="POST" enctype="multipart/form-data" action="{{url('admin/edit_blog/'.$data->id)}}">
                                    @csrf
                                    <div class="country-group">
                                        <label>Title</label>
                                        <br>
                                        <input type="text" name="title" value="{{$data->title}}" style="width: 40%">
                                        @error('name')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                        <br>
                                        <label>Image</label>
                                        <br>
                                        <input type="file" name="image">
                                        @error('name')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                        <br>
                                        <label>Description</label>
                                        <br>
                                        <textarea name="description" id="description" style="width: 40%">{{$data->description}}</textarea>
                                        @error('name')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                        <br>
                                        <label>Content</label>
                                        <br>
                                        <textarea name="content" id="content" style="width: 40%">{{$data->content}}</textarea>
                                        @error('name')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" name="submit">Add Blog</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection