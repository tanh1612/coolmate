@extends('admin.main')
@section('head')
  {{-- ajax --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endsection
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
        @foreach ($products as $product)
          <tr>
            <td>{{ $product->id }}</td>
            <td>
              <img style="width: 70px" src="{{ $product->image }}" alt="" />
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ number_format($product->price_normal) }}</td>
            <td>{{ number_format($product->price_sale) }}</td>
            <td>{{ $product->created_at }}</td>
            <td>
              <a class="edit" href="/admin/product/edit/{{ $product->id }}">Sửa</a>
              |
              <a onclick="removeRow(product_id={{ $product->id }}, url='/admin/product/delete')" class="delete"
                href="">Xóa</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
@section('footer')
  {{-- ajax --}}
  <script src="{{ asset('backend/asset/js/product_ajax.js') }}"></script>
@endsection
