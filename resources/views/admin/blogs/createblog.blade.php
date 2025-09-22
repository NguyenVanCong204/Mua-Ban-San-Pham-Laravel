@extends('admin.master.master')
@section('content')
    <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Add Blog</h4>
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
                        <input type="text" name="title">
                        <label>Image</label>
                        <input type="file" name="image">
                        <label>Description</label>
                        <textarea name="description" class="description"></textarea>
                        <label>Content</label>
                        <textarea name="content" id="content"></textarea>
                        <button type="submit">Add Blog</button>
                    </form>
                </div>
            </div>
    </div>
@endsection