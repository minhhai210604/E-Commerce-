@extends('admin.layouts.app')
@section('content')
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Edit User</h4>
                    </div>
                    <div class="col-7 align-self-center">
                        <div class="d-flex align-items-center justify-content-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="#">Home</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit user</li>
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
                                <form method="POST">
                                    @csrf
                                    <div class="country-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{$data->name}}">
                                        @error('name')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                        <br>
                                        <label>Email</label>
                                        <input type="email" name="email" value="{{$data->email}}">
                                        @error('email')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                        <br>
                                        <label>Address</label>
                                        <input type="text" name="address" value="{{$data->address}}">
                                        @error('address')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                        <br>
                                        <label>Country</label>
                                        <select name="id_country">
                                            <option value="">--select country--</option>
                                            @foreach($countries as $value)
                                                <option value="{{ $value->id }}"
                                                {{ $value->id == $data->id_country ? 'selected' : '' }}>
                                                {{ $value->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <br>
                                        <label>Phone</label>
                                        <input type="text" name="phone" value="{{$data->phone}}"/>
                                        @error('phone')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                        <br>
                                        <label>Avatar</label>
                                        <input type="file" name="avatar">  
                                        @error('avatar')
                                        <div style="color:red">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" name="submit">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection