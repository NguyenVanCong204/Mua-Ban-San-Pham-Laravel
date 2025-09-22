@extends('admin.master.master')
@section('content')
    <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Add Category</h4>
                    </div>
                    
                    <form  method="POST" class="add-country-form">
                        @if($errors->any())
                            <div class="alter alter-danger">
                                <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                                </ul>
                            </div>
                        @endif
                        @csrf
                        <label>Name</label>
                        <input type="text" name="name">
                        <button type="submit">Add Category</button>
                    </form>
                </div>
            </div>
    </div>
@endsection