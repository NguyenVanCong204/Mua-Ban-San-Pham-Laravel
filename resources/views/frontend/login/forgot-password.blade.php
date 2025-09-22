@extends('frontend.layout.master')
@section('content')
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
    <div class="forgot-password">
        <h2>Quên mật khẩu</h2>
        <div class="form-forgot-password">
            <form method="GET" action="{{route('member.sendmailpass')}}">
                @if($errors->any())
                    <div class="alter alter-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <label for="">Nhập email của bạn : </label>
                <input type="text" placeholder="Nhập email" name="email">
                <button type="submit">Gửi yêu cầu</button>
            </form>
        </div>
    </div>
@endsection