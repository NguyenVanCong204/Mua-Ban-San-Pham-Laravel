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
        <h3>Edit cầu thủ</h3>
        <form action="{{route('cauthu.update',$data->id)}}" method="POST">
            @csrf
            <input type="text" placeholder="Nhập tên cầu thủ" name="ten" value="{{$data->ten_cau_thu}}">
            <input type="text" placeholder="Nhập tuổi cầu thủ" name="tuoi" value="{{$data->tuoi}}">
            <input type="text" placeholder="Nhập quốc tịch cầu thủ" name="quoctich" value="{{$data->quoc_tich}}">
            <input type="text" placeholder="Nhập vị trí cầu thủ" name="vitri" value="{{$data->vi_tri}}">
            <input type="text" placeholder="Nhập lương cầu thủ" name="luong" value="{{$data->luong}}">
            <button type="submit">Edit</button>
        </form>
    </div>
</body>
</html>