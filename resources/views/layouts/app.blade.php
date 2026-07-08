<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3 border-bottom shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                    <img src="{{ asset('logo.jpeg') }}" alt="" width="40" height="40" class="rounded-3 shadow-sm">
                    <span class="fw-bold fs-4 tracking-tight" style="color: var(--mc-teal);">MamaCare AI</span>
                </a>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                        <li class="nav-item px-3"><a class="nav-link" href="{{ url('/#features') }}">Features</a></li>
                        <li class="nav-item px-3"><a class="nav-link" href="{{ url('/#impact') }}">Our Impact</a></li>
                        <li class="nav-item px-3"><a class="nav-link" href="{{ url('/#solutions') }}">Solutions</a></li>
                        <li class="nav-item px-3"><a class="nav-link" href="{{ url('/#partners') }}">Partners</a></li>
                    </ul>

                    <div class="d-flex align-items-center gap-3">
                        @guest
                            <a href="{{ route('login') }}" class="btn fw-semibold text-dark">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm" style="background: var(--mc-teal); border: none;">Get Started</a>
                        @else
                            <div class="dropdown">
                                <a class="btn btn-outline-secondary dropdown-toggle px-4 rounded-pill" href="#" role="button" data-bs-toggle="dropdown">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2">
                                    <a class="dropdown-item py-2" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer class="bg-dark text-white py-5 mt-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <img src="{{ asset('logo.jpeg') }}" alt="MamaCare AI" width="32" height="32" class="rounded-2">
                            <span class="fw-bold fs-5">MamaCare AI</span>
                        </div>
                        <p class="text-secondary">Saving Mothers, Securing Futures. An AI-driven maternal health ecosystem for low-resource environments.</p>
                        <div class="d-flex gap-3 mt-4">
                            <a href="#" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="text-white fs-5"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="text-white fs-5"><i class="bi bi-linkedin"></i></a>
                            <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <h6 class="fw-bold mb-4">Platform</h6>
                        <ul class="list-unstyled text-secondary">
                            <li class="mb-2"><a href="{{ url('/#features') }}" class="text-decoration-none text-secondary">Features</a></li>
                            <li class="mb-2"><a href="{{ url('/#solutions') }}" class="text-decoration-none text-secondary">Solutions</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">USSD Support</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-lg-2">
                        <h6 class="fw-bold mb-4">Company</h6>
                        <ul class="list-unstyled text-secondary">
                            <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">About Us</a></li>
                            <li class="mb-2"><a href="{{ url('/#impact') }}" class="text-decoration-none text-secondary">Impact</a></li>
                            <li class="mb-2"><a href="{{ url('/#partners') }}" class="text-decoration-none text-secondary">Partners</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <h6 class="fw-bold mb-4">Newsletter</h6>
                        <p class="text-secondary small">Get updates on our impact and new features.</p>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control bg-transparent border-secondary text-white" placeholder="Email address">
                            <button class="btn btn-primary" type="button" style="background: var(--mc-teal); border: none;">Subscribe</button>
                        </div>
                    </div>
                </div>
                <hr class="my-5 border-secondary">
                <div class="d-flex justify-content-between align-items-center text-secondary small">
                    <p class="mb-0">&copy; {{ date('Y') }} MamaCare AI. All rights reserved.</p>
                    <div class="d-flex gap-4">
                        <a href="#" class="text-decoration-none text-secondary">Privacy</a>
                        <a href="#" class="text-decoration-none text-secondary">Terms</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
