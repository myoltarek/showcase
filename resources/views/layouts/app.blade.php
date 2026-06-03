<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon"/>
    <title>{{ config('app.name', 'Admin Panel') }}</title>



    {{-- Datatable --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <!-- Bootstrap CSS -->
    <!-- Boxicons for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Toastr --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #eef2f7, #f8f9fa);
        }

        /* Wrapper */
        #wrapper {
            display: flex;
            align-items: stretch;
            transition: all 0.3s;
        }

        /* Sidebar Styling - Light Theme */
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: #ffffff;
            color: #2c3e50;

            position: fixed;   /* fixed */
            top: 0;
            left: 0;
            height: 100vh;     /* full viewport height */

            overflow-y: auto;  /* sidebar scroll */
            overflow-x: hidden;

            transition: all 0.3s;
            box-shadow: 4px 0 20px rgba(0,0,0,0.05);
            border-right: 1px solid #eaeaea;
        }

        /* Header */
        #sidebar .sidebar-header {
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #eaeaea;
        }

        #sidebar .sidebar-header img {
            max-width: 120px;
        }

        /* Menu */
        #sidebar ul.components {
            padding: 15px 0;
        }

        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 1.05em;
            display: block;
            color: #6c757d;
            text-decoration: none;
            transition: all 0.25s ease;
            border-left: 3px solid transparent;
        }

        /* Hover Effect */
        #sidebar ul li a:hover {
            color: #0d6efd;
            background: #f1f5ff;
            border-left: 3px solid #0d6efd;
            padding-left: 25px;
        }

        /* Active State */
        #sidebar ul li.active > a {
            color: #0d6efd;
            background: #e7f1ff;
            border-left: 3px solid #0d6efd;
        }

        /* Dropdown Arrow Animation */
        .dropdown-toggle::after {
            transition: transform 0.3s;
        }

        .dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }

        /* Content Styling */
        #content {
            width: 100%;
            margin-left: 250px; /* sidebar width */
            padding: 20px;
            transition: .3s;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #ffffff, #f1f3f6);
            border: none;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            padding: 15px 20px;
        }

        /* Footer */
        .footer-text {
            font-size: 12px;
            color: #95a5a6;
            margin-top: 20px;
        }

        .sidebar-closed {
            margin-left: -250px;
        }

    </style>
    @stack('styles')
</head>

<body>

<div id="wrapper">
    <!-- Sidebar -->
    @include('include.sidebar')

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white px-4">
            <div class="container-fluid px-0">
                <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary border-0">
                    <i class="fas fa-bars fs-4"></i>
                </button>

                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 fw-bold">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <div class="dropdown">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'A' }}" class="rounded-circle cursor-pointer dropdown-toggle" data-bs-toggle="dropdown" width="35">
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item text-danger" href="#" onclick="document.getElementById('logout-form').submit();">Logout</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="container-fluid">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="text-center mt-5">
            <p class="footer-text">© {{ date('Y') }} MY Outsourcing Limited. All rights reserved.</p>
        </footer>
    </div>
</div>

<!-- Hidden Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <!-- Bootstrap JS & Icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <!-- Responsive -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

    <!-- Export Dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <!-- Export Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    {{-- Sweetalert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Toastr --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

<script>
    // ajax header setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // token
    var _token = "{{ csrf_token() }}";
    var table;

    // toastr alert message
    function notification(status, message){
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "500",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }

        switch (status) {
            case 'success':
            toastr.success(message);
            break;

            case 'error':
            toastr.error(message);
            break;

            case 'warning':
            toastr.warning(message);
            break;

            case 'info':
            toastr.info(message);
            break;
        }
    }

    $(document).ready(function(){
        // session flash message
        @if (Session::get('success'))
            notification('success',"{{ Session::get('success') }}")
        @elseif (Session::get('error'))
            notification('error',"{{ Session::get('error') }}")
        @elseif (Session::get('info'))
            notification('info',"{{ Session::get('info') }}")
        @elseif (Session::get('warning'))
            notification('warning',"{{ Session::get('warning') }}")
        @endif

        // tooltip
        $('[data-toggle="tooltip"]').tooltip();

        // datatable reload
        $(document).on('click', 'button.table-reload', function(){
            table.ajax.reload();
        });

        // reset btn
        $(document).on('click','.reset_btn',function(){
            $('form#store_or_update_form').find('.schedule-error').remove();
            $('#store_or_update_form select').selectpicker('val','');
            $('form#store_or_update_form')[0].reset();
        });

        // search table
        $(document).on('keyup keypress', 'input[name="search_here"]', function(){
            table.ajax.reload();
        });

    });

    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarCollapse');

    // Page load hole previous state apply korbe
    window.addEventListener('load', function () {
        const sidebarState = localStorage.getItem('sidebarState');

        if (sidebarState === 'closed') {
            sidebar.style.marginLeft = "-250px";
            document.getElementById('content').style.marginLeft = "0";
        }
    });

    // Toggle click
    toggleBtn.addEventListener('click', function () {
        const content = document.getElementById('content');

        if (sidebar.style.marginLeft === "-250px") {
            sidebar.style.marginLeft = "0px";
            content.style.marginLeft = "250px";
            localStorage.setItem('sidebarState', 'open');
        } else {
            sidebar.style.marginLeft = "-250px";
            content.style.marginLeft = "0";
            localStorage.setItem('sidebarState', 'closed');
        }
    });
</script>

@stack('scripts')
</body>
</html>
