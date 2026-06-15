<header id="header" class="sticky-top-slide">
    <nav class="primary-menu navbar navbar-expand-lg bg-transparent border-bottom-0 text-3 fw-600 mt-3">
        <div class="container">
            <a class="logo" href="{{ route('home') }}">
                @php
                    $logoSetting = App\Models\LogoSetting::first();
                    $logoPath = $logoSetting && $logoSetting->logo_path ? asset($logoSetting->logo_path) : asset('images/logo.png');
                @endphp
                <img src="{{ $logoPath }}" alt="The Mist Logo" style="max-height: 60px; width: auto; object-fit: contain;">
            </a>

            <div id="header-nav" class="collapse navbar-collapse justify-content-center">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms') }}">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('restaurant') ? 'active' : '' }}" href="{{ route('restaurant') }}">Restaurant</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('banquets') ? 'active' : '' }}" href="{{ route('banquets') }}">Banquets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('spa') ? 'active' : '' }}" href="{{ route('spa') }}">Spa</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">Pages</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('services') }}">Services</a></li>
                            <li><a class="dropdown-item" href="{{ route('facilities') }}">Facilities</a></li>
                            <li><a class="dropdown-item" href="{{ route('gallery') }}">Gallery</a></li>
                            <li><a class="dropdown-item" href="{{ route('faqs') }}">FAQs</a></li>
                            <li><a class="dropdown-item" href="{{ route('testimonials') }}">Testimonials</a></li>
                            <li><a class="dropdown-item" href="{{ route('blog') }}">Blog</a></li>
                            <li><a class="dropdown-item" href="{{ route('coming-soon') }}">Coming Soon</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>

            <a href="{{ route('booking') }}" class="btn btn-new btn-primary text-capitalize rounded-pill text-nowrap ms-auto">
                <span class="btn-text"><span>Book Now</span></span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>
</header>

<style>
    /* Ensure logo doesn't overflow on mobile */
    .logo {
        display: inline-block;
        line-height: 1;
    }
    
    .logo img {
        max-height: 60px;
        width: auto;
        object-fit: contain;
    }
    
    /* For mobile devices */
    @media (max-width: 768px) {
        .logo img {
            max-height: 45px;
        }
    }
</style>