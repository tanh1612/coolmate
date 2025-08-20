<!DOCTYPE html>
<html lang="en">

<head>
  @include('admin.parts.head')
</head>

<body>
  <section class="admin">
    <div class="row-grid">
      <div class="admin__sidebar">
        @include('admin.parts.sidebar')
      </div>
      <div class="admin__content">
        <div class="admin__content-top">
          @include('admin.parts.header')
        </div>
        <div class="admin__content-main">
          <div class="admin__content-main--title">
            <h1>{{ $title }}</h1>
          </div>
          <div class="admin__content-main--content">
            @yield('content')
          </div>
        </div>
      </div>
    </div>
  </section>
  <footer>
    @include('admin.parts.footer')
  </footer>
</body>

</html>
