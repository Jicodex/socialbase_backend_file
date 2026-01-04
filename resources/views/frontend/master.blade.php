<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') | SocialBase</title>
    <!-- ========== All Css Link  -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}" />
    <!-- === Responsive  -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/responsive.css') }}" />
</head>

<body>
    <!-- ========== Navbar Start Here  -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Socialbase</a>

            <button class="navbar-toggler" type="button" id="customToggler">
                <!-- Hamburger -->
                <svg id="hamburgerIcon" width="30" height="30" viewBox="0 0 24 24">
                    <path d="M3 6h18M3 12h18M3 18h18" stroke="white" stroke-width="2" stroke-linecap="round" />
                </svg>

                <!-- Close -->
                <svg id="closeIcon" width="30" height="30" viewBox="0 0 24 24" class="d-none">
                    <path d="M6 6l12 12M6 18l12-12" stroke="white" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>

            <div id="menuOverlay" class="menu-overlay d-none"></div>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                    {{-- Guest User --}}
                    @guest
                        <li class="nav-item profile_menu">
                            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
                                Log In
                            </a>
                        </li>

                        <li class="nav-item profile_menu">
                            <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">
                                Sign Up
                            </a>
                        </li>
                    @endguest

                    {{-- Authenticated User --}}
                    @auth
                        <li class="nav-item profile_menu d-flex align-items-center ms-2 profile_menulink">
                            <img class="profile_img me-2" src="{{ asset('assets/front/img/profile.png') }}"
                                alt="profile" />

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 text-white">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== Navbar End Here  -->
    <!-- ========== Hero Section Start Here  -->

    @yield('content')
    <!-- ========== Hero Section End Here  -->

    <!-- ========== All JS Link  -->
    <script src="{{ asset('assets/front/js/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/script.js') }}"></script>
    @yield('script')
</body>

</html>
