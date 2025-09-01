<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    @yield('icon-cdn')

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f9fafb;
            transition: all 0.3s ease-in-out;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #2563eb, #1e3a8a);
            transition: all 0.3s ease-in-out;
        }
        .navbar .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 1.3rem;
        }
        .navbar .nav-link {
            color: #e0e7ff !important;
            transition: all 0.3s ease-in-out;
            position: relative;
            overflow: hidden;
        }
        .navbar .nav-link:hover {
            color: #fff !important;
            text-shadow: 0 0 8px rgba(255,255,255,0.8);
            transform: translateY(-1px);
        }
        .dropdown-menu {
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            animation: fadeIn 0.3s ease-in-out;
        }

        /* Ripple effect */
        .nav-link::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            transform: scale(0);
            background: rgba(255, 255, 255, 0.3);
            opacity: 0;
            transition: transform 0.5s, opacity 1s;
            pointer-events: none;
            top: 50%;
            left: 50%;
        }
        .nav-link:active::after {
            transform: translate(-50%, -50%) scale(3);
            opacity: 1;
            transition: 0s;
        }

        /* Konten utama */
        main {
            min-height: 80vh;
            animation: fadeInUp 0.6s ease-in-out;
        }

        /* Keyframes tambahan */
        @keyframes fadeIn {
            from {opacity:0;}
            to {opacity:1;}
        }
        @keyframes fadeInUp {
            from {opacity:0; transform: translateY(20px);}
            to {opacity:1; transform: translateY(0);}
        }

        /* Dark mode */
        body.dark-mode {
            background-color: #111827;
            color: #f3f4f6;
        }
        body.dark-mode .navbar {
            background: linear-gradient(90deg, #1f2937, #111827);
        }
        body.dark-mode .nav-link {
            color: #d1d5db !important;
        }
        body.dark-mode .nav-link:hover {
            color: #fff !important;
        }

        /* Toggle Button */
        .dark-toggle {
            cursor: pointer;
            font-size: 1.2rem;
            color: #e0e7ff;
            margin-left: 1rem;
            transition: transform 0.3s ease-in-out;
        }
        .dark-toggle:hover {
            transform: rotate(20deg) scale(1.1);
        }
    </style>
</head>
<body>
    <div id="app" class="animate__animated animate__fadeIn">
        <nav class="navbar navbar-expand-md shadow-sm animate__animated animate__fadeInDown">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name') }}
                </a>
                <button class="navbar-toggler text-white" type="button" data-toggle="collapse" 
                        data-target="#navbarSupportedContent" 
                        aria-controls="navbarSupportedContent" 
                        aria-expanded="false" 
                        aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side -->
                    <ul class="navbar-nav mr-auto"></ul>

                    <!-- Right Side -->
                    <ul class="navbar-nav ml-auto align-items-center">
                        {{-- Dark Mode Toggle --}}
                        <li class="nav-item">
                            <span class="dark-toggle" id="darkToggle">
                                <i class="fas fa-moon"></i>
                            </span>
                        </li>

                        @guest
                            @if (Route::has('login'))   
                                <li class="nav-item">
                                    <a class="nav-link ripple" href="{{ route('login') }}">
                                        <i class="fas fa-sign-in-alt"></i> {{ __('Login') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" 
                                   role="button" data-toggle="dropdown" 
                                   aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Hilangkan gap putih di halaman auth --}}
        @php
            $authPages = ['login', 'register', 'password.request', 'password.reset'];
        @endphp

        @if (Route::currentRouteName() && in_array(Route::currentRouteName(), $authPages))
            @yield('content')
        @else
            <main class="py-4">
                @yield('content')
            </main>
        @endif
    </div>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script>

    <script>
        // Dark mode toggle
        document.getElementById("darkToggle").addEventListener("click", function() {
            document.body.classList.toggle("dark-mode");
            this.innerHTML = document.body.classList.contains("dark-mode") 
                ? '<i class="fas fa-sun"></i>' 
                : '<i class="fas fa-moon"></i>';
        });
    </script>
</body>
</html>
