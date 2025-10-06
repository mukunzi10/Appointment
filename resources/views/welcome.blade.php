<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Harvesting Management Certication System  </title>
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/assets/img/jp.PNG') }}" />
        <!--Morris Chart CSS -->
        <link rel="stylesheet" href="{{ asset('assets1/plugins/morris/morris.css')}}">
        <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.css')}}">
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
                            <a href="#">Forest Harvesting Management  <span class="badge badge-primary">Certication System</span></a>
                            <img src="{{ asset('assets/assets/img/jp.PNG') }}" alt="" height="32" class="logo-small">
                            <img src="{{ asset('assets/assets/img/jp.PNG') }}" alt="" height="20" class="logo-large">


                        </a>

                    </div>
                    <!-- End Logo container-->


                    <div class="menu-extras topbar-custom ">


                        <ul class="list-inline float-right mb-0">
                            <!-- Search -->

                            <li class="menu-item list-inline-item">
                                <!-- Mobile menu toggle-->
                                <a class="navbar-toggle nav-link">
                                    <div class="lines">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </a>
                                <!-- End mobile menu toggle-->
                            </li>

                        </ul>
                    </div>
                    <!-- end menu-extras -->

                    <div class="clearfix text-white ">
                        <h7 class="margin-top-10 float-right" style="font-size:12px;margin-top:2%"> <i class="ion-alert-circled text-white "></i>For more help and more information about system contact<a href="#" class='text-white' >+250783951200!</a></h7>
                    </div>

                </div> <!-- end container -->
            </div>
            <!-- end topbar-main -->

            <!-- MENU Start -->
            <div class="navbar-custom">
                <div class="container-fluid">
                    <div id="navigation">
                        <!-- Navigation Menu-->
                        <ul class="navigation-menu float-right">

                            <li class="has-submenu">
                                {{-- <a href="#"><i class="ion-home"></i>HOME</a> --}}
                            </li>

                            <li class="has-submenu">
                                {{-- <a href="{{ route('about_us') }}"><i class="ion-person-stalker"></i>ABOUTUS</a> --}}
                            </li>

                            <li class="has-submenu">
                                {{-- <a href="{{ route('contact_us') }}"><i class="ion-help-circled"></i>CONTACT US</a> --}}

                            </li>

                            <li class="has-submenu">
                                <a href="#"><i class="fa fa-map-marker"></i>MAP</a>
                                <li class="has-submenu">
                                    <a href="#"><i class="ion-log-out font-size-10"></i> SignIn</a>
                                    <ul class="submenu megamenu">
                                        <li>
                                            <ul>
                                                {{-- <li><a href="{{ route('user.login') }}">Patient login</a></li>
                                                <li><a href="{{ route('admin.login') }}">System Admin</a></li>
                                                <li><a href="{{ route('sector.login') }}">Sector Admin</a></li> --}}
                                            </ul>
                                        </li>

                                    </ul>
                                </li>
                            </li>

                        </ul>
                        <!-- End navigation menu -->
                    </div>

                    <!-- end #navigation -->
                </div> <!-- end container -->
            </div> <!-- end navbar-custom -->
        </header>
        <!-- End Navigation Bar-->

        <div class="wrapper">
            <div class="row">
                <div class="container-fluid bg-primary col-12">
                    <div class="row text-center text-white pt-5 pb-3">

                    </div>
                    <div class="row justify-content-center pb-5 pt-3">
                        <div class="col-7">
                            <label><h2 class="text-center text-white">Welcome to Our System</h3></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="gray" class="bi bi-search" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                      </svg>
                                    </span>

                                <input type="text" class="form-control border-start-0 shadow-none" name="" id="" placeholder="Gushakisha servisi">
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>


                <!-- Page-Title -->

                <!-- end page title end breadcrumb -->
                <div class="row">
                    <div class="col-12">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <div class="row justify-content-center">

                                    <div class="col-xl-5">
                                        <div class="text-center mb-5">
                                            <h4>Patient Leadership, It's Yours</h4>
                                            <p class="text-muted">
                                                    Use the service to quickly and easily collect
                                                    what you need using technology and avoid wasting 
                                                    time! Harvest your forest at the right time and save the earth
                                                </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">

                                    <div class="col-xl-11">
                                        <div class="row">
                                            
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
                <!-- end row -->
        </div>
        <!-- end wrapper -->


        <!-- Footer -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <b>Forest Harvesting Management Certication System </b> © <?=date('Y')?> <span class="d-none d-sm-inline-block"> Copyright By IRAMPOJEJE Delphine.</span>
                    </div>
                </div>
            </div>
        </footer>
        <!-- End Footer -->


        <!-- jQuery  -->
        <script src="{{ asset('assets1/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets1/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets1/js/modernizr.min.js') }}"></script>
        <script src="{{ asset('assets1/js/detect.js') }}"></script>
        <script src="{{ asset('assets1/js/fastclick.js') }}"></script>
        <script src="{{ asset('assets1/js/jquery.slimscroll.js') }}"></script>
        <script src="{{ asset('assets1/js/jquery.blockUI.js') }}"></script>
        <!-- skycons --->
        <!-- App js -->
        <script src="{{ asset('assets1/js/app.js') }}"></script>


    </body>
</html>
