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
                        <h4 class="page-title">List Products</h4>
                        <form action="{{route('admin.searchname')}}" method="GET" >
                            <input type="text" name="name" placeholder="Search" value="{{ request('name')}}">
                        </form>
                    </div>
                    <table class="table-country">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Status</th>
                                <th>Avatar</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($products->count()>0)
                                @foreach($products as $row)
                                <tr>
                                    <th>{{$row->id}}</th>
                                    <th>{{$row->name}}</th>
                                    <th>{{$row->price}}</th>
                                    <th>{{$row->category->name}}</th>
                                    <th>{{$row->brand->name}}</th>
                                    <th>
                                        @if($row->status == 1)
                                            Sales
                                        @else
                                            New
                                        @endif
                                    </th>
                                    @if(!empty($row->getArrImage))
                                        <th>
                                            <img src="{{asset('frontend/uploads/'.$row->getArrImage[0])}}" alt="" style="width: 50px; height: 50px;">
                                        </th>
                                    @endif
                                    <td class="action">
                                    <a class="blog-update" href="{{url('/admin/updateproduct/'.$row->id)}}">Update</a>
                                    <form action="{{ url('/admin/deleteproduct/'.$row->id)}}" method="POST" style="display:inline">
                                        @csrf
                                        <button type="submit" class="delete">Delete</button>
                                    </form>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <p>Không tìm thấy sản phẩm nào thuộc người dùng này</p>
                            @endif
                           
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection