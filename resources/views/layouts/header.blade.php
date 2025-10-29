<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center">

        <a href="index.html" class="logo d-flex align-items-center me-auto">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <!-- <img src="assets/img/logo.png" alt=""> -->
            <h1 class="sitename">Innovative<span>.</h1><span></span>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                </li>
                <li><a href="{{ route('layanan') }}"
                        class="{{ request()->routeIs('layanan') ? 'active' : '' }}">Services</a></li>
                <li><a href="{{ route('portfolio') }}"
                        class="{{ request()->routeIs('portfolio') ? 'active' : '' }}">Portfolio</a></li>
                <li><a href="{{ route('contact') }}"
                        class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
            </ul>
            <button type="button" class="mobile-nav-toggle d-xl-none" aria-label="Toggle navigation" aria-controls="navmenu"
                aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
        </nav>

    </div>
</header>
