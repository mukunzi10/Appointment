<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Clinic Appointment Management System  </title>

        <link rel="icon" type="image/x-icon" href="{{ asset('assets/assets/img/jp.PNG') }}" />

        <!--Morris Chart CSS -->
        <link rel="stylesheet" href="{{ asset('assets1/plugins/morris/morris.css')}}">

        <link href="{{ asset('assets1/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets1/css/icons.css')}}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets1/css/style.css')}}" rel="stylesheet" type="text/css">

    </head>


    <body>

        <!-- Loader -->
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>
        <!-- Navigation Bar-->
        <header id="topnav">
            <div class="topbar-main bg-warning">
                <div class="container-fluid ">

                    <!-- Logo container-->
                    <div class="logo">
                        <!-- Image Logo -->
                        <a href="index.html" class="logo">
                            <a href="#">Clinic Appointment Management System</a>
                            {{-- <img src="assets/images/logo-sm.png" alt="" height="32" class="logo-small"> --}}
                            {{-- <img src="{{ asset('assets/assets/images/logo.png') }}" alt="" height="20" class="logo-large"> --}}
                        </a>

                    </div>
                    <!-- End Logo container-->
                    <!-- end menu-extras -->

                    <div class="clearfix text-white">
                        <h7 class="margin-top-10 float-right" style="font-size:12px;margin-top:2%"> <i class="ion-alert-circled text-white "></i>For more help and more information about system contact<a href="#" class='text-white' >+25078XXXX</a></h7>
                    </div>

                </div> <!-- end container -->
            </div>
            <!-- end topbar-main -->

            <!-- MENU Start -->
            </div> <!-- end navbar-custom -->
        </header>

        <!-- End Navigation Bar-->
<div class='wrapper'>
    @yield('content')
</div>
<!-- end wrapper -->


<!-- Footer -->
{{-- <footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
               <b>CopyRight</b> © 
               <?
            //    echo date('Y')
               ?> 
               <span class="d-none d-sm-inline-block">  By Group 1.</span>
            </div>
        </div>
    </div>
</footer> --}}
<!-- End Footer -->


<!-- jQuery  -->
<script src="{{ asset('assets1/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets1/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets1/js/modernizr.min.js') }}"></script>
<script src="{{ asset('assets1/js/detect.js') }}"></script>
<script src="{{ asset('assets1/js/fastclick.js') }}"></script>
<script src="{{ asset('assets1/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets1/js/waves.js') }}"></script>
<!-- skycons --->


<!-- App js -->
<script src="{{ asset('assets1/js/app.js') }}"></script>





