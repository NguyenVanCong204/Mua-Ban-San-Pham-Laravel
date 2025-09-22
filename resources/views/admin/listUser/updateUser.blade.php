@extends('admin.master.master')
@section('content')
    <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Update User</h4>
                    </div>
                    
                    <form  method="POST" class="add-country-form" enctype="multipart/form-data">
                        @csrf
                        @if($errors->any())
                            <div class="alter alter-danger">
                                <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                                </ul>
                            </div>
                        @endif
                        <label>Name</label>
                        <input type="text" name="name" value="{{$user->name}}">
                        <label>Email</label>
                        <input type="text" name="email" value="{{$user->email}}">
                        <label>Phone</label>
                        <input type="text" name="phone" value="{{$user->phone}}">
                        <label>Address</label>
                        <input type="text" name="address" value="{{$user->address}}">
                        <label>Country</label>
                        <select name="id_country" id="" style="width: 100px; height: 30px;"> 
                            @foreach($country as $row)
                                <option value="{{$row->id}}">{{$row->name}}</option>
                            @endforeach 
                        </select>
                        <label>Avatar</label>
                        <input type="file" name="avatar">
                        <img src="{{asset('admin/uploads/'.$user->avatar)}}" style="width: 150px;height: 150px; margin-top: 20px; display: block;">
                        <button type="submit">Update User</button>
                    </form>
                </div>
            </div>
    </div>
@endsection