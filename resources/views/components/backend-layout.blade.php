<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? $attributes->get('title', 'Admin Dashboard') }}</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="{{ asset('backend/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/dist/css/custom.css') }}">

    @stack('styles')

    <!-- Theme goes last so it wins -->
    <link rel="stylesheet" href="{{ asset('backend/dist/css/admin-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/dist/css/tables.css') }}">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-inline-block">
                    <a href="{{ url('/admin/dashboard') }}" class="nav-link rh-brand">
                        <i class="fas fa-leaf text-success mr-1"></i> Root &amp; Harvest
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link" title="Visit website">
                        <i class="fas fa-external-link-alt"></i>
                        <span class="d-none d-md-inline ml-1">Visit website</span>
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                        <img src="{{ asset('backend/dist/img/user2-160x160.jpg') }}" class="img-circle mr-2"
                            alt="Admin" style="width: 30px; height: 30px; object-fit: cover;">
                        <span class="d-none d-md-inline">Admin</span>
                        <i class="fas fa-chevron-down ml-2 small"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <span class="dropdown-header">Administrator</span>
                        <div class="dropdown-divider"></div>
                        <form action="{{ url('/admin/logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-1">
            <a href="{{ url('/admin/dashboard') }}" class="brand-link text-center">
                <span class="brand-text">Admin Panel</span>
            </a>

            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/admin/products') }}" class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-box"></i>
                                <p>Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.enquiries') }}" class="nav-link {{ request()->is('admin/enquiries*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-comments"></i>
                                <p>Enquiries</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/admin/settings') }}" class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>Settings</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            {{ $slot }}
        </div>

        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>

    <script src="{{ asset('backend/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('backend/dist/js/adminlte.min.js') }}"></script>

    @stack('scripts')
</body>

</html>