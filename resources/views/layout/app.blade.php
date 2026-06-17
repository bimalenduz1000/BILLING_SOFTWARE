<meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- basic -->
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="viewport" content="initial-scale=1, maximum-scale=1">

    <!-- site metas -->
    <title>GST Billing Software</title>

    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- site icon -->
    <link rel="icon" href="{{ asset('images/fevicon.png') }}" type="image/png" />

    <!-- bootstrap css -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />

    <!-- site css -->
    <link rel="stylesheet" href="{{ asset('style.css') }}" />

    <!-- responsive css -->
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />

    <!-- color css -->
    <link rel="stylesheet" href="{{ asset('css/color_2.css') }}" />

    <!-- select bootstrap -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-select.css') }}" />

    <!-- scrollbar css -->
    <link rel="stylesheet" href="{{ asset('css/perfect-scrollbar.css') }}" />

    <!-- custom css -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


    <div class="full_container">

        <div class="inner_container">

            @include('include.sidebar')



            <!-- RIGHT CONTENT -->

            <div id="content">

                <!-- TOPBAR -->

                <div class="topbar">

                    <nav class="navbar navbar-expand-lg navbar-light">

                        <div class="full">

                            <!-- MENU BUTTON -->

                            <button type="button" id="sidebarCollapse" class="sidebar_toggle">

                                <i class="fa fa-bars"></i>

                            </button>

                            <!-- LOGO -->

                            <div class="logo_section">

                                <a href="index.html">

                                    <img class="img-responsive" src="images/logo/JeeVerse.png" alt="#" />

                                </a>

                            </div>

                            <!-- RIGHT TOPBAR -->

                            <div class="right_topbar">

                                <li class="nav-item dropdown">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle"
                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        {{ Auth::user()->name }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <button class="btn btn-primary"><a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>
                                    </button>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>


                            </div>


                        </div>

                    </nav>

                </div>

                <!-- END TOPBAR -->



                <!-- DASHBOARD INNER -->
                <br><br>
                <div class="midde_cont">

                    @yield('content')

                </div>

                <!-- END DASHBOARD INNER -->

            </div>

            <!-- END CONTENT -->

        </div>

    </div>

    