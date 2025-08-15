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
        <tr>
          <td>1</td>
          <td>Trịnh Tuấn Anh</td>
          <td>0962220942</td>
          <td>trtanh1612@gmail.com</td>
          <td>89 Lê Đức Thọ, Mỹ Đình, Hà Nội</td>
          <td>Giao nhanh</td>
          <td><a class="edit" href="/admin/order/detail">Chi Tiết</a></td>
          <td>8/7/2025</td>
          <td><a class="confirm-order" href="">Đã xác nhận</a></td>
          <td><a class="delete" href="">Xóa</a></td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection
