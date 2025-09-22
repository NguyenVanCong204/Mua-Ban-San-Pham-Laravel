@extends('frontend.layout.master')
@section('content')
    <div class="forgot-password">
        <h2>Nhập mật khẩu mới</h2>
        <div class="form-forgot-password">
            <form action="{{route('member.resetpassword')}}" method="POST">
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
                <input type="hidden" name="email" value="{{ request()->query('email') }}">
                <label for="">Nhập Pass mới của bạn : </label>
                <input type="password" name="pass">
                <button type="submit">Cập nhập mật khẩu</button>
            </form>
        </div>
    </div>
@endsection