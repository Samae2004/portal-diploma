{{-- resources/views/teacher/index.blade.php --}}
<!-- <!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Teacher • Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
   <head>
    <!-- Styles -->
      @include('pages.admin.partials.css')
      @yield('custom-css')

      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.template/js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">

            <!-- Sidebar  -->
            @include('pages.admin.partials.sidebar')
            <!-- end sidebar -->

            <!-- right content -->
            <div id="content">

               <!-- topbar -->
               @include('pages.admin.partials.header')
               <!-- end topbar -->

               <!-- dashboard inner -->
               @yield('content')
               <!-- end dashboard inner -->

            </div>
         </div>
      </div>

      <!-- JS -->
       @include('pages.admin.partials.js')
      @yield('custom-js')
      <!-- Bootstrap JS (needed for modals) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


   </body>
</html>
