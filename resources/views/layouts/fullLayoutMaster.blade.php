<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>@yield('title')</title>

  @include('layouts.style')

  <script>
    const base_url = "{{ url("") }}";
  </script>
</head>

<body class="sb-nav-fixed">
  @include('layouts.navbar')

  <div id="layoutSidenav">
    @include('layouts.sidebar')
    <div id="layoutSidenav_content">
      <main>
        @yield('content')
      </main>

      @include('layouts.footer')
    </div>
  </div>

  @include('layouts.scripts')
  @yield('page-script')
</body>

</html>