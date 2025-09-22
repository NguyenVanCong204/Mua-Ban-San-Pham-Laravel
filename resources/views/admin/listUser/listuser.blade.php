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
                        <h4 class="page-title">List User</h4>
                    </div>
                    <table class="table-country">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Avatar</th>
                                <th>Level</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach($users as $row)
                                <tr>
                                    <th>{{$row->id}}</th>
                                    <th>{{$row->name}}</th>
                                    <th>{{$row->email}}</th>
                                    <th>{{$row->phone}}</th>
                                    <th>{{$row->address}}</th>
                                    <th>
                                        <img src="{{asset('admin/uploads/'.$row->avatar)}}" alt="" style="width: 50px; height: 50px;">
                                    </th>
                                    <th>
                                        @if($row->level == 1)
                                            Admin
                                        @else
                                            Member
                                        @endif
                                    </th>
                                    <td class="action">
                                    <a class="blog-update" href="{{url('/admin/updateuser/'.$row->id)}}">Update</a>
                                    <form action="{{ url('/admin/deleteuser/'.$row->id)}}" method="POST" style="display:inline">
                                        @csrf
                                        <button type="submit" class="delete">Delete</button>
                                    </form>
                                    </td>
                                </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection