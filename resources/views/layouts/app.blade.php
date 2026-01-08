<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Bonsa')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/boxicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
</head>

<body>

<!-- Navbar -->
<div class="navbar-area">
    <div class="main-nav top-nav">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
                </a>

                <div class="collapse navbar-collapse mean-menu">
                    <ul class="navbar-nav m-auto">

                        @auth
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                            </li>

                            @if(Auth::user()->role === 'admin')
                                  <li class="nav-item"><a href="{{ route('ekskul.index') }}" class="nav-link">Ekskul</a></li>
                                  <li class="nav-item"><a href="{{ route('jadwal-ekskul.index') }}" class="nav-link">Jadwal Ekskul</a></li>
                                  <li class="nav-item"><a href="{{ route('absensi.index') }}" class="nav-link">Absensi</a></li>
                                  <li class="nav-item"><a href="{{ route('nilai.index') }}" class="nav-link">Nilai</a></li>
                                  <li class="nav-item"><a href="{{ route('registrasi-ekskul.index') }}" class="nav-link">Registrasi Ekskul</a></li>
                                  <li class="nav-item"><a href="{{ route('siswa.index') }}" class="nav-link">Siswa</a></li>
                                  <li class="nav-item"><a href="{{ route('guru.index') }}" class="nav-link">Guru</a></li>
                                  <li class="nav-item"><a href="{{ route('kelas.index') }}" class="nav-link">Kelas</a></li>
                                  <li class="nav-item"><a href="{{ route('jurusan.index') }}" class="nav-link">Jurusan</a></li>
                                  <li class="nav-item"><a href="{{ route('rombel.index') }}" class="nav-link">Rombel</a></li>
                            @elseif(Auth::user()->role === 'siswa')
                                  <li class="nav-item"><a href="{{ route('registrasi-ekskul.index') }}" class="nav-link">Daftar Ekskul</a></li>
                                  <li class="nav-item"><a href="{{ route('absensi.index') }}" class="nav-link">Absensi</a></li>
                                  <li class="nav-item"><a href="{{ route('nilai.index') }}" class="nav-link">Nilai</a></li>
                            @elseif(Auth::user()->role === 'guru' || Auth::user()->role === 'instruktur')
                                  <li class="nav-item">
        <a href="{{ route('registrasi-ekskul.index') }}" class="nav-link">
            Registrasi Ekskul
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('absensi.index') }}" class="nav-link">
            Absensi Ekskul
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('nilai.index') }}" class="nav-link">
            Input Nilai
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('rombel.index') }}" class="nav-link">
            Rombel
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('kelas.index') }}" class="nav-link">
            Kelas
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('jurusan.index') }}" class="nav-link">
            Jurusan
        </a>
    </li>
                            @elseif(Auth::user()->role === 'walikelas')
                                  <li class="nav-item"><a href="{{ route('registrasi-ekskul.index') }}" class="nav-link">Ekskul Siswa</a></li>
                            @endif

                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="nav-link btn btn-link p-0">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Sign In</a></li>
                            <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Sign Up</a></li>
                        @endauth

                    </ul>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- End Navbar -->

<!-- Main Content -->
<main class="py-5" style="min-height:70vh">
    @yield('content')
</main>

    <!-- Footer Area -->
    <footer id="footer" class="footer-area bg-footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-single">
                            <div class="footer-single-content">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('assets/img/footer-logo.png') }}" alt="Logo">
                                </a>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum efficitur convallis arcu, id dapibus nulla tincidunt.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="bottom-text text-center">
                            <p>
                                Copyright © {{ date('Y') }} Bonsa. All Rights Reserved by
                                <a href="https://hibootstrap.com/" target="_blank">HiBootstrap</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Area End -->

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/meanmenu.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('assets/js/form-validator.min.js') }}"></script>
    <script src="{{ asset('assets/js/contact-form-script.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    @stack('scripts')
</body>
</html>