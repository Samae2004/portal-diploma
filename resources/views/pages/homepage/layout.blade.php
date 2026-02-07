<!DOCTYPE html>
<html lang="en">

<head>
  @include('pages.homepage.partials.css')
      @yield('custom-css')


</head>

<body>
     @include('pages.homepage.partials.topbar')
    <!-- Spinner Start -->
     @yield('content')
    <!-- Spinner End -->
    @include('pages.homepage.partials.js')
</body>

</html>
