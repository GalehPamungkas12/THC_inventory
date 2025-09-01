<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Sistem Inventaris Barang" />

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Dashboard')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('image/icon_THC.ico') }}" type="image/x-icon">

    <!-- Font Awesome -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,900&display=swap" rel="stylesheet" />

    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('css/dash/sb-admin-2.min.css') }}" rel="stylesheet" />

    <!-- DataTables CSS -->
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />

    @stack('styles')

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f6f9;
        }

        /* Sidebar gradient */
        .sidebar {
            background: linear-gradient(180deg, #2563eb 0%, #1e3a8a 100%);
        }

        .sidebar-dark .nav-item.active .nav-link,
        .sidebar-dark .nav-item .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        /* Sidebar brand logo */
        .sidebar-brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: #fff !important;
            text-decoration: none;
        }

        .sidebar-brand-icon {
            background: #fff;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .sidebar-brand-text {
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 8px;
            transition: color 0.3s ease;
        }

        .sidebar-brand:hover .sidebar-brand-icon {
            transform: rotate(10deg) scale(1.1);
        }

        .sidebar-brand:hover .sidebar-brand-text {
            color: #cbd5e1;
        }

        /* Tombol modern biru */
        .btn-primary-modern {
            background: linear-gradient(135deg, #2563eb, #1e3a8a);
            border: none;
            color: #fff !important;
        }

        .btn-primary-modern:hover {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff !important;
        }

        /* Footer */
        footer.sticky-footer {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/dashboard') }}">
                <div class="sidebar-brand-icon">
                    <img src="{{ asset('image/THC_icon.png') }}" alt="Logo Inventory"
                        style="width: 30px; height: 30px; object-fit: contain;">
                </div>
                <div class="sidebar-brand-text">Inventory</div>
            </a>
            <hr class="sidebar-divider my-2" />

            <!-- Menu umum -->
            <li class="nav-item @if(request()->is('dashboard')) active @endif">
                <a class="nav-link" href="{{ url('/dashboard') }}">
                    <i class="fas fa-home"></i><span>Home</span>
                </a>
            </li>
            <li class="nav-item @if(request()->is('chart')) active @endif">
                <a class="nav-link" href="{{ url('/chart') }}">
                    <i class="fas fa-chart-bar"></i><span>Data Chart</span>
                </a>
            </li>

            <hr class="sidebar-divider" />
            <div class="sidebar-heading text-white small">Kelola Peminjaman</div>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePeminjaman">
                    <i class="fas fa-folder"></i><span>Peminjaman Barang</span>
                </a>
                <div id="collapsePeminjaman" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded shadow-sm">
                        <a class="collapse-item" href="{{ url('/loan/create') }}">Peminjaman</a>
                        <a class="collapse-item" href="{{ url('/loan/kembali') }}">Pengembalian</a>
                        <a class="collapse-item" href="{{ url('/loan') }}">Data Peminjaman</a>
                    </div>
                </div>
            </li>

            <div class="sidebar-heading text-white small">Manajemen Barang</div>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDataBarang">
                    <i class="fas fa-boxes"></i><span>Data Barang</span>
                </a>
                <div id="collapseDataBarang" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded shadow-sm">
                        <a class="collapse-item" href="{{ url('/item') }}">Data Barang</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBarangRusak">
                    <i class="fas fa-box-open"></i><span>Data Barang Rusak</span>
                </a>
                <div id="collapseBarangRusak" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded shadow-sm">
                        <a class="collapse-item" href="{{ route('fault.index') }}">Data Barang Rusak</a>
                        @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'superadmin'))
                        <a class="collapse-item" href="{{ route('fault.create') }}">Tambah Barang Rusak</a>
                        @endif
                    </div>
                </div>
            </li>

            <div class="sidebar-heading text-white small">Maintenance</div>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMaintenance">
                    <i class="fas fa-tools"></i><span>Maintenance</span>
                </a>
                <div id="collapseMaintenance" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded shadow-sm">
                        <a class="collapse-item" href="{{ route('maintenance.index') }}">Data Maintenance</a>
                    </div>
                </div>
            </li>

            <div class="sidebar-heading text-white small">Manajemen Peminjam</div>
            <li class="nav-item @if(request()->is('karyawan') || request()->is('karyawan/*')) active @endif">
                <a class="nav-link" href="{{ url('/karyawan') }}">
                    <i class="fas fa-users"></i><span>Data Peminjam</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block" />
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar shadow-sm mb-3">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto align-items-center">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold">
                                    {{ Auth::check() ? Auth::user()->name : 'Guest' }}
                                </span>
                                <i class="fas fa-user-circle fa-lg text-primary"></i>
                            </a>
                            @auth
                            <div class="dropdown-menu dropdown-menu-right shadow-sm animated--fade-in">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-500"></i> Logout
                                </a>
                            </div>
                            @endauth
                        </li>
                    </ul>
                </nav>

                <main class="container-fluid py-3">
                    @yield('content')
                </main>
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white mt-auto shadow-sm">
                <div class="container my-auto text-center py-2">
                    <small>&copy; {{ config('app.name', 'THC') }} {{ date('Y') }}. All rights reserved.</small>
                </div>
            </footer>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-sm">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title">Konfirmasi Logout</h6>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">Pilih "Logout" untuk mengakhiri sesi Anda.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary-modern btn-sm" href="{{ route('logout') }}"
                        onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/dash/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('js/dash/demo/datatables-demo.js') }}"></script>
    @stack('scripts')
</body>

</html>
