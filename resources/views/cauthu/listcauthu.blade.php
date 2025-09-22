<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .list-cauthu a,.list-cauthu button{
        cursor: pointer;
        border: 1px solid black;
        padding: 2px 10px;
        color: black;
        text-decoration: none;
    }
    .list-cauthu button {
        font: inherit;
    }
</style>
<body>
    <div class="list-cauthu">
        <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Tuổi</th>
            <th>Quốc tịch</th>
            <th>Vị trí</th>
            <th>Lương</th>
            <th>Hành động</th>
        </tr>
        @foreach($data as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->ten_cau_thu }}</td>
                <td>{{ $row->tuoi }}</td>
                <td>{{ $row->quoc_tich }}</td>
                <td>{{ $row->vi_tri }}</td>
                <td>{{ $row->luong }}</td>
                <td>
                    <a href="{{route('cauthu.edit',$row->id)}}">Edit</a>
                    <form action="{{ route('cauthu.delete', $row->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        @if(session('success'))
            <script>
                alert("{{ session('success') }}");
            </script>
        @endif
    </table>
    </div>
</body>
</html>