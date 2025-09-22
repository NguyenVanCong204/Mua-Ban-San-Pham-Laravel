@extends('admin.master.master')
@section('content')
    <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Update Product</h4>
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
                        <input type="text" name="name" value="{{$product->name}}">
                        <label>Price</label>
                        <input type="text" name="price" value="{{$product->price}}">
                        <label>Category</label>
                        <select name="category_id" id="" style="width: 170px; height: 32px;">
                            @foreach($category as $row)
                                <option value="{{$row->id}}" {{$row->id==$product->category_id ? 'selected' : ''}}>{{$row->name}}</option>
                            @endforeach
                        </select>                        
                        <label>Brand</label>
                        <select name="brand_id" id="" style="width: 170px; height: 32px;">
                            @foreach($brand as $row)
                                <option value="{{$row->id}}" {{$row->id==$product->brand_id ? 'selected' : ''}}>{{$row->name}}</option>
                            @endforeach
                        </select>
                        <label>Status</label>
                        <select name="status" id="" style="width: 170px; height: 32px;">
                            <option value="1" {{$product->status == 1 ? 'selected' : ''}}>New</option>
                            <option value="0" {{$product->status == 0 ? 'selected' : ''}}>Sales</option>
                        </select>
                        <label>Copany</label>
                        <input type="text" name="company" value="{{$product->company}}">
                        <label>Avatar</label>
                        <input type="file" name="avatar[]" multiple>
                        <div style="display: flex;gap: 10px;">
                            @for($i=0;$i<count($product->getArrImage);$i++)
                                <img src="{{asset('frontend/uploads/'.$product->getArrImage[$i])}}" style="width: 150px;height: 150px; margin-top: 20px;">
                            @endfor
                        </div>
                        <button type="submit">Update Product</button>
                    </form>
                </div>
            </div>
    </div>
@endsection