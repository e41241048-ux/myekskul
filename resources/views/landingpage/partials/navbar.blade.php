<header id="header" class="header d-flex align-items-center fixed-top">
    <div
        class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto me-xl-0">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <!-- <img src="assets/img/logo.png" alt=""> -->
            <h1 class="sitename">MyEkskul</h1>
        </a>

        @php
            $isHome = request()->routeIs('home');
            $homePrefix = $isHome ? '' : route('home');
        @endphp

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ $homePrefix }}#beranda" class="{{ $isHome ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ $homePrefix }}#ekskul">Daftar Ekskul</a></li>
                <li><a href="{{ $homePrefix }}#kegiatan">Daftar Kegiatan</a></li>
                <li><a href="{{ $homePrefix }}#contact">Kontak</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" href="{{ route('login') }}">Login</a>

    </div>
</header>
