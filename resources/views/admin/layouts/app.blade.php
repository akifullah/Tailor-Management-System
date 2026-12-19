<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>Dashboard | {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A Full Tailor Management System" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/ZEB-TAILORS-Icon.png') }}">

    <!-- plugin css -->
    <link href="{{ asset('assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />


    <link href="{{ asset('assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- App css -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Dark Gold Theme -->
    <link href="{{ asset('assets/css/theme-dark-gold.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/theme-glass.css') }}?v=20261219e" rel="stylesheet" type="text/css" />
    <meta name="theme-color" content="#eef1f6">

    <!-- Icons -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <script src="{{ asset('assets/js/head.js') }}?v=20261219e"></script>
    <script>/* Amounts on screen: no ".00"; real decimals stay. */window.zebMoney=function(v){var n=Math.round((parseFloat(v)||0)*100)/100;return n%1===0?String(n):n.toFixed(2);};</script>
    <style>
        td {
            background-color: transparent !important;
        }
    </style>


    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-5-theme/1.3.0/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />
    {{-- <link href="
https://cdn.jsdelivr.net/npm/jameel-noori@1.1.2/jameel-noori.min.css
" rel="stylesheet"> --}}
</head>

<!-- body start -->

<body data-menu-color="dark" data-sidebar="default">

    <!-- Begin page -->
    <div id="app-layout">


        <!-- Topbar Start -->
        <div class="topbar-custom">
            <div class="container-fluid">
                <div class="d-flex justify-content-between">
                    <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                        <li>
                            <button class="button-toggle-menu nav-link">
                                <i data-feather="menu" class="noti-icon"></i>
                            </button>
                        </li>
                        <li class="d-none d-lg-block">
                            @php
                                $hour = \Carbon\Carbon::now()->hour;
                                if ($hour >= 5 && $hour < 12) {
                                    $greeting = 'Good Morning';
                                } elseif ($hour >= 12 && $hour < 18) {
                                    $greeting = 'Good Afternoon';
                                } else {
                                    $greeting = 'Good Evening';
                                }
                            @endphp
                            <h5 class="mb-0">{{ $greeting }}, {{ Auth::user()->name }}</h5>
                        </li>
                    </ul>

                    {{-- Header search: customers, measurements, orders, sewing orders --}}
                    <div class="zeb-search" id="zebSearch" data-url="{{ route('global.search') }}" role="search">
                        <i data-feather="search" class="zeb-search-icon"></i>
                        <input type="search" class="zeb-search-input" placeholder="Search name, phone, order number" autocomplete="off"
                            aria-label="Search customers, measurements and orders" aria-expanded="false" aria-controls="zebSearchPanel">
                        <div class="zeb-search-panel" id="zebSearchPanel" hidden></div>
                    </div>

                    <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">

                        <!-- Light/Dark Mode Button Themes -->
                        <li class="d-flex">
                            <button type="button" class="btn nav-link" id="light-dark-mode" title="Colours" aria-label="Colours">
                                <i data-feather="moon" class="align-middle dark-mode"></i>
                                <i data-feather="sun" class="align-middle light-mode"></i>
                                <span class="zeb-auto-dot" aria-hidden="true">A</span>
                            </button>
                        </li>

                        <!-- User Dropdown -->
                        <li class="dropdown notification-list topbar-dropdown">
                            <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown" href="#"
                                role="button" aria-haspopup="false" aria-expanded="false">
                                <img src="{{ asset('assets/images/users/user-13.jpg') }}" alt="user-image"
                                    class="rounded-circle" />
                                <span class="pro-user-name ms-1">{{ Auth::user()->name }} <i
                                        class="mdi mdi-chevron-down"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                                <!-- item-->
                                <div class="dropdown-header noti-title">
                                    <h6 class="text-overflow m-0">Welcome {{ Auth::user()->name }}!</h6>
                                </div>

                                <!-- item-->
                                {{-- <a class='dropdown-item notify-item' href='pages-profile.html'>
                                    <i class="mdi mdi-account-circle-outline fs-16 align-middle"></i>
                                    <span>My Account</span>
                                </a> --}}

                                <!-- item-->
                                {{-- <a class='dropdown-item notify-item' href='auth-lock-screen.html'>
                                    <i class="mdi mdi-lock-outline fs-16 align-middle"></i>
                                    <span>Lock Screen</span>
                                </a> --}}
                                @can('manage-roles-permissions')
                                    <a class="dropdown-item notify-item" href="{{ route('roles.index') }}">
                                        <i class="mdi mdi-shield fs-16 align-middle"></i>
                                        <span>Roles/Permissions</span>
                                    </a>
                                    {{-- <a class="dropdown-item notify-item" href="{{ route('permissions.index') }}">
                                        <i class="mdi mdi-key fs-16 align-middle"></i>
                                        <span>Permissions</span>
                                    </a> --}}
                                @endcan

                                <a class="dropdown-item notify-item" href="{{ route('worker.ledger') }}">
                                    <i data-feather="file-text" class="align-middle" style="width: 16px;"></i>
                                    <span> My Ledger </span>
                                </a>

                                <div class="dropdown-divider"></div>

                                <!-- item-->
                                <a class='dropdown-item notify-item' href='{{ route('logout') }}'>
                                    <i class="mdi mdi-location-exit fs-16 align-middle"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- end Topbar -->
        <!-- Left Sidebar Start -->
        <div class="app-sidebar-menu">
            <div class="h-100" data-simplebar>

                <!--- Sidemenu -->
                <div id="sidebar-menu">

                    <div class="logo-box">

                        <a class='logo logo-light'>
                            {{-- <h3 class="logo-text mt-3">TMS</h3> --}}
                            {{-- <span class="logo-sm">
                                <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="22">
                            </span> --}}
                            {{-- <span class="logo-lg">
                                <img src="{{ asset('assets/images/logo-light.png') }}" alt="" height="24">
                            </span> --}}
                        </a>
                        <a class='logo '>
                            {{-- <span class="logo-sm">
                                <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="22">
                            </span> --}}
                            <span class="logo-lg">
                                <img src="{{ asset('assets/images/ZEB-TAILORS-FABRICS-logo.png') }}" alt=""
                                    height="40">
                            </span>
                        </a>
                    </div>

                    <ul id="side-menu">

                        <li class="menu-title">Menu</li>

                        {{-- <li >
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'tp-link active' : '' }}">
                                <i data-feather="home"></i>
                                <span> Dashboard </span>
                            </a>
                        </li> --}}
                        @can('view-reports-customers')
                            <li>
                                <a href="{{ route('reports.dashboard') }}"
                                    class="{{ request()->routeIs('reports.dashboard') ? 'tp-link active' : '' }}">
                                    <i data-feather="bar-chart-2"></i>
                                    <span> Dashboard </span>
                                </a>
                            </li>
                        @endcan

                        <li>
                            <a href="{{ route('worker.dashboard') }}"
                                class="{{ request()->routeIs('worker.dashboard') ? 'tp-link active' : '' }}">
                                <i data-feather="bar-chart-2"></i>
                                <span> Worker Dashboard </span>
                            </a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('worker.ledger') }}"
                                class="{{ request()->routeIs('worker.ledger') ? 'tp-link active' : '' }}">
                                <i data-feather="file-text"></i>
                                <span> My Ledger </span>
                            </a>
                        </li> --}}
                        @can('manage-users')
                            <li>
                                <a href="{{ route('users.index') }}"
                                    class="{{ request()->routeIs('users.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="users"></i>
                                    <span> Users </span>
                                </a>
                            </li>
                        @endcan

                        @can('manage-workers')
                            <li>
                                <a href="{{ route('workers.types.index') }}"
                                    class="{{ request()->routeIs('workers.types.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="briefcase"></i>
                                    <span> Workers Types </span>
                                </a>
                            </li>
                        @endcan

                        @can('manage-customers')
                            <li>
                                <a href="{{ route('customers.index') }}"
                                    class="{{ request()->routeIs('customers.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="user"></i>
                                    <span> Customers </span>
                                </a>
                            </li>
                        @endcan

                        @can('manage-measurements')
                            <li>
                                <a href="{{ route('measurements.index') }}"
                                    class="{{ request()->routeIs('measurements.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="user"></i>
                                    <span> Measurements </span>
                                </a>
                            </li>
                        @endcan
                        @can('manage-brands')
                            <li>
                                <a href="{{ route('brands.index') }}"
                                    class="{{ request()->routeIs('brands.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="package"></i>
                                    <span> Brands </span>
                                </a>
                            </li>
                        @endcan
                        @can('manage-categories')
                            <li>
                                <a href="{{ route('categories.index') }}"
                                    class="{{ request()->routeIs('categories.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="grid"></i>
                                    <span> Categories </span>
                                </a>
                            </li>
                        @endcan
                        @can('manage-suppliers')
                            <li>
                                <a href="{{ route('suppliers.index') }}"
                                    class="{{ request()->routeIs('suppliers.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="truck"></i>
                                    <span> Suppliers </span>
                                </a>
                            </li>
                        @endcan

                        @can('manage-sewing-orders')
                            <li>
                                <a href="{{ route('sewing-orders.index') }}"
                                    class="{{ request()->routeIs('sewing-orders.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="scissors"></i>
                                    <span> Sewing Orders </span>
                                </a>
                            </li>
                        @endcan
                        @can('manage-workers')
                            <li>
                                <a href="{{ route('admin.workers.ledger.index') }}"
                                    class="{{ request()->routeIs('admin.workers.ledger.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="file-text"></i>
                                    <span> Workers Ledger </span>
                                </a>
                            </li>
                        @endcan

                        @canany(['manage-purchases', 'manage-products', 'manage-orders', 'manage-expenses'])
                            <li class="menu-title mt-2">Inventory</li>
                        @endcan
                        @can('manage-products')
                            <li>
                                <a href="{{ route('products.index') }}"
                                    class="{{ request()->routeIs('products.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="box"></i>
                                    <span> Products </span>
                                </a>
                            </li>
                        @endcan
                        @can('manage-purchases')
                            <li>
                                <a href="{{ route('purchases.index') }}"
                                    class="{{ request()->routeIs('purchases.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="download"></i>
                                    <span> Purchases (Stock In) </span>
                                </a>
                            </li>
                        @endcan
                        @can('manage-expenses')
                            <li>
                                <a href="{{ route('expenses.index') }}"
                                    class="{{ request()->routeIs('expenses.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="dollar-sign"></i>
                                    <span> Expenses </span>
                                </a>
                            </li>
                        @endcan
                        @can('manage-orders')
                            <li>
                                <a href="{{ route('orders.index') }}"
                                    class="{{ request()->routeIs('orders.*') ? 'tp-link active' : '' }}">
                                    <i data-feather="shopping-cart"></i>
                                    <span> Orders </span>
                                </a>
                            </li>
                        @endcan

                        @canany(['view-reports-dashboard', 'view-reports-sales', 'view-reports-customers',
                            'view-reports-suppliers', 'view-reports-inventory-history', 'view-reports-customer-ledger',
                            'view-reports-supplier-ledger', 'view-reports-transactions',
                            'view-reports-pending-transactions', 'view-reports-completed-transactions',
                            'view-reports-user-transactions', 'view-reports-customer-transactions',
                            'view-reports-supplier-transactions'])
                            <li class="menu-title mt-2">Reports</li>
                        @endcanany


                        @can('view-reports-sales')
                            <li>
                                <a href="{{ route('reports.sales') }}"
                                    class="{{ request()->routeIs('reports.sales') ? 'tp-link active' : '' }}">
                                    <i data-feather="trending-up"></i>
                                    <span> Sales Report </span>
                                </a>
                            </li>
                        @endcan
                        {{-- <li>
                            <a href="{{ route('reports.customers') }}"
                                class="{{ request()->routeIs('reports.customers') ? 'tp-link active' : '' }}">
                                <i data-feather="users"></i>
                                <span> Customer Ledger </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.suppliers') }}"
                                class="{{ request()->routeIs('reports.suppliers') ? 'tp-link active' : '' }}">
                                <i data-feather="pie-chart"></i>
                                <span> Supplier Ledger </span>
                            </a>
                        </li> --}}
                        @can('view-reports-inventory-history')
                            <li>
                                <a href="{{ route('reports.inventory-history') }}"
                                    class="{{ request()->routeIs('reports.inventory-history') ? 'tp-link active' : '' }}">
                                    <i data-feather="activity"></i>
                                    <span> Inventory History </span>
                                </a>
                            </li>
                        @endcan
                        @can('view-reports-customer-transactions')
                            <li>
                                <a href="{{ route('reports.customer-transactions') }}"
                                    class="{{ request()->routeIs('reports.customer-transactions') ? 'tp-link active' : '' }}">
                                    <i data-feather="users"></i>
                                    <span> Customer Ledger </span>
                                </a>
                            </li>
                        @endcan
                        @can('view-reports-supplier-transactions')
                            <li>
                                <a href="{{ route('reports.supplier-transactions') }}"
                                    class="{{ request()->routeIs('reports.supplier-transactions') ? 'tp-link active' : '' }}">
                                    <i data-feather="truck"></i>
                                    <span> Supplier Ledger </span>
                                </a>
                            </li>
                        @endcan
                        @can('view-reports-transactions')
                            <li>
                                <a href="{{ route('reports.transactions') }}"
                                    class="{{ request()->routeIs('reports.transactions') ? 'tp-link active' : '' }}">
                                    <i data-feather="dollar-sign"></i>
                                    <span> All Transactions </span>
                                </a>
                            </li>
                        @endcan
                        @can('view-reports-pending-transactions')
                            <li>
                                <a href="{{ route('reports.pending-transactions') }}"
                                    class="{{ request()->routeIs('reports.pending-transactions') ? 'tp-link active' : '' }}">
                                    <i data-feather="clock"></i>
                                    <span> Pending Transactions </span>
                                </a>
                            </li>
                        @endcan
                        @can('view-reports-completed-transactions')
                            <li>
                                <a href="{{ route('reports.completed-transactions') }}"
                                    class="{{ request()->routeIs('reports.completed-transactions') ? 'tp-link active' : '' }}">
                                    <i data-feather="check-circle"></i>
                                    <span> Completed Transactions </span>
                                </a>
                            </li>
                        @endcan
                        {{-- <li>
                            <a href="{{ route('reports.user-transactions') }}"
                                class="{{ request()->routeIs('reports.user-transactions') ? 'tp-link active' : '' }}">
                                <i data-feather="user-check"></i>
                                <span> User Transactions </span>
                            </a>
                        </li> --}}


                    </ul>

                </div>
                <!-- End Sidebar -->

                <div class="clearfix"></div>

            </div>
        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                @yield('content')

            </div> <!-- content -->

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col fs-13 text-muted text-center">
                            &copy;
                            {{ date('Y') }} - Made with <span class="mdi mdi-heart text-danger"></span> by <a
                                href="https://webspires.com.pk" target="_blank"
                                class="text-reset fw-semibold">Webspires</a>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->

        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

    <!-- Vendor -->
    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    {{-- 
    <!-- Datatables js -->
    <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>

    <!-- dataTables.bootstrap5 -->
    <script src="assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>

    <!-- buttons.colVis -->
    <script src="assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    <script src="assets/libs/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>

    <!-- buttons.bootstrap5 -->
    <script src="assets/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js"></script>

    <!-- dataTables.keyTable -->
    <script src="assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="assets/libs/datatables.net-keytable-bs5/js/keyTable.bootstrap5.min.js"></script>

    <!-- dataTable.responsive -->
    <script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>


    <!-- dataTables.select -->
    <script src="assets/libs/datatables.net-select/js/dataTables.select.min.js"></script>
    <script src="assets/libs/datatables.net-select-bs5/js/select.bootstrap5.min.js"></script> --}}


    <!-- Vector map-->
    <script src="{{ asset('assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jsvectormap/maps/world-merc.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>


    <!-- App js-->
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            $('.data-table').DataTable();
        });
    </script>

    <script src="{{ asset('assets/js/zeb-search.js') }}?v=20261219e"></script>
    @yield('js')


</body>


</html>
