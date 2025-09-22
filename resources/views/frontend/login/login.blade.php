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
            <div class="col-sm-12 col-sm-offset-1">
                <div class="login-form">
                    <!--login form-->
                    <h2>Login to your account</h2>
                    <form method="POST">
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
                        <input type="text" placeholder="Email" name="email"/>
                        <input type="password" placeholder="Password" name="password"/>
                        <span>
                            <input type="checkbox" class="checkbox" />
                            Keep me signed in
                        </span>
                        <a class="forgot-pass" href="/member/forgot-password">Forgot password</a>
                        <button type="submit" class="btn btn-default">
                            Login
                        </button>
                    </form>
                </div>
                <!--/login form-->
            </div>
        </div>
    </div>
</section>
<!--/form-->
@endsection
