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
                        <h4 class="page-title">History Member</h4>
                    </div>
                    <table class="table-country">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Purchase time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $row)
                                <tr>
                                    <th>{{$row->id}}</th>
                                    <th>{{$row->name}}</th>
                                    <th>{{$row->price}} VND</th>
                                    <th>{{$row->created_at}}</th>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection