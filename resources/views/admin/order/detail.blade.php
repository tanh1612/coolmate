@extends('admin.main')
@section('content')
  <div class="admin__content-main--content-order-list">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Ảnh</th>
          <th>Tên</th>
          <th>Giá</th>
          <th>Số lượng</th>
          <th>Thành tiền</th>
          <th>Tùy biến</th>
        </tr>
      </thead>
      <tbody>
        @php
          $total = 0;
        @endphp
        @foreach ($products as $product)
          <tr>
            @php
              $quantity = $order_detail[$product->id];
              $price = $product->price_sale * $quantity;
              $total += $price;
            @endphp
            <td>{{ $product->id }}</td>
            <td>
              <img style="width: 70px" src="{{ asset($product->image) }}" alt="" />
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ number_format($product->price_sale) }}</td>
            <td>{{ $quantity }}</td>
            <td>{{ number_format($price) }}</td>
            <td><a class="delete" href="">Xóa</a></td>
          </tr>
        @endforeach
        <tr>
          <td style="font-weight: 700" colspan="5">Tổng cộng</td>
          <td style="font-weight: 700">{{ number_format($total) }}</td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection
