@extends('admin.master.master')
@section('content')
    <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Update Blog</h4>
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
                        <label>Title</label>
                        <input type="text" name="title" value="{{$blog->title}}">
                        <label>Image</label>
                        <input type="file" name="image">
                        <img src="{{ asset('admin/uploads/' . $blog->image) }}" style="width: 300px;height: 300px; margin-top: 20px;">
                        <label>Description</label>
                        <textarea name="description" class="description">{{$blog->description}}</textarea>
                        <label>Content</label>
                        <textarea name="content" id="content">{{$blog->content}}</textarea>
                        <button type="submit">Update Blog</button>
                    </form>
                </div>
            </div>
    </div>
@endsection