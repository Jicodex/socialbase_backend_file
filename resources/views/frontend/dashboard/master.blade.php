<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') | Socialbase</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<button class="mobile-menu-toggle" id="menuToggle" onclick="toggleSidebar()"></button>

<div class="main-dashboard-container">

    <!-- Sidebar -->
    <aside class="sidebar-menu" id="sidebar">
        <h1 class="logo">Socialbase</h1>

        <div class="user-profile">
            <div class="profile-img-container">
                <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('assets/front/img/profile.png') }}" 
                     alt="{{ Auth::user()->name }}" class="profile-img" />
                <span class="notification-badge">4</span>
            </div>
            <h2 class="user-name">{{ Auth::user()->name }}</h2>
            <p class="user-email">{{ Auth::user()->email }}</p>
        </div>

        <nav class="nav-links">
            <ul>
                <li><a href="{{ route('dashboard') }}" class="active">Dashboard</a></li>
                <li><a href="#">Accounts</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="dashboard-content">

        @yield('content')

    </main>
</div>

<!-- JS -->
<script src="{{ asset('assets/front/js/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('assets/front/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/front/js/script.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@yield('script')
</body>
</html>
