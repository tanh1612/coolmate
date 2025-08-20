<!DOCTYPE html>
<html lang="en">

<head>
  @include('parts.head')
</head>

<body>
  <!-- header -->
  <header id="header">
    @include('parts.header')
  </header>

  <!-- main -->
  <main>
    <!-- slider -->
    <section class="slider">
      <div class="slider-items">
        <div class="slider-item">
          <img src="{{ asset('frontend/asset/img/banner1.jpg') }}" alt="" />
        </div>
        <div class="slider-item">
          <img src="{{ asset('frontend/asset/img/banner2.jpg') }}" alt="" />
        </div>
        <div class="slider-item">
          <img src="{{ asset('frontend/asset/img/banner3.jpg') }}" alt="" />
        </div>
      </div>
      <div class="slider-arrow">
        <i class="ri-arrow-right-fill"></i>
        <i class="ri-arrow-left-fill"></i>
      </div>
    </section>

    <!-- hot-product -->
    <section class="hot-products">
      <div class="container">
        <div class="row-grid">
          <p class="heading-text">Sản Phẩm Mới</p>
        </div>
        <div class="row-grid row-grid-hot-products">
          @foreach ($products as $product)
            <div class="hot-product-item">
              <a href="/product/{{ $product->id }}"><img src="{{ asset($product->image) }}" alt="" /></a>
              <p><a href="/product/{{ $product->id }}">{{ $product->name }}</a></p>
              <span>{{ $product->material }}</span>
              <div class="product-item-price">
                <p>
                  {{ number_format($product->price_sale) }}<sup>đ</sup>
                  <span>{{ number_format($product->price_normal) }}<sup>đ</sup></span>
                </p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  </main>

  <!-- footer -->
  <footer>
    @include('parts.footer')
  </footer>
</body>

</html>
