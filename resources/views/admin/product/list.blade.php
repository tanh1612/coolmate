@extends('admin.main')
@section('content')
  <div class="admin__content-main--content-product-list">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Giá bán</th>
          <th>Giá giảm</th>
          <th>Ngày đăng</th>
          <th>Tùy chỉnh</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>
            <img style="width: 70px" src="{{ asset('backend/asset/img/product1.1.jpg') }}" alt="" />
          </td>
          <td>T-Shirt Cotton 220GSM</td>
          <td>120,000</td>
          <td>60,000</td>
          <td>2025-7-5</td>
          <td>
            <a class="edit" href="">Sửa</a>
            |
            <a class="delete" href="">Xóa</a>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection
