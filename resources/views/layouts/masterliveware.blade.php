 <!doctype html>
 <html lang="en" data-layout="horizontal" data-topbar="light" data-sidebar="light" data-sidebar-size="lg"
     data-sidebar-image="none" data-preloader="disable">

 <head>
     <meta charset="UTF-8">
     <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="Description" content="نظام ادارة المستشفيات">
     <meta name="Author" content="نظام ادرة المستشفيات">
     <meta name="Keywords" content="المستشفيات" />

     @include('layouts.head')


     @livewireStyles
 </head>

 <body>
     <!-- Begin page -->
     <div id="layout-wrapper">
         @include('layouts.main-header')
         @include('layouts.main-sidebar')
         <div class="main-content">
             <div class="page-content">


                 @yield('content')
                 <!-- container-fluid -->
             </div>
             <!-- End Page-content -->
           @include('layouts.javascript')
            	@include('layouts.footer')
             @livewireScripts
 </body>

 </html>
