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
        <tr>
          <td>1</td>
          <td>
            <img style="width: 70px" src="{{ asset('backend/asset/img/product1.1.jpg') }}" alt="" />
          </td>
          <td>T-Shirt Cotton 220GSM</td>
          <td>56,000</td>
          <td>3</td>
          <td>138,000</td>
          <td><a class="delete" href="">Xóa</a></td>
        </tr>
        <tr>
          <td>2</td>
          <td>
            <img style="width: 70px" src="{{ asset('backend/asset/img/product2.1.jpg') }}" alt="" />
          </td>
          <td>T-Shirt Cotton 220GSM</td>
          <td>100,000</td>
          <td>1</td>
          <td>100,000</td>
          <td><a class="delete" href="">Xóa</a></td>
        </tr>
        <tr>
          <td style="font-weight: 700" colspan="5">Tổng cộng</td>
          <td style="font-weight: 700">238,000</td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection
