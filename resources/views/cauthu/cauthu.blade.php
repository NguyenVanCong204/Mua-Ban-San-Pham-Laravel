<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .add-cauthu{
        width: 700px;
        margin: auto;
        text-align: center;
    }
    .add-cauthu input{
        margin-bottom: 10px;
        outline: none;
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 5px 10px;
        font-size: 16px;
    }
    .add-cauthu button{
        cursor: pointer;
        padding: 5px 15px;
        font-size: 16px;
    }
</style>
<body>
    <div class="add-cauthu">
        <h3>Add cầu thủ</h3>
        <form action="{{route('cauthu.insert')}}" method="POST">
            @csrf
            <input type="text" placeholder="Nhập tên cầu thủ" name="ten">
            <input type="text" placeholder="Nhập tuổi cầu thủ" name="tuoi">
            <input type="text" placeholder="Nhập quốc tịch cầu thủ" name="quoctich">
            <input type="text" placeholder="Nhập vị trí cầu thủ" name="vitri">
            <input type="text" placeholder="Nhập lương cầu thủ" name="luong">
            <button type="submit">Add</button>
        </form>
    </div>
    @if(session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif
    @if($errors->any())
        <div class="alter alter-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>