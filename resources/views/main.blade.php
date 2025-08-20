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
    {{-- content --}}
    @yield('content')
  </main>

  <!-- footer -->
  <footer>
    @include('parts.footer')
  </footer>
</body>

</html>
