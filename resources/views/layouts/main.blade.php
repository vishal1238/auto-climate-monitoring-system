<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Auto Climate</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        /* Core dashboard colors and reusable variables */
        :root {
            --green-900: #0f3d23;
            --green-800: #145a32;
            --green-700: #1b7f3a;
            --green-500: #2ca24f;
            --bg-light: #f4fbf6;
            --text-dark: #183024;
        }

        body {
            font-family: "Figtree", sans-serif;
            background: radial-gradient(circle at top right, #e8f9ee 0%, #f5fbf7 45%, #f9fdfa 100%);
            color: var(--text-dark);
        }

        .app-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            height: 100vh;
            z-index: 1031;
            background: linear-gradient(155deg, #0f3d23 0%, #176c36 55%, #1f8b45 100%);
            box-shadow: 0 14px 35px rgba(7, 44, 24, 0.45);
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            padding: 1.25rem 1.4rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            color: #d8fce6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .brand-title {
            color: #ffffff;
            margin-bottom: 0;
            line-height: 1.2;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .brand-subtitle {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.78rem;
        }

        .sidebar-nav {
            padding: 1.1rem .8rem;
        }

        .sidebar-link {
            color: rgba(242, 255, 248, 0.88);
            border-radius: 12px;
            padding: .72rem .85rem;
            margin-bottom: .35rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            transition: all .2s ease;
            text-decoration: none;
        }

        .sidebar-link i {
            width: 18px;
            text-align: center;
        }

        .sidebar-link:hover {
            color: #ffffff;
            transform: translateX(2px);
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar-link.active {
            color: #ffffff;
            background: linear-gradient(130deg, rgba(255, 255, 255, 0.25), rgba(175, 247, 196, 0.22));
            box-shadow: 0 8px 18px rgba(6, 31, 18, 0.26);
        }

        .app-content {
            margin-left: 270px;
            min-height: 100vh;
            transition: margin .25s ease;
        }

        .app-navbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.87);
            backdrop-filter: blur(9px);
            border-bottom: 1px solid rgba(22, 95, 53, 0.1);
            box-shadow: 0 6px 22px rgba(16, 65, 37, 0.08);
        }

        .page-shell {
            padding: 1.55rem;
        }

        .glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.88), rgba(236, 251, 241, 0.8));
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 20px;
            box-shadow: 0 12px 28px rgba(19, 67, 39, 0.12);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .glass-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 30px rgba(19, 67, 39, 0.18);
        }

        .btn-green {
            background: linear-gradient(135deg, var(--green-700), var(--green-500));
            border: none;
            color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 18px rgba(35, 133, 72, .26);
            transition: all .2s ease;
        }

        .btn-green:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 13px 20px rgba(24, 98, 52, .32);
        }

        .avatar-dot {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #17a04a, #84e1a5);
            color: #ffffff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
        }

        .notify-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #dcefe1;
            background: #ffffff;
            position: relative;
        }

        .notify-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            min-width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #dc3545;
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        .notification-menu {
            width: min(360px, 92vw);
            max-height: 420px;
            overflow-y: auto;
            border: none;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(16, 65, 37, 0.18);
        }

        .notification-item {
            border-radius: 12px;
            padding: .75rem;
            background: #f8fcf9;
            border: 1px solid #e3f2e8;
        }

        .dropdown-toggle-no-caret::after {
            display: none;
        }

        .mobile-toggler {
            border: none;
            background: transparent;
            color: var(--green-800);
            font-size: 1.2rem;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-sidebar.show {
                transform: translateX(0);
            }

            .app-content {
                margin-left: 0;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.35);
                z-index: 1030;
                display: none;
            }

            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <aside id="appSidebar" class="app-sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <span class="logo-icon"><i class="fa-solid fa-leaf"></i></span>
            <div>
                <h5 class="brand-title">Auto Climate</h5>
                <div class="brand-subtitle">Smart Agriculture Panel</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-table-columns"></i> Dashboard
            </a>
            <a class="sidebar-link {{ request()->routeIs('sensor-data.*') ? 'active' : '' }}" href="{{ route('sensor-data.index') }}">
                <i class="fa-solid fa-database"></i> Sensor Data
            </a>
            <a class="sidebar-link {{ request()->routeIs('crop-recommendations.*') ? 'active' : '' }}" href="{{ route('crop-recommendations.index') }}">
                <i class="fa-solid fa-wheat-awn"></i> Crop AI
            </a>
            <a class="sidebar-link {{ request()->routeIs('alerts.*') ? 'active' : '' }}" href="{{ route('alerts.index') }}">
                <i class="fa-solid fa-triangle-exclamation"></i> Alerts
            </a>
            <a class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <i class="fa-solid fa-user-gear"></i> Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="sidebar-link border-0 bg-transparent text-white w-100 text-start"
                    type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </nav>
    </aside>

    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <section class="app-content">
        <nav class="navbar app-navbar px-3 px-lg-4">
            <div class="container-fluid p-0">
                <div class="d-flex align-items-center gap-3">
                    <button id="sidebarToggle" class="mobile-toggler d-lg-none" type="button">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h6 class="mb-0 fw-bold text-success">@yield('page-title', 'Dashboard')</h6>
                        <small class="text-muted">Auto Climate Monitoring System</small>
                    </div>
                </div>

                <ul class="nav d-none d-md-flex gap-1 mx-auto">
                    <li class="nav-item">
                        <a class="nav-link text-success fw-semibold {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-success fw-semibold {{ request()->routeIs('crop-recommendations.*') ? 'active' : '' }}" href="{{ route('crop-recommendations.index') }}">Crop AI</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-success fw-semibold {{ request()->routeIs('alerts.*') ? 'active' : '' }}" href="{{ route('alerts.index') }}">Alerts</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <div class="dropdown">
                        <button class="notify-btn dropdown-toggle-no-caret" data-bs-toggle="dropdown" type="button" aria-label="Notifications">
                            <i class="fa-regular fa-bell text-success"></i>
                            @if(($navbarNotificationCount ?? 0) > 0)
                                <span class="notify-badge">{{ $navbarNotificationCount }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notification-menu p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 fw-bold">Notifications</h6>
                                <span class="badge text-bg-success">{{ $navbarNotificationCount ?? 0 }} new</span>
                            </div>
                            <div class="d-grid gap-2">
                                @foreach(($navbarNotifications ?? collect()) as $notification)
                                    <div class="notification-item">
                                        <div class="d-flex gap-2">
                                            <span class="text-{{ $notification['tone'] === 'warning' ? 'warning' : ($notification['tone'] === 'info' ? 'primary' : 'success') }}">
                                                <i class="fa-solid {{ $notification['icon'] }}"></i>
                                            </span>
                                            <small class="mb-0">{{ $notification['message'] }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3 text-center">
                                <a href="{{ route('alerts.index') }}" class="small text-success text-decoration-none fw-semibold">View all alerts</a>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn border-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown" type="button">
                            <span class="avatar-dot">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            <i class="fa-solid fa-chevron-down small text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile Settings</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <main class="page-shell">
            @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const sidebar = document.getElementById('appSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                sidebarBackdrop.classList.toggle('show');
            });
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', () => {
                sidebar.classList.remove('show');
                sidebarBackdrop.classList.remove('show');
            });
        }
    </script>
    @stack('scripts')
    @include('partials.cookie-consent')
</body>

</html>