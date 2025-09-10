<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      {{-- Pass of token every page Don't Erase --}}
       <meta name="csrf-token" content="{{ csrf_token() }}">
       
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
         <title>Diploma in Software Engineering </title>

     
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
 
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.template/js/1.4.2/respond.min.js"></script>-->
    
   
   @include('pages.admin.partials.css')
   @yield('custom-css')
      
   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">
            {{-- {{ Route::currentRouteName() }}for testing what route are you in  --}}

            <!-- Sidebar  -->
                     @include('pages.admin.partials.sidebar')
            <!-- end sidebar -->

            <!-- right content -->
            <div id="content">
               <!-- topbar -->
                     @include('pages.admin.partials.header')
               <!-- end topbar -->

               <!-- dashboard inner -->

               <div class="midde_cont">
                     <div class="container-fluid">
                           @yield('content')
                     </div>
                  </div>

                      <!-- footer -->
                     <div class="container-fluid">
                        @include('pages.admin.partials.footer')
                     </div>
               </div>
               <!-- end dashboard inner -->

            </div>
         </div>
      </div>
            <!-- jQuery -->
                   @include('pages.admin.partials.js')
                   @yield('custom-js')

   </body>
</html>