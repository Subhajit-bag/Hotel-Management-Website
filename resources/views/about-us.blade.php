@extends('layouts.app')

@section('title', 'About Us - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Discover The Mist luxury hotel - modern elegance and warm hospitality in the heart of Los Angeles.')

@section('content')
@php
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
    $companyName = optional($socialLinks)->company_name ?: 'The Mist';
    
    // Helper function to split title and apply color to specific words
    function formatColoredTitle($title, $coloredIndices = [0, 1, 2]) {
        if (empty($title)) return '';
        $words = explode(' ', $title);
        $result = '';
        $coloredCount = 0;
        
        foreach ($words as $index => $word) {
            if (in_array($coloredCount, $coloredIndices) && $coloredCount < 3) {
                if ($coloredCount == 1) {
                    $result .= '<span class="text-primary">' . e($word) . ' ';
                } elseif ($coloredCount == 2) {
                    $result .= e($word) . '<br class="d-none d-md-block"> ';
                } else {
                    $result .= '<span class="text-primary">' . e($word) . '</span> ';
                }
                $coloredCount++;
            } else {
                $result .= e($word) . ' ';
            }
        }
        
        // Close any open span
        if (strpos($result, '<span class="text-primary">') !== false && substr_count($result, '</span>') < substr_count($result, '<span')) {
            $result .= '</span>';
        }
        
        return trim($result);
    }
    
    // Prepare section titles
    $section1Title = $section1->title ?? 'Discover unique holidays enhanced by personalized';
    $section2Title2 = $section2->title2 ?? 'Our Years of Experience Will Serve the Best';
    $section3CtaTitle = $section3->cta_title ?? 'The Most Memorable Rest Time Starts at The Mist';
@endphp
<div id="content" role="main">

    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset('images/slider/slide-2.jpg') }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">About Us</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- About - Section 1 -->
    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInLeft">
                    <p><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $section1->heading ?? 'About The Mist' }}</span></p>
                    <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4">
                        @php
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
                        <a class="btn btn-new btn-primary rounded-pill" href="{{ route('rooms') }}">
                            <span class="btn-text"><span>Rooms & Suites</span></span>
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

    <!-- Amenities (Hardcoded - Can be moved to DB later) -->
    <section class="section bg-light-1">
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


    <!-- Services (Hardcoded - Can be moved to DB later) -->
    <section class="section">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Services</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">We provide <span class="text-primary">Top Class <br class="d-none d-md-block">Facility</span> for You</h2>
            </div>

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

            <div class="row gx-5 gy-4 gy-lg-5 mb-5">
                <div class="col-lg-6 align-content-center order-2 order-lg-1 wow fadeInLeft">
                    <p><span class="d-inline-flex text-2 text-uppercase fw-500 rounded-pill border border-dark border-opacity-10 px-3">We Find Happiness</span></p>
                    <h3 class="heading-font-family text-8 fw-600 mb-3">Banquet Hall</h3>
                    <p class="text-3 text-body-secondary">The Mist offers a choice of banqueting venues, with extensive facilities for wedding functions, social gatherings, parties, conferences, and seminars to suit all needs.</p>
                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('banquets') }}">
                        <span class="btn-text"><span>Read More</span></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
                <div class="col-lg-6 text-center order-1 order-lg-2 wow fadeInRight">
                    <img class="img-fluid rounded-5" src="{{ asset('images/banquets/banquets.jpg') }}" alt="Banquet Hall">
                </div>
            </div>

            <div class="row gx-5 gy-4 gy-lg-5">
                <div class="col-lg-6 text-center wow fadeInLeft">
                    <img class="img-fluid rounded-5" src="{{ asset('images/spa/spa.jpg') }}" alt="Spa">
                </div>
                <div class="col-lg-6 align-content-center wow fadeInRight">
                    <p><span class="d-inline-flex text-2 text-uppercase fw-500 rounded-pill border border-dark border-opacity-10 px-3">Stay in great shape</span></p>
                    <h3 class="heading-font-family text-8 fw-600 mb-3">Spa</h3>
                    <p class="text-3 text-body-secondary">Welcome to holistic rejuvenation through relaxing regimens with our natural range of treatments.</p>
                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('spa') }}">
                        <span class="btn-text"><span>Read More</span></span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Experience - Section 2 -->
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
                                $words2 = explode(' ', $section2Title2);
                            @endphp
                            @if(count($words2) >= 3)
                                {{ $words2[0] }}
                                <span class="text-primary">{{ $words2[1] }}<br class="d-none d-md-block"> {{ $words2[2] }}</span>
                                {{ implode(' ', array_slice($words2, 3)) }}
                            @else
                                {{ $section2Title2 }}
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
    <!-- Call to Action - Section 3 -->
<section class="call-to-action bg-primary section">
    <div class="container text-center">
        <h2 class="text-14 fw-600 text-white lh-sm wow fadeInUp mb-3">
            @php
                $words3 = explode(' ', $section3CtaTitle);
                // Default title if empty
                if (empty($section3CtaTitle)) {
                    $section3CtaTitle = 'The Most Memorable Rest Time Starts at The Mist';
                    $words3 = explode(' ', $section3CtaTitle);
                }
            @endphp
            
            @if(count($words3) >= 5)
                {{ $words3[0] }} {{ $words3[1] }}
                <span class="text-white">  <!-- Removed text-decoration-underline -->
                    {{ $words3[2] }}<br class="d-none d-md-block"> {{ $words3[3] }} {{ $words3[4] }}
                </span>
                {{ implode(' ', array_slice($words3, 5)) }}
            @elseif(count($words3) >= 3)
                {{ $words3[0] }} {{ $words3[1] }}
                <span class="text-white">  <!-- Removed text-decoration-underline -->
                    {{ $words3[2] }}<br class="d-none d-md-block"> 
                    @if(isset($words3[3])) {{ $words3[3] }} @endif
                    @if(isset($words3[4])) {{ $words3[4] }} @endif
                </span>
                @if(isset($words3[5])) {{ implode(' ', array_slice($words3, 5)) }} @endif
            @else
                {{ $section3CtaTitle }}
            @endif
        </h2>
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

@push('scripts')
<script src="{{ asset('js/moment.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker-custom.js') }}"></script>
@endpush
