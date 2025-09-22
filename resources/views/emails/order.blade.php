<h2>Thông tin đơn hàng</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Tổng</th>
        </tr>
    </thead>
    <tbody>
        @php $totalAll = 0; @endphp
        @foreach($carts as $row)
            @php 
                $total = $row['qty'] * $row['price']; 
                $totalAll += $total; 
            @endphp
            <tr>
                <td>{{ $row['name'] }}</td>
                <td>${{ $row['price'] }}</td>
                <td>{{ $row['qty'] }}</td>
                <td>${{ $total }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="3">Thuế</td>
            <td>$2</td>
        </tr>
        <tr>
            <td colspan="3"><b>Tổng cộng</b></td>
            <td>${{ $totalAll+2 }}</td>
        </tr>
    </tbody>
</table>
