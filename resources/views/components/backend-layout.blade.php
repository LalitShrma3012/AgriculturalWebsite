<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- IonIcons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Admin Dashboard Theme -->
    <link rel="stylesheet" href="{{ asset('backend/dist/css/adminlte.min.css') }}">

    <link rel="stylesheet" href="{{ asset('backend/dist/css/custom.css') }}">

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">


        <!-- Professional Admin Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark shadow-sm border-bottom">

            <!-- Left Navbar Links -->
            <ul class="navbar-nav align-items-center">

                <!-- Sidebar Toggle -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>

                <!-- Brand -->
                <li class="nav-item d-none d-md-inline-block">
                    <a href="{{ url('/admin/dashboard') }}" class="nav-link font-weight-bold text-dark">
                        <i class="fas fa-leaf text-success mr-1"></i>
                        ROOT & HARVEST
                    </a>
                </li>
         
            </ul>

            <!-- Right Navbar Links -->
            <ul class="navbar-nav ml-auto align-items-center">

                <!-- Visit Website -->
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link" title="Visit Website">
                        <i class="fas fa-external-link-alt"></i>
                        <span class="d-none d-md-inline ml-1">Visit Website</span>
                    </a>
                </li>

                
                <!-- Admin Profile -->
                <li class="nav-item dropdown">

                    <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">

                        <img src="{{ asset('backend/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-1 mr-2"
                            alt="Admin" style="width: 30px; height: 30px; object-fit: cover;">

                        <span class="d-none d-md-inline font-weight-bold">
                            Admin
                        </span>

                        <i class="fas fa-chevron-down ml-2 small"></i>

                    </a>

                    <div class="dropdown-menu dropdown-menu-right shadow">

                        <span class="dropdown-header font-weight-bold">
                            Administrator
                        </span>

                        <div class="dropdown-divider"></div>

                        <a href="{{ url('/') }}" class="dropdown-item">
                            <i class="fas fa-globe mr-2 text-success"></i>
                            Visit Website
                        </a>

                        <div class="dropdown-divider"></div>

                        <!-- Logout: connect this to your authentication route -->
                        <form action="{{ url('/admin/logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </button>
                        </form>

                    </div>

                </li>

            </ul>

        </nav>
        <!-- /.navbar -->

        <!-- /.navbar -->

        <!-- Main Sidebar: shared navigation -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="{{ url('/admin/dashboard') }}" class="brand-link text-center">
                <span class="brand-text font-weight-light"><strong>ADMIN DASHBOARD</strong></span>
            </a>

            <div class="sidebar">

                <!-- Sidebar Menu: original AdminLTE menu structure -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        <li class="nav-item menu-open">
                            <a href="{{ url('/admin/dashboard') }}"
                                class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                                <p><i class="nav-icon fas fa-tachometer-alt"></i>Dashboard</i></p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ url('/admin/products') }}"
                                class="nav-link {{ request()->is('admin/products') ? 'active' : ''}}">
                                <p><i class="nav-icon fas fa-box"></i>Product</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.enquiries') }}"
                                class="nav-link {{ request()->is('admin/enquiries') ? 'active' : ''}}">
                                <p><i class="nav-icon fas fa-comments"></i>Enquiries</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/admin/settings') }}"
                                class="nav-link {{ request()->is('admin/settings') ? 'active' : ''}}">
                                <p><i class="nav-icon fas fa-cog"></i>Settings</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Page-specific content is injected here by each child Blade view -->
        <div class="content-wrapper">
            {{ $slot }}
        </div>

        <!-- Control Sidebar: shared AdminLTE component -->
        <aside class="control-sidebar control-sidebar-dark"></aside>

    </div>

    <!-- Shared JavaScript dependencies -->
    <script src="{{ asset('backend/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('backend/dist/js/adminlte.min.js') }}"></script>

    @stack('scripts')
</body>

</html>