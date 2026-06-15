@extends('layouts.app')

@section('title', 'The Mist - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'The Mist is responsive bootstrap 5 luxury hotel HTML template.')

@section('content')
@php
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
    $companyName = optional($socialLinks)->company_name ?: 'The Mist';
    
    // Debug: Check what's in homeSetting
    $heroImagePath = null;
    $bgImagePath = null;
    $bgImagePath2 = null;
    
    if(isset($homeSetting) && $homeSetting) {
        // Check for hero image
        if($homeSetting->hero_image) {
            // Try different possible paths
            $possibleHeroPaths = [
                $homeSetting->hero_image,
                'storage/' . $homeSetting->hero_image,
                'uplodes/home/' . basename($homeSetting->hero_image),
                'public/' . $homeSetting->hero_image,
                'storage/app/public/' . $homeSetting->hero_image
            ];
            
            foreach($possibleHeroPaths as $path) {
                if(file_exists(public_path($path))) {
                    $heroImagePath = $path;
                    break;
                }
            }
            
            // If still not found, try direct path from database
            if(!$heroImagePath && file_exists(base_path($homeSetting->hero_image))) {
                $heroImagePath = $homeSetting->hero_image;
            }
        }
        
        // Check for background image
        if($homeSetting->background_image) {
            // Try different possible paths
            $possibleBgPaths = [
                $homeSetting->background_image,
                'storage/' . $homeSetting->background_image,
                'uplodes/home/' . basename($homeSetting->background_image),
                'public/' . $homeSetting->background_image,
                'storage/app/public/' . $homeSetting->background_image
            ];
            
            foreach($possibleBgPaths as $path) {
                if(file_exists(public_path($path))) {
                    $bgImagePath = $path;
                    break;
                }
            }
            
            // If still not found, try direct path from database
            if(!$bgImagePath && file_exists(base_path($homeSetting->background_image))) {
                $bgImagePath = $homeSetting->background_image;
            }
        }

        // Check for second background image
        if($homeSetting->background_image_2) {
            // Try different possible paths
            $possibleBgPaths2 = [
                $homeSetting->background_image_2,
                'storage/' . $homeSetting->background_image_2,
                'uplodes/home/' . basename($homeSetting->background_image_2),
                'public/' . $homeSetting->background_image_2,
                'storage/app/public/' . $homeSetting->background_image_2
            ];

            foreach($possibleBgPaths2 as $path) {
                if(file_exists(public_path($path))) {
                    $bgImagePath2 = $path;
                    break;
                }
            }

            // If still not found, try direct path from database
            if(!$bgImagePath2 && file_exists(base_path($homeSetting->background_image_2))) {
                $bgImagePath2 = $homeSetting->background_image_2;
            }
        }
    }
@endphp
<div id="content" role="main">
    <!-- Intro -->
    <section class="hero-wrap">
        <div class="hero-bg swiper" data-effect="fade" data-speed="1500" data-loop="true" data-autoplay="true" data-margin="0" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="hero-mask bg-dark opacity-6"></div>
                    <div class="slide-bg" style="background-image: url('{{ $bgImagePath ? asset($bgImagePath) : asset('images/slider/slide-1.jpg') }}');"></div>
                </div>
                <div class="swiper-slide">
                    <div class="hero-mask bg-dark opacity-6"></div>
                    <div class="slide-bg" style="background-image: url('{{ $bgImagePath2 ? asset($bgImagePath2) : asset('images/slider/slide-2.jpg') }}');"></div>
                </div>
            </div>
        </div>
        
        <div class="hero-content section pb-0 d-flex flex-column min-vh-100">
            <div class="container my-auto py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 col-xl-7 text-center text-lg-start wow fadeInLeft">
                        <p class="mb-4"><span class="text-3 text-light text-uppercase fw-600 rounded-pill border border-light border-opacity-25 px-3 py-1">{{ $homeSetting->heading ?? 'Luxury Hotel Experience' }}</span></p>
                        <h2 class="text-17 text-white fw-600 lh-sm mb-4">{!! nl2br(e($homeSetting->title ?? 'Make Your Plan, <br class="d-none d-xl-block">Enjoy Your Trip')) !!}</h2>
                        
                        <div class="row align-items-center justify-content-center justify-content-lg-start gap-3 pt-3">
                            <div class="col-sm-auto">
                                <div class="bg-black rounded-4 p-3 d-inline-flex align-items-center gap-3">
                                    <div class="text-primary text-7 d-inline-flex"><i class="fa-solid fa-phone-volume"></i></div>
                                    <div class="vr my-1 bg-white"></div>
                                    <div class="text-start">
                                        <div class="text-2 fw-600 text-light text-opacity-75 mb-1">Call us for Inquiry:</div>
                                        <h3 class="text-4 text-white fw-700 mb-0">{{ $cPhone }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-auto">
                                <a class="fw-500 link-primary link-offset-2 link-underline-opacity-100 link-underline-opacity-0-hover" href="{{ $homeSetting->btn_link ?? route('rooms') }}">{{ $homeSetting->btn_text ?? 'Rooms & Suites' }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-5 wow fadeInRight">
                        <div class="bg-black bg-opacity-75 rounded-5 p-4">
                            <div class="m-3">
                                <h3 class="text-8 fw-600 text-white text-center mb-4">Book Your <span class="text-primary">Stay</span></h3>
                                <form id="searchHotels" class="form-dark" method="post" action="{{ route('booking') }}">
                                    @csrf
                                    <div class="row gy-3 gx-3">
                                        <div class="col-12">
                                            <label class="form-label text-3 fw-600" for="searchCheckIn">Check In:</label>
                                            <div class="position-relative">
                                                <input id="searchCheckIn" type="text" class="form-control rounded-pill" required placeholder="Check In" name="check_in">
                                                <span class="icon-inside"><i class="fa-regular fa-calendar-alt"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label text-3 fw-600" for="searchCheckOut">Check Out:</label>
                                            <div class="position-relative">
                                                <input id="searchCheckOut" type="text" class="form-control rounded-pill" required placeholder="Check Out" name="check_out">
                                                <span class="icon-inside"><i class="fa-regular fa-calendar-alt"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg">
                                            <label class="form-label text-3 fw-600" for="searchAdults">Adults:</label>
                                            <select id="searchAdults" class="form-select rounded-pill" name="adults">
                                                <option value="">Adults</option>
                                                <option>1 Adult</option>
                                                <option>2 Adults</option>
                                                <option>3 Adults</option>
                                                <option>4 Adults</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-lg">
                                            <label class="form-label text-3 fw-600" for="searchChild">Children:</label>
                                            <select id="searchChild" class="form-select rounded-pill" name="children">
                                                <option value="">Children</option>
                                                <option>1 Child</option>
                                                <option>2 Children</option>
                                                <option>3 Children</option>
                                                <option>4 Children</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label text-3 fw-600" for="searchRoom">Select Room:</label>
                                            <select id="searchRoom" class="form-select rounded-pill" name="rooms">
                                                <option value="">Select Room</option>
                                                <option>1 Room</option>
                                                <option>2 Rooms</option>
                                                <option>3 Rooms</option>
                                                <option>4 Rooms</option>
                                                <option>5 Rooms</option>
                                            </select>
                                        </div>
                                        <div class="col-12 d-grid pt-1">
                                            <button class="btn btn-new btn-primary text-nowrap rounded-pill" type="submit">
                                                <span class="btn-text"><span>Check Availability</span></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInLeft">
                <p><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $section1->heading ?? 'About The Mist' }}</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4">
                    @php
                        $section1Title = $section1->title ?? 'Discover unique holidays enhanced by personalized';
                        $words1 = explode(' ', $section1Title);
                    @endphp
                    @if(count($words1) >= 3)
                        {{ $words1[0] }}
                        <span class="text-primary">{{ $words1[1] }}<br class="d-none d-md-block"> {{ $words1[2] }}</span>
                        {{ implode(' ', array_slice($words1, 3)) }}
                    @else
                        {{ $section1Title }}
                    @endif
                </h2>
                <p class="text-5 text-body-secondary">{{ $section1->description ?? '' }}</p>
                @if(!empty($section1->description2))
                    <p class="text-body-secondary">{{ $section1->description2 }}</p>
                @endif
                @if(!empty($section1->description3))
                    <p class="text-body-secondary mb-4">{{ $section1->description3 }}</p>
                @endif
                <div class="d-inline-flex align-items-center gap-4">
                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('about') }}">
                        <span class="btn-text"><span>Know More</span></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    <div class="d-flex align-items-center gap-3 ms-sm-2 h-100">
                        <div class="text-body-tertiary text-7 opacity-7 d-inline-flex"><i class="fa-solid fa-phone-volume"></i></div>
                        <div class="vr my-1 opacity-1"></div>
                        <div class="text-start">
                            <div class="text-2 fw-600 text-body-tertiary mb-1">Call us for Inquiry:</div>
                            <h3 class="text-4 fw-700 mb-0">{{ $cPhone }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center wow fadeInRight">
                <div class="position-relative d-inline-flex">
                    <img class="img-fluid rounded-5" src="{{ $section1 && $section1->image_path ? asset($section1->image_path) : asset('images/about.jpg') }}" alt="About The Mist">
                    <div class="position-absolute top-0 end-0">
                        <div class="circle-text bg-white border border-2 border-primary mt-5 me-5 wow bounceIn" data-wow-delay="0.5s">
                            <svg viewBox="0 0 500 500">
                                <defs><path id="circlePath" d="M50,250c0-110.5,89.5-200,200-200s200,89.5,200,200s-89.5,200-200,200S50,360.5,50,250"></path></defs>
                                <text class="text-uppercase fw-700 ls-4">
                                    <textPath xlink:href="#circlePath">Luxury Hotel ✦ Experience ✦</textPath>
                                </text>
                            </svg>
                            <div class="circle-icon text-bg-primary translate-middle"><i class="fa-solid fa-bell-concierge"></i></div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-50 translate-middle-x w-100">
                        <div class="text-light text-start bg-dark bg-opacity-50 rounded-5 m-5 p-4 wow fadeInUp">A new kind of hospitality experience, crafted for business and leisure travellers alike.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Rooms & Suites -->
    <section class="section bg-light-1">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Rooms & Suites</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">Revel in the <span class="text-primary">Unmatched<br class="d-none d-md-block"> Comfort</span> with {{ $companyName }}</h2>
            </div>

            <div class="swiper room-items-wrap home-room-carousel wow fadeInUp" data-loop="true" data-autoplay="true" data-margin="30" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1">
                <div class="swiper-wrapper">
                    @forelse($homeRooms as $room)
                    @php
                        $roomKeyPoints = collect($room->key_points ?? [])->filter()->take(6)->values();
                        $roomIcons = ['fa-bed', 'fa-users', 'fa-expand', 'fa-wifi', 'fa-tv', 'fa-water-ladder'];
                        $roomDescription = $room->description
                            ? \Illuminate\Support\Str::limit(strip_tags($room->description), 105)
                            : $room->title . ' offers comfortable space ideal for travelers.';
                    @endphp
                    <div class="swiper-slide">
                        <div class="room-item bg-white rounded-5">
                            <div class="row g-0 h-100">
                                <div class="col-lg-6">
                                    <div class="room-item-img rounded-5">
                                        <a href="{{ route('room-details', $room->slug) }}"><img class="img-fluid d-block" src="{{ asset($room->featured_image) }}" alt="{{ $room->title }}"></a>
                                        @if($loop->first)
                                        <div class="position-absolute top-0 start-0 ms-4 mt-4 px-3 py-1 text-3 fw-500 text-bg-primary rounded-pill">Featured</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="home-room-card-body p-4 m-2">
                                        @if($room->discount_percentage > 0)
                                        <div class="room-discount d-inline-flex text-2 fw-500 rounded-pill border border-dark border-opacity-10 ms-0 mt-0 mb-2">
                                            <span class="text-primary me-1"><i class="fa-solid fa-tag"></i></span>
                                            {{ $room->discount_percentage }}% OFF
                                        </div>
                                        @endif
                                        <h3 class="text-8 fw-600 home-room-title">{{ $room->title }}</h3>
                                        <p class="text-3 text-body-secondary home-room-description">{{ $roomDescription }}</p>
                                        <div class="row g-2 text-3 text-body-secondary mb-3">
                                            @forelse($roomKeyPoints as $pointIndex => $point)
                                                <div class="col-6 col-xl-4 d-flex align-items-center">
                                                    <span class="text-primary text-5 me-2"><i class="fa-solid {{ $roomIcons[$pointIndex] ?? 'fa-circle-check' }}"></i></span>{{ $point }}
                                                </div>
                                            @empty
                                                <div class="col-6 col-xl-4 d-flex align-items-center">
                                                    <span class="text-primary text-5 me-2"><i class="fa-solid fa-bed"></i></span>Comfort Stay
                                                </div>
                                                <div class="col-6 col-xl-4 d-flex align-items-center">
                                                    <span class="text-primary text-5 me-2"><i class="fa-solid fa-wifi"></i></span>Free WiFi
                                                </div>
                                                <div class="col-6 col-xl-4 d-flex align-items-center">
                                                    <span class="text-primary text-5 me-2"><i class="fa-solid fa-tv"></i></span>Smart TV
                                                </div>
                                            @endforelse
                                        </div>
                                        <hr class="opacity-1">
                                        <div class="home-room-footer d-flex align-items-center justify-content-between w-100 bottom-0 start-0">
                                            <div class="text-7 fw-600 d-flex align-items-center gap-1">${{ number_format($room->discounted_price, 0) }} <span class="text-3 fw-500 text-body-tertiary text-uppercase">/ {{ $room->price_unit }}</span></div>
                                            <a class="btn btn-new btn-primary rounded-pill" href="{{ route('room-details', $room->slug) }}">
                                                <span class="btn-text"><span>Details</span></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="swiper-slide">
                        <div class="room-item bg-white rounded-5 p-5 text-center">
                            <p class="text-3 text-body-secondary mb-0">Rooms will appear here once they are added from the admin panel.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
                <div class="swiper-button-next mt-n5"><i class="fa-solid fa-angle-right"></i></div>
                <div class="swiper-button-prev mt-n5"><i class="fa-solid fa-angle-left"></i></div>
                <div class="swiper-pagination position-relative mt-4"></div>
            </div>
            
            <div class="position-relative text-center z-1 mt-5 wow fadeInUp">
                <a class="btn btn-new btn-outline-primary rounded-pill" href="{{ route('rooms') }}">
                    <span class="btn-text"><span>View all Rooms</span></span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
            <div class="text-30 text-body-tertiary fw-700 opacity-1 text-center text-nowrap position-absolute bottom-0 start-50 translate-middle-x z-0 lh-1 mb-n2 mb-sm-n3 mb-lg-n4 mb-xl-n5">{{ $companyName }}</div>
        </div>
    </section>

    <!-- Services -->
    <section class="section">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Services</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">We provide <span class="text-primary">Top Class <br class="d-none d-md-block">Facility</span> for You</h2>
            </div>

            <!-- Restaurant -->
            <div class="row gx-5 gy-4 gy-lg-5 mb-5">
                <div class="col-lg-6 text-center wow fadeInLeft">
                    <img class="img-fluid rounded-5" src="{{ asset('images/restaurant/restaurant-about.jpg') }}" alt="Restaurant">
                </div>
                <div class="col-lg-6 align-content-center wow fadeInRight">
                    <p><span class="d-inline-flex text-2 text-uppercase fw-500 rounded-pill border border-dark border-opacity-10 px-3">Meal With Us</span></p>
                    <h3 class="heading-font-family text-8 fw-600">The Restaurant</h3>
                    <p class="text-3 text-body-secondary">The Mist introduces guests to a memorable experience in dining out, fast becoming a preferred choice in dining out, The Mist offers a choice of dining options available to our guests with a zest for the good life.</p>
                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('restaurant') }}">
                        <span class="btn-text"><span>Read More</span></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>

            <!-- Banquet Hall -->
            <div class="row gx-5 gy-4 gy-lg-5 mb-5">
                <div class="col-lg-6 align-content-center order-2 order-lg-1 wow fadeInLeft">
                    <p><span class="d-inline-flex text-2 text-uppercase fw-500 rounded-pill border border-dark border-opacity-10 px-3">We Find Happiness</span></p>
                    <h3 class="heading-font-family text-8 fw-600 mb-3">Banquet Hall</h3>
                    <p class="text-3 text-body-secondary">The Mist offers a choice of banqueting venues, with extensive facilities for wedding functions, social gatherings, parties, conferences, and seminars to suit all needs. From booking inquiries to the finale.</p>
                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('banquets') }}">
                        <span class="btn-text"><span>Read More</span></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
                <div class="col-lg-6 text-center order-1 order-lg-2 wow fadeInRight">
                    <img class="img-fluid rounded-5" src="{{ asset('images/banquets/banquets.jpg') }}" alt="Banquet Hall">
                </div>
            </div>

            <!-- Spa -->
            <div class="row gx-5 gy-4 gy-lg-5">
                <div class="col-lg-6 text-center wow fadeInLeft">
                    <img class="img-fluid rounded-5" src="{{ asset('images/spa/spa.jpg') }}" alt="Spa">
                </div>
                <div class="col-lg-6 align-content-center wow fadeInRight">
                    <p><span class="d-inline-flex text-2 text-uppercase fw-500 rounded-pill border border-dark border-opacity-10 px-3">Stay in great shape</span></p>
                    <h3 class="heading-font-family text-8 fw-600 mb-3">Spa</h3>
                    <p class="text-3 text-body-secondary">Welcome to holistic rejuvenation through relaxing regimens with our natural range of treatments. Each spa experience is customised to recharge and refresh you both physically and mentally and to bring out your inner radiance.</p>
                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('spa') }}">
                        <span class="btn-text"><span>Read More</span></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Video -->
    <section class="hero-wrap section">
        <div class="hero-mask opacity-5 bg-black"></div>
        <div class="hero-bg jarallax" style="background-image:url('{{ asset('images/slider/slide-2.jpg') }}');"></div>
        <div class="hero-content">
            <div class="container text-center">
                <a class="glightbox rounded-circle d-inline-flex mb-4 wow fadeInUp" href="{{ $homeSetting->video_url ?? 'https://www.youtube.com/embed/s8vnc9l8sz4' }}">
                    <span class="playButton playButton-pulsing text-white bg-white bg-opacity-50"><i class="fa-solid fa-play"></i></span>
                </a>
                <h2 class="text-19 fw-600 text-white lh-sm wow fadeInUp" data-wow-delay=".2s">Enjoy Facilities of Unmatched Quality!</h2>
            </div>
        </div>
    </section>

    <!-- Amenities -->
<section class="section">
    <div class="container">
        <div class="mx-auto text-center mb-5">
            <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Hotel Amenities</span></p>
            <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">Our Premium, <span class="text-primary">Industry <br class="d-none d-md-block">Leading</span> Facilities</h2>
        </div>

        <div class="row g-4">
            @forelse($facilities as $index => $facility)
            <div class="col-md-6 col-lg-4">
                <div class="featured-box style-4 bg-white rounded-5 p-4 h-100 wow fadeInUp" data-wow-delay="{{ ($index % 3) * 0.2 }}s">
                    <div class="featured-box-icon border rounded-5 text-13 shadow-none text-primary mt-3 d-flex align-items-center justify-content-center p-3" style="min-height: 5rem;">
                        <img src="{{ $facility->icon_url }}" alt="{{ $facility->name }}" class="img-fluid" style="max-height: 3.25rem; max-width: 100%; object-fit: contain;">
                    </div>
                    <h3 class="text-7 fw-600">{{ $facility->name }}</h3>
                    <p class="text-3 text-body-secondary mb-0">{!! nl2br(e($facility->description)) !!}</p>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-3 text-body-secondary text-center mb-0">Facility details will appear here once they are published in the admin.</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-5 wow fadeInUp">
            <a class="btn btn-new btn-primary rounded-pill" href="{{ route('facilities') }}">
                <span class="btn-text"><span>View all Amenities</span></span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>
    </div>
</section>

    <!-- Our Experience -->
<section class="hero-wrap section">
    <div class="hero-mask opacity-7 bg-black"></div>
    <div class="hero-bg jarallax" style="background-image:url('{{ $section2 && $section2->bg_image_path ? asset($section2->bg_image_path) : asset('images/experience-bg.jpg') }}');"></div>
    <div class="hero-content">
        <div class="container-xxl px-4">
            <div class="row g-5">
                <div class="col-lg-6 text-center wow fadeInLeft">
                    <div class="position-relative d-inline-flex">
                        <img class="img-fluid rounded-5" src="{{ $section2 && $section2->image1_path ? asset($section2->image1_path) : asset('images/experience.jpg') }}" alt="Experience">
                    </div>
                </div>
                <div class="col-lg-6 align-content-center wow fadeInRight">
                    <p><span class="text-3 text-light text-uppercase fw-600 rounded-pill border border-light border-opacity-25 px-3 py-1">{{ $section2->title ?? 'Our Experience' }}</span></p>
                    <h2 class="heading-font-family text-white text-13 fw-600 lh-sm mb-4">
                        @php
                            $section2Title = $section2->title2 ?? 'Our Years of Experience Will Serve the Best';
                            $words2 = explode(' ', $section2Title);
                        @endphp
                        @if(count($words2) >= 3)
                            {{ $words2[0] }}
                            <span class="text-primary">{{ $words2[1] }}<br class="d-none d-md-block"> {{ $words2[2] }}</span>
                            {{ implode(' ', array_slice($words2, 3)) }}
                        @else
                            {{ $section2Title }}
                        @endif
                    </h2>
                    
                    @if($section2 && $section2->description)
                        <p class="text-light mb-4">{{ $section2->description }}</p>
                    @endif
                    
                    <p class="mb-4">
                        <a class="btn btn-new btn-primary rounded-pill" href="{{ route('contact') }}">
                            <span class="btn-text"><span>Contact Us</span></span>
                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </p>
                    
                    @if($keypoints && count($keypoints) > 0)
                        <div class="row g-4">
                            @foreach($keypoints as $keypoint)
                            <div class="col-6 col-sm-4">
                                <h3 class="text-11 text-white fw-600 mb-0">{{ $keypoint->value }}</h3>
                                <p class="text-light lh-sm mb-0">{{ $keypoint->label }}</p>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

    @include('partials.testimonial-slider', [
        'testimonials' => $testimonials,
        'title' => 'What Our <span class="text-primary">Client Says <br class="d-none d-md-block">About</span> Hotel ' . e($companyName),
        'linkUrl' => route('testimonials'),
    ])

    <!-- Blog/News -->
    <section class="section bg-light-1">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">News & Events</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">Explore Our <span class="text-primary">Latest <br class="d-none d-md-block">News</span> and Events</h2>
            </div>

            <div class="row justify-content-center g-4">
                @forelse(($homeBlogPosts ?? []) as $homeBlog)
                @php
                    $hbCategory = collect($homeBlog->tags)->filter()->first() ?: 'News';
                    $hbDate = $homeBlog->published_date?->format('d M Y') ?? $homeBlog->created_at->format('d M Y');
                @endphp
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="{{ $loop->index * 0.2 }}s">
                    <div class="blog-post card h-100 rounded-5 shadow-none border-0">
                        <a class="d-flex rounded-5 overflow-hidden" href="{{ route('blog.show', $homeBlog) }}">
                            <img class="card-img-top rounded-5" src="{{ $homeBlog->image_url }}" alt="{{ $homeBlog->title }}">
                            <div class="position-absolute top-0 start-0 text-2 fw-600 bg-primary text-light rounded-pill px-2 py-0 mt-4 ms-4">{{ $hbCategory }}</div>
                        </a>
                        <div class="card-body p-4">
                            <ul class="meta-blog text-2 mb-2">
                                <li><i class="fa-solid fa-calendar-alt"></i> {{ $hbDate }}</li>
                                <li><a href="#"><i class="fa-solid fa-user"></i> Admin</a></li>
                            </ul>
                            <h3 class="title-blog text-6 lh-sm mb-2"><a class="text-6" href="{{ route('blog.show', $homeBlog) }}">{{ $homeBlog->title }}</a></h3>
                            <p class="text-3 text-body-secondary mb-1">{{ \Illuminate\Support\Str::limit(strip_tags($homeBlog->description), 100) }}…</p>
                            <a href="{{ route('blog.show', $homeBlog) }}" class="text-3 fw-600 link-primary link-offset-2 link-underline-opacity-100 link-underline-opacity-0-hover">Read more</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-3 text-body-secondary mb-0">No blog posts yet. <a href="{{ route('blog') }}" class="link-primary">View the blog</a> for updates.</p>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-5 wow fadeInUp">
                <a class="btn btn-new btn-primary rounded-pill" href="{{ route('blog') }}">
                    <span class="btn-text"><span>View all News</span></span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Check Availability -->
    <section class="section">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Plan Your Stay</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">Embark on <span class="text-primary">Your <br class="d-none d-md-block">Bespoke</span> Experience</h2>
            </div>
            
            <form id="bookingHotels" method="post" action="{{ route('booking') }}">
                @csrf
                <div class="intro-booking-form bg-light-1 rounded-pill p-4 p-lg-3 mt-4 wow fadeInUp" data-wow-delay=".4s">
                    <div class="row gy-3 gx-lg-0 input-group">
                        <div class="col-md-6 col-lg">
                            <div class="position-relative">
                                <input id="hotelsCheckIn" type="text" class="form-control rounded-pill" required placeholder="Check In" name="check_in">
                                <span class="icon-inside"><i class="fa-regular fa-calendar-alt"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg">
                            <div class="position-relative">
                                <input id="hotelsCheckOut" type="text" class="form-control rounded-pill" required placeholder="Check Out" name="check_out">
                                <span class="icon-inside"><i class="fa-regular fa-calendar-alt"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg">
                            <select class="form-select rounded-pill" id="adults" name="adults">
                                <option value="">Adults</option>
                                <option>1 Adult</option>
                                <option>2 Adults</option>
                                <option>3 Adults</option>
                                <option>4 Adults</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg">
                            <select class="form-select rounded-pill" id="child" name="children">
                                <option value="">Children</option>
                                <option>1 Child</option>
                                <option>2 Children</option>
                                <option>3 Children</option>
                                <option>4 Children</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg">
                            <select class="form-select rounded-pill" id="room" name="rooms">
                                <option value="">Select Room</option>
                                <option>1 Room</option>
                                <option>2 Rooms</option>
                                <option>3 Rooms</option>
                                <option>4 Rooms</option>
                                <option>5 Rooms</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg col-xl-auto d-grid">
                            <button class="btn btn-primary text-nowrap rounded-pill" type="submit">Check Now</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/moment.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker-custom.js') }}"></script>
@endpush

@push('styles')
<style>
    .home-room-carousel .swiper-wrapper {
        align-items: stretch;
    }

    .home-room-carousel .swiper-slide {
        height: auto;
    }

    .home-room-carousel .room-item {
        min-height: 520px;
        height: 100%;
    }

    .home-room-carousel .room-item-img,
    .home-room-carousel .room-item-img a,
    .home-room-carousel .room-item-img img {
        height: 100%;
        min-height: 520px;
    }

    .home-room-carousel .room-item-img img {
        width: 100%;
        object-fit: cover;
    }

    .home-room-card-body {
        min-height: 488px;
        height: calc(100% - 1rem);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .home-room-title,
    .home-room-description {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .home-room-title {
        -webkit-line-clamp: 2;
    }

    .home-room-description {
        min-height: 4.5em;
        -webkit-line-clamp: 3;
    }

    .home-room-carousel .row.g-2 {
        min-height: 5.5rem;
        align-content: flex-start;
    }

    .home-room-footer {
        margin-top: auto;
    }

    @media (max-width: 991.98px) {
        .home-room-carousel .room-item {
            min-height: 0;
        }

        .home-room-carousel .room-item-img,
        .home-room-carousel .room-item-img a,
        .home-room-carousel .room-item-img img {
            height: 320px;
            min-height: 320px;
        }

        .home-room-card-body {
            min-height: 360px;
            height: auto;
        }
    }
</style>
@endpush
