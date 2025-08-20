@extends('main')
@section('content')
  <!-- cart -->
  <section class="cart-section p-to-top">
    <form action="/cart/send" method="POST">
      <div class="container">
        <div class="row-flex row-flex-product-detail">
          <p>Giỏ hàng</p>
        </div>
        <div class="row-grid">
          <div class="cart-section-left">
            <h2 class="main-h2">Chi tiết Đơn hàng</h2>
            <div class="cart-section-left-detail">
              <table>
                <thead>
                  <tr>
                    <th>Ảnh</th>
                    <th>Sản Phẩm</th>
                    <th>Thành Tiền</th>
                    <th>Xóa</th>
                  </tr>
                </thead>
                <tbody>
                  @php
                    $total = 0;
                  @endphp
                  @foreach ($products as $product)
                    @php
                      $quantity = Session::get('cart')[$product->id];
                      $price = $quantity * $product->price_sale;
                      $total += $price;
                    @endphp
                    <tr>
                      <td>
                        <img style="width: 70px" src="{{ asset($product->image) }}" alt="" />
                      </td>
                      <td>
                        <div class="product-detail-right-infor">
                          <h1>{{ $product->name }}</h1>
                          <div class="product-item-price">
                            <p>
                              {{ number_format($product->price_sale) }}<sup>đ</sup>
                              <span>{{ number_format($product->price_normal) }}<sup>đ</sup></span>
                            </p>
                          </div>
                        </div>
                        <div class="product-detail-right-quantity">
                          <div class="product-detail-right-quantity-input">
                            <i class="ri-subtract-line"></i>
                            <input class="quantity-input" onkeydown="return false" type="number"
                              name="product_id[{{ $product->id }}]" id="quantity" value="{{ $quantity }}" />
                            <i class="ri-add-line"></i>
                          </div>
                        </div>
                      </td>
                      <td>
                        <p>{{ number_format($price) }}<sup>đ</sup></p>
                      </td>
                      <td><a href="/cart/delete/{{ $product->id }}"><i class="ri-close-fill"></i></a></td>
                    </tr>
                  @endforeach
                  <tr>
                    <td style="font-weight: bold" colspan="2">Tổng tiền</td>
                    <td style="font-weight: bold; text-align: center">{{ number_format($total) }}<sup>đ</sup></td>
                  </tr>
                </tbody>
              </table>
              <br />
              <button class="main-btn" formaction="/cart/update">Cập nhật Giỏ hàng</button>
              <a style="color: crimson; font-style: italic" href="/">>>Tiếp tục Mua hàng</a>
            </div>
          </div>
          <div class="cart-section-right">
            <h2 class="main-h2">Thông tin giao hàng</h2>
            <div class="cart-section-right-input-name-phone">
              <input type="text" name="name" placeholder="Tên" />
              <input type="text" name="phone" placeholder="Điện thoại" />
            </div>
            <div class="cart-section-right-input-email">
              <input type="text" name="email" placeholder="Email" />
            </div>
            <div class="cart-section-right-select">
              <select name="city" id="city">
                <option value="">Tỉnh/Tp</option>
              </select>
              <select name="district" id="district">
                <option value="">Quận/huyện</option>
              </select>
              <select name="ward" id="ward">
                <option value="">Phường/xã</option>
              </select>
            </div>
            <div class="cart-section-right-input-address">
              <input type="text" name="address" placeholder="Địa chỉ" />
            </div>
            <div class="cart-section-right-input-note">
              <input type="text" name="note" placeholder="Ghi chú" />
            </div>
            <button class="main-btn">Gửi Đơn Hàng</button>
          </div>
        </div>
      </div>
      @csrf
    </form>
  </section>
@endsection
@section('footer')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
  <script src="{{ asset('frontend/asset/js/apiProvince.js') }}"></script>
@endsection
