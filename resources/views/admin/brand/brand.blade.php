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
                        <h4 class="page-title">Brand</h4>
                    </div>
                    <table class="table-country">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($brand as $row)
                            <tr>
                                <td>{{$row->id}}</td>
                                <td>{{$row->name}}</td>
                                <td>
                                    <a href="{{ route('admin.viewupdatebrand',$row->id) }}">Update</a>
                                    <form action="{{ route('admin.deletebrand',$row->id) }}"  method="POST" style="display:inline">
                                        @csrf
                                        <button type="submit" class="delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a class="add-country" href="{{ route('admin.addbrand') }}">Add Brand</a>
                </div>
            </div>
    </div>
@endsection