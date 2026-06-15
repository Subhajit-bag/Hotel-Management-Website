@extends('layouts.app')

@section('title', 'Spa Center - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Experience total relaxation with personalized spa treatments, massages, facials, and body care at The Mist Luxury Hotel spa.')

@section('content')
@php
    $defaultTimings = [
        ['day' => 'Mon-Fri:', 'time' => '10.30am - 8.30pm'],
        ['day' => 'Sat-Sun:', 'time' => '8.30am - 10.30pm'],
    ];
    $defaultServices = [
        ['title' => 'Massage Therapy', 'description' => 'Relieve tension and restore balance with Swedish, deep tissue, hot stone, or aromatherapy massages.', 'image' => 'images/spa/spa-service-1.jpg', 'time' => '60 mins', 'price' => '45'],
        ['title' => 'Facials & Skin Care', 'description' => 'Customized treatments to cleanse, hydrate, and rejuvenate your skin using gentle, high-quality products.', 'image' => 'images/spa/spa-service-2.jpg', 'time' => '60 mins', 'price' => '29'],
        ['title' => 'Body Treatments', 'description' => 'Exfoliating scrubs and nourishing wraps that leave your skin smooth and refreshed.', 'image' => 'images/spa/spa-service-3.jpg', 'time' => '120 mins', 'price' => '95'],
        ['title' => 'Wellness Add-Ons', 'description' => 'Enhance your visit with scalp treatments, foot rituals, or calming aromatherapy.', 'image' => 'images/spa/spa-service-4.jpg', 'time' => '60 mins', 'price' => '49'],
    ];
    $defaultReasons = [
        ['icon' => 'fa-user-tie', 'title' => 'Expert Therapists', 'description' => 'Our certified professionals are trained in the latest wellness techniques to ensure safe, and deeply relaxing treatments.'],
        ['icon' => 'fa-cannabis', 'title' => 'Premium Natural Products', 'description' => 'We use high-quality, skin-friendly products made from natural ingredients for visible results.'],
        ['icon' => 'fa-globe', 'title' => 'Tranquil Atmosphere', 'description' => 'Step into a calm, luxurious space designed to help you disconnect from stress.'],
        ['icon' => 'fa-person-shelter', 'title' => 'Personalized Treatments', 'description' => 'No two bodies are the same. Every session is customized to match your wellness goals.'],
        ['icon' => 'fa-user-shield', 'title' => 'Hygiene & Safety First', 'description' => 'We maintain the highest standards of cleanliness, sanitation, and client care at all times.'],
        ['icon' => 'fa-spa', 'title' => 'Holistic Wellness Approach', 'description' => 'We focus on total well-being - mind, body, and soul - combining relaxation with health benefits.'],
    ];

    $heroTitle = $spaSetting->hero_title ?? 'Experience total relaxation with personalized spa';
    $heroDescription = $spaSetting->hero_description ?? 'Welcome to The Mist Spa, a peaceful retreat where stress fades and wellness begins.';
    $heroDescription2 = $spaSetting->hero_description_2 ?? 'Our experienced therapists combine natural products with proven techniques to help you relax, recharge, and feel your best - inside and out.';
    $heroImage = $spaSetting->hero_image ?? 'images/spa/spa-about.jpg';
    $heroBgImage = 'images/spa/spa-hero.jpg';
    $heroTitleWords = preg_split('/\s+/', trim($heroTitle));
    $timings = !empty($spaSetting->hero_timings) ? $spaSetting->hero_timings : $defaultTimings;
    $spaServices = !empty($spaSetting->cards) ? $spaSetting->cards : $defaultServices;
    $videoTitle = $spaSetting->video_title ?? 'Experience the Art of Relaxation';
    $videoDescription = $spaSetting->video_description ?? 'A peaceful ambiance designed to refresh your body and mind.';
    $videoUrl = $spaSetting->video_url ?? 'https://www.youtube.com/embed/DjCFi8NRWvs';
    $videoBgImage = $spaSetting->video_bg_image ?? 'images/spa/spa-hero.jpg';
    $reasons = !empty($spaSetting->features) ? $spaSetting->features : $defaultReasons;
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
@endphp
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset($heroBgImage) }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">Spa Center</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Spa</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- About Spa -->
    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 text-center wow fadeInLeft">
                    <div class="position-relative d-inline-flex">
                        <img class="img-fluid rounded-5" src="{{ asset($heroImage) }}" alt="Spa Center">
                        <div class="position-absolute bottom-0 end-0 mb-5 me-5">
                            <div class="circle-text bg-white border border-2 border-primary wow bounceIn" data-wow-delay="0.3s">
                                <svg viewBox="0 0 500 500">
                                    <defs><path id="circlePath" d="M50,250c0-110.5,89.5-200,200-200s200,89.5,200,200s-89.5,200-200,200S50,360.5,50,250"></path></defs>
                                    <text class="text-uppercase fw-700 ls-7">
                                        <textPath xlink:href="#circlePath">Relax ✦ Renew ✦ Restore ✦</textPath>
                                    </text>
                                </svg>
                                <div class="circle-icon text-bg-primary translate-middle"><i class="fa-solid fa-spa"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight">
                    <p><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">About Spa Center</span></p>
                    <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4">
                        @if(count($heroTitleWords) >= 3)
                            {{ $heroTitleWords[0] }}
                            <span class="text-primary">{{ $heroTitleWords[1] }}<br class="d-none d-md-block"> {{ $heroTitleWords[2] }}</span>
                            {{ implode(' ', array_slice($heroTitleWords, 3)) }}
                        @else
                            {{ $heroTitle }}
                        @endif
                    </h2>
                    <p class="text-5 text-body-secondary">{{ $heroDescription }}</p>
                    <p class="text-body-secondary mb-4">{{ $heroDescription2 }}</p>

                    <div class="row mt-5">
                        <div class="col-sm-5 wow fadeInUp">
                            @foreach($timings as $timing)
                                <div class="mb-3">
                                    <div class="text-2 fw-600 text-body-tertiary mb-1">{{ $timing['day'] ?? '' }}</div>
                                    <div class="fw-700">{{ $timing['time'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-sm-auto align-content-center wow fadeInUp" data-wow-delay=".2s">
                            <div class="bg-white rounded-4 p-3 d-flex align-items-center gap-3">
                                <div class="text-primary text-7 d-inline-flex"><i class="fa-solid fa-phone-volume"></i></div>
                                <div class="vr my-1 opacity-1"></div>
                                <div class="text-start">
                                    <div class="text-2 fw-600 text-body-tertiary mb-1">Call for Inquiry:</div>
                                    <h3 class="text-4 fw-700 mb-0">{{ $cPhone }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Spa Services -->
    <section class="section bg-light-1">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Luxury Service</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">Experience Luxurious <span class="text-primary">Spa<br class="d-none d-md-block"> & Body</span> Care Services</h2>
            </div>
            
            @foreach($spaServices as $index => $service)
            <div class="row align-items-center gx-lg-5 gy-3">
                <div class="col-md-5 col-lg-6 wow fadeInUp">
                    <h3 class="text-5 fw-600">{{ $service['title'] ?? '' }}</h3>
                    <p class="text-3 text-body-secondary mb-0">{{ $service['description'] ?? '' }}</p>
                </div>
                <div class="col-7 col-md-4 col-lg-3 mx-auto wow fadeInUp" data-wow-delay="0.2s">
                    <img class="img-fluid d-flex rounded-5" src="{{ asset($service['image'] ?? 'images/spa/spa-service-1.jpg') }}" alt="{{ $service['title'] ?? 'Spa service' }}">
                </div>
                <div class="col-5 col-md-3 col-xl-2 text-end wow fadeInUp" data-wow-delay="0.4s">
                    <div class="text-center border border-dark border-opacity-10 rounded-pill d-inline-block px-4 py-2">
                        <div class="text-2 text-body-tertiary fw-500 lh-sm">{{ $service['time'] ?? '' }}</div>
                        <div class="fw-600">From ${{ $service['price'] ?? '' }}</div>
                    </div>
                </div>
            </div>
            @if($index < count($spaServices) - 1)
            <hr class="opacity-1 my-4">
            @endif
            @endforeach
        </div>
    </section>

    <!-- Video -->
    <section class="hero-wrap section">
        <div class="hero-mask opacity-7 bg-black"></div>
        <div class="hero-bg jarallax" style="background-image:url('{{ asset($videoBgImage) }}');"></div>
        <div class="hero-content">
            <div class="container">
                <div class="row gy-4 my-5">
                    <div class="col-md-9 text-center text-md-start wow fadeInLeft">
                        <h2 class="text-16 fw-600 text-white lh-sm">{{ $videoTitle }}</h2>
                        <p class="text-5 text-light mb-0">{{ $videoDescription }}</p>
                    </div>
                    <div class="col-md-3 align-content-center text-center wow fadeInRight" data-wow-delay="0.2s">
                        <a class="glightbox rounded-circle d-inline-flex mb-4" href="{{ $videoUrl }}">
                            <span class="playButton playButton-pulsing text-white bg-white bg-opacity-50"><i class="fa-solid fa-play"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Why Choose Us</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">Where <span class="text-primary">Luxury<br class="d-none d-md-block"> Meets</span> Wellness</h2>
            </div>

            <div class="brands-grid separator-border">
                <div class="row gx-5">
                    @foreach($reasons as $index => $reason)
                    <div class="col-md-6 col-lg-4 py-4 wow fadeInUp" data-wow-delay="{{ ($index % 3) * 0.2 }}s">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="featured-box-icon border rounded-4 text-8 shadow-none text-primary px-2 py-1">
                                @if(!empty($reason['icon']) && str_starts_with($reason['icon'], 'uplodes/'))
                                    <img src="{{ asset($reason['icon']) }}" alt="" style="width: 1em; height: 1em; object-fit: contain;">
                                @else
                                    <i class="fa-solid {{ $reason['icon'] ?? 'fa-spa' }}"></i>
                                @endif
                            </div>
                            <h3 class="text-5 fw-600 mb-0">{{ $reason['title'] ?? '' }}</h3>
                        </div>
                        <p class="text-3 text-body-secondary mb-0">{{ $reason['description'] ?? '' }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('partials.testimonial-slider', [
        'testimonials' => $testimonials,
        'sectionClass' => 'section bg-light-1',
        'title' => 'What Our <span class="text-primary">Guests Say<br class="d-none d-md-block"> About</span> Spa Experience',
        'linkUrl' => route('testimonials'),
    ])
    <!-- Call to Action -->
    <section class="call-to-action bg-primary section">
        <div class="container text-center">
            <h2 class="text-14 fw-600 text-white lh-sm wow fadeInUp mb-3">The Most Memorable <span class="text-black">Rest <br class="d-none d-md-block">Time</span> Starts at The Mist</h2>
            <div class="wow fadeInUp" data-wow-delay=".2s">
                <a class="btn btn-new btn-dark rounded-pill" href="{{ route('contact') }}">
                    <span class="btn-text"><span>Contact Us</span></span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
