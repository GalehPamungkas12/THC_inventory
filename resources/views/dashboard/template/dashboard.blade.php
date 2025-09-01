<!-- resources/views/dashboard/template/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Welcome')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('image/icon_THC.ICO') }}" />

    <!-- Font Awesome -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,900&display=swap" rel="stylesheet" />
    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('css/dash/sb-admin-2.min.css') }}" rel="stylesheet" />

    @stack('styles')

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #2563eb, #1e3a8a);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 0.5rem 1rem;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: #fff !important;
        }

        /* Buttons */
        .btn-modern {
            border-radius: 30px;
            font-size: 0.85rem;
            padding: 0.4rem 0.9rem;
            transition: all 0.2s ease-in-out;
            border: none;
        }
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        /* Warna tombol biru */
        .btn-primary-modern {
            background: linear-gradient(135deg, #2563eb, #1e3a8a);
            color: #fff !important;
        }
        .btn-primary-modern:hover {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
        }

        /* Warna tombol merah (Logout) */
        .btn-danger-modern {
            background: linear-gradient(135deg, #dc3545, #a71d2a);
            color: #fff !important;
        }
        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #a71d2a, #dc3545);
        }

        /* Footer */
        footer {
            background: #ffffff;
            border-top: 1px solid #e3e6f0;
            padding: 1rem;
            margin-top: 2rem;
            text-align: center;
            font-size: 0.85rem;
            color: #6c757d;
        }

        /* Content */
        main {
            min-height: 70vh;
        }

        /* Responsive */
        @media (max-width: 767px) {
            .navbar-nav {
                flex-direction: column;
                align-items: flex-end;
            }
            .navbar-nav .nav-item {
                width: 100%;
                margin-top: 0.5rem;
            }
            .navbar-nav .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand navbar-dark">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-home me-2"></i>{{ config('app.name', 'Laravel') }}
            </a>

            <ul class="navbar-nav d-flex flex-row align-items-center">
                @auth
                    <li class="nav-item me-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-modern btn-primary-modern">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>    
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-modern btn-danger-modern">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-modern btn-primary-modern">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    {{-- Konten --}}
    <div class="container py-4">
        <main>
            @yield('content')
        </main>
    </div>

    {{-- Footer --}}
   <footer class="text-center py-3">
    &copy; {{ date('Y') }} <strong>THC</strong>. All rights reserved.
</footer>


    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/dash/sb-admin-2.min.js') }}"></script>

    @stack('scripts')
</body>
</html>
