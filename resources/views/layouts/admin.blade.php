<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Di bagian <head> -->
    <link rel="stylesheet"
        href="{{ asset('adminlte/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="/dashboard" class="nav-link">Dashboard</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Log Out') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="/dashboard" class="brand-link">
                <img src="{{ asset('assets/img/POSYANDU.png') }}" alt="Posyandu Logo"
                    class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">POSYANDU</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a href="/dashboard" class="nav-link">
                                    <i class="nav-icon fas fa-tachometer-alt"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/balita" class="nav-link">
                                    <i class="nav-icon fas fa-baby"></i>
                                    <p>Data Balita</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/orangtua" class="nav-link">
                                    <i class="nav-icon fas fa-users"></i>
                                    <p>Data Orang Tua</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/penimbangan" class="nav-link">
                                    <i class="nav-icon fas fa-balance-scale"></i>
                                    <p>Data Penimbangan</p>
                                </a>
                            </li>

                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-university"></i>
                                    <p>
                                        Data Keuangan
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/kasmasuk" class="nav-link">
                                            <i class="fas fa-plus nav-icon"></i>
                                            <p>Kas Masuk</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/kaskeluar" class="nav-link">
                                            <i class="fas fa-minus nav-icon"></i>
                                            <p>Kas Keluar</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/keuangan" class="nav-link">
                                            <i class="fas fa-file-invoice nav-icon"></i>
                                            <p>Rekapitulasi</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="/blog" class="nav-link">
                                    <i class="nav-icon fas fa-calendar"></i>
                                    <p>Data Jadwal Pelayanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/akun" class="nav-link">
                                    <i class="nav-icon fas fa-user"></i>
                                    <p>Data User</p>
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'petugas')
                            <li class="nav-item">
                                <a href="/penimbangan" class="nav-link">
                                    <i class="nav-icon fas fa-balance-scale"></i>
                                    <p>Data Penimbangan</p>
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'orang_tua')
                            <li class="nav-item">
                                <a href="/jadwal" class="nav-link">
                                    <i class="nav-icon fas fa-calendar"></i>
                                    <p>Jadwal Posyandu</p>
                                </a>
                            </li>
                        @endif
                    </ul>

                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            @yield('content')
        </div>
        <!-- /.content-wrapper -->

        <!-- Main Footer -->
        <footer class="main-footer">
            <strong>&copy; 2025 POSYANDU</strong> All rights reserved.
        </footer>
    </div>
    <!-- ./wrapper -->

    <!-- Scripts -->
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>


    @yield('footer')
    <script>
        $(document).ready(function() {
            $('.dateselect').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });
        });
    </script>
</body>

</html>
