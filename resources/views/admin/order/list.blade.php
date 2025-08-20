@extends('admin.main')
@section('content')
  <div class="admin__content-main--content-order-list">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Tên</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Địa chỉ</th>
          <th>Ghi chú</th>
          <th>Chi tiết</th>
          <th>Ngày</th>
          <th>Trạng thái</th>
          <th>Tùy biến</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($orders as $order)
          <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->name }}</td>
            <td>{{ $order->phone }}</td>
            <td>{{ $order->email }}</td>
            <td>{{ $order->address }}, {{ $order->city }}</td>
            <td>{{ $order->note }}</td>
            <td><a class="edit" href="/admin/order/detail/{{ $order->order_detail }}">Chi Tiết</a></td>
            <td>{{ $order->created_at }}</td>
            <td><a class="non-confirm-order" href="">Chưa xác nhận</a></td>
            <td><a class="delete" href="">Xóa</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
