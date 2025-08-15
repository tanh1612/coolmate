@extends('admin.main')
@section('head')
  <!-- ckeditor css -->
  <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/46.0.1/ckeditor5.css" crossorigin>
  <link rel="stylesheet" href="{{ asset('backend/asset/css/ckeditor.css') }}" />
  {{-- ajax --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endsection
@section('content')
  <form action="/admin/product/add" method="POST" enctype="multipart/form-data">
    <div class="admin__content-main--content-product-add">
      <div class="admin__content-main--content-left">
        <div class="admin__content-main--content-two-input">
          <input type="text" value="{{ old('name') }}" name="name" placeholder="Tên sản phẩm" />
          <input type="text" value="{{ old('material') }}" name="material" placeholder="Chất liệu" />
        </div>
        <div class="admin__content-main--content-two-input">
          <input type="text" value="{{ old('price_normal') }}" name="price_normal" placeholder="Giá bán" />
          <input type="text" value="{{ old('price_sale') }}" name="price_sale" placeholder="Giá giảm" />
        </div>
        <textarea class="editor-desc" name="description" placeholder="Đặc điểm nổi bật"></textarea>
        <textarea class="editor-content" name="content" placeholder="Mô tả sản phẩm"></textarea>
        <button type="submit" class="main-btn">Thêm sản phẩm</button>
      </div>
      <div class="admin__content-main--content-right">
        <div class="admin__content-main--content-right-image">
          <label for="file">Ảnh đại diện</label>
          <input id="file" type="file" />
          <input type="hidden" name="image" id="input-file-img-hidden" />
          <div class="image-show" id="input-file-img"></div>
        </div>
        <div class="admin__content-main--content-right-images">
          <label for="files">Ảnh sản phẩm</label>
          <input id="files" type="file" multiple />
          <div class="images-show" id="input-file-imgs"></div>
        </div>
      </div>
    </div>
    @csrf
  </form>
@endsection
@section('footer')
  <!-- ckeditor js -->
  <script src="https://cdn.ckeditor.com/ckeditor5/46.0.1/ckeditor5.umd.js" crossorigin></script>
  <script src="https://cdn.ckeditor.com/ckeditor5/46.0.1/translations/vi.umd.js" crossorigin></script>
  <script src="{{ asset('backend/asset/js/ckeditor.js') }}"></script>
  {{-- ajax --}}
  <script src="{{ asset('backend/asset/js/product_ajax.js') }}"></script>
@endsection
