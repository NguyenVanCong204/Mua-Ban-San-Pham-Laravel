@extends('frontend.layout.master')
@section('content')
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
<section id="form">
    <!--form-->
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="signup-form">
                    <!--sign up form-->
                    <h2>New User Signup!</h2>
                    <form method="POST" enctype="multipart/form-data" >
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
                        <input type="text" placeholder="Full Name" name="name"/>
                        <input type="email" placeholder="Email Address" name="email"/>
                        <input type="password" placeholder="Password" name="password"/>
                        <input type="text" placeholder="Phone" name="phone"/>
                        <select name="id_country">
                            <option value="">Chọn Country</option>
                            @foreach($country as $row)
                                <option value="{{$row->id}}">{{$row->name}}</option>
                            @endforeach
                        </select>
                        <input type="text" placeholder="Address" name="address"/>
                        <input type="file" name="avatar"/>
                        <button type="submit" class="btn btn-default">
                            Signup
                        </button>
                    </form>
                </div>
                <!--/sign up form-->
            </div>
        </div>
    </div>
</section>
<!--/form-->
@endsection
