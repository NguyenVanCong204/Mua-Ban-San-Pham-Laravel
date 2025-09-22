@extends('admin.master.master')
@section('content')
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
<div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Blogs</h4>
                    </div>
                    <table class="table-country">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($blogs as $row)
                            <tr>
                                <td>{{$row->id}}</td>
                                <td >{{$row->title}}</td>
                                <td>{{$row->image}}</td>
                                <td class="blogs">{{$row->description}}</td>
                                <td class="action">
                                    <a class="blog-update" href="{{url('/admin/updateblogs/'.$row->id)}}">Update</a>
                                    <form action="{{ url('/admin/deleteblogs/'.$row->id)}}" method="POST" style="display:inline">
                                        @csrf
                                        <button type="submit" class="delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a class="add-country" href="{{ url ('/admin/addblogs') }}">Add Blog</a>
                </div>
            </div>
    </div>
@endsection