<footer id="footer" class="footer-dark">
    <div class="hero-wrap section pb-0">
        <div class="hero-mask opacity-9 bg-black"></div>
        @php
            // Reuse the same background image field from HomeSetting if admin stores footer bg here.
            $footerBg = $homeSetting->background_image ?? null;

            // If DB value is a filename only, prefix it.
            if($footerBg && !str_contains($footerBg, '/')) {
                $footerBg = 'uplodes/home/' . $footerBg;
            }

            // If DB value is already a relative path starting with uplodes/, storage/, or images/, keep it.
            if($footerBg && !str_starts_with($footerBg, 'uplodes/') && !str_starts_with($footerBg, 'storage/') && !str_starts_with($footerBg, 'images/')) {
                // Fallback: treat it as uplodes/home/
                $footerBg = 'uplodes/home/' . basename($footerBg);
            }

            $footerBgUrl = asset('images/footer-bg.jpg');
            if($footerBg) {
                $footerBgUrl = str_starts_with($footerBg, 'uplodes/home/')
                    ? route('uploads.home.show', ['filename' => basename($footerBg)])
                    : asset($footerBg);
            }
        @endphp
        <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ $footerBgUrl }}');"></div>
        <div class="hero-content">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-sm-7 col-md-6 col-lg-4">
                        <div class="mb-4">
                            <a href="{{ route('home') }}">
                                @php
                                    $logoSetting = App\Models\LogoSetting::first();
                                    $logoPath = $logoSetting && $logoSetting->logo_path ? asset($logoSetting->logo_path) : asset('images/logo.png');
                                @endphp
                                <img src="{{ $logoPath }}" alt="The Mist Logo" style="max-height: 60px; width: auto; object-fit: contain;">
                            </a>
                        </div>
                        <p class="text-3">Welcome to Hotel The Mist, a luxurious haven in the United States. Nestled in the heart of Los Angeles, our hotel offers modern elegance and warm hospitality.</p>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-3 ms-auto">
                        <ul class="nav flex-column fw-500">
                            <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('rooms') }}">Rooms</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('restaurant') }}">Restaurant</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('banquets') }}">Banquets</a></li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('spa') }}">Spa 
                                    <span class="badge bg-primary text-1 fw-600 rounded-pill text-uppercase ms-1">New</span>
                                </a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    @php
                        $footerPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
                        $footerCompanyName = optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel';
                        $footerPhoneTel = optional($socialLinks)->phone
                            ? 'tel:' . preg_replace('/[^\d+]/', '', optional($socialLinks)->phone)
                            : 'tel:+0604445346';
                        $footerEmail = optional($socialLinks)->email ?: 'info@themist.com';
                        $footerAddress = optional($socialLinks)->address ?: '423 W 9th St, Los Angeles, CA 90014, United States';
                        $footerFacebook = optional($socialLinks)->facebook_url ?: 'http://www.facebook.com/';
                        $footerTwitter = optional($socialLinks)->twitter_url ?: 'http://www.x.com/';
                        $footerInstagram = optional($socialLinks)->instagram_url ?: 'http://www.instagram.com/';
                        $footerWhatsapp = optional($socialLinks)->whatsapp_url ?: 'http://www.whatsapp.com/';
                    @endphp
                    <div class="col-12 col-lg-4">
                        <div class="d-flex gap-4 mb-3">
                            <span class="text-7 me-1"><i class="fa-solid fa-location-dot"></i></span>
                            <div class="text-3 lh-lg">{{ $footerAddress }}</div>
                        </div>
                        <a href="{{ $footerPhoneTel }}" class="d-flex align-items-center gap-4 mb-1 link-primary link-offset-2 link-underline-opacity-0 link-underline-opacity-100-hover">
                            <span class="text-6"><i class="fa-solid fa-phone-volume"></i></span>
                            <div class="text-5 fw-700 lh-lg">{{ $footerPhone }}</div>
                        </a>
                        <a href="mailto:{{ $footerEmail }}" class="d-flex align-items-center gap-4 link-light link-offset-2 link-underline-opacity-0 link-underline-opacity-100-hover">
                            <span class="text-6"><i class="fa-solid fa-envelope"></i></span>
                            <div class="text-5 fw-600 lh-lg">{{ $footerEmail }}</div>
                        </a>
                        <div class="mt-3">
                            <ul class="social-icons social-icons-light">
                                <li><a href="{{ $footerFacebook }}" target="_blank" rel="noopener noreferrer" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="{{ $footerTwitter }}" target="_blank" rel="noopener noreferrer" title="X"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="{{ $footerInstagram }}" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="{{ $footerWhatsapp }}" target="_blank" rel="noopener noreferrer" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-copyright">
                <div class="container">
                    <div class="row gy-3">
                        <div class="col-lg">
                            <p class="text-3 text-center mb-2">Copyright &copy; {{ date('Y') }} <a class="fw-500 link-primary link-offset-2 link-underline link-underline-opacity-0 link-underline-opacity-100-hover" style="cursor: default; text-decoration: none;">{{ $footerCompanyName }}</a>. All Rights Reserved.</p>
                            <p class="text-3 text-center mb-0">Designed and Developed by <a class="fw-500 link-primary link-offset-2 link-underline link-underline-opacity-0 link-underline-opacity-100-hover" style="cursor: default; text-decoration: none;">Subhajit Bag (use your name)</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Ensure footer logo is properly sized */
    .footer-dark .logo img,
    footer img {
        max-height: 60px;
        width: auto;
        object-fit: contain;
    }
    
    @media (max-width: 768px) {
        .footer-dark .logo img,
        footer img {
            max-height: 45px;
        }
    }
</style>
