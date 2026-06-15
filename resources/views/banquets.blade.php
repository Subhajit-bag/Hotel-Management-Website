@extends('layouts.app')

@section('title', 'Banquets - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Elegant banquet spaces for weddings, corporate events, and special occasions at The Mist Luxury Hotel.')

@section('content')
@php
    $defaultPoints = [
        'Multiple banquet halls available',
        'Customizable seating layouts',
        'Premium decor options',
        'Ideal for 50-1000 guests',
    ];
    $defaultSpaces = [
        ['name' => 'Royal Ballroom', 'guests' => '500 - 1000 Guests', 'image' => 'images/banquets/1.jpg', 'badge' => ''],
        ['name' => 'Emerald Hall', 'guests' => '150 - 400 Guests', 'image' => 'images/banquets/2.jpg', 'badge' => 'Popular'],
        ['name' => 'Crystal Hall', 'guests' => '20 - 120 Guests', 'image' => 'images/banquets/3.jpg', 'badge' => ''],
    ];
    $defaultAmenities = [
        ['title' => 'Spacious Event Halls', 'description' => 'Elegant banquet spaces designed to comfortably accommodate intimate gatherings as well as large-scale celebrations.'],
        ['title' => 'Customizable Seating Layouts', 'description' => 'Versatile seating plans tailored to match the style and scale of your event.'],
        ['title' => 'Elegant Interior Decor', 'description' => 'Beautifully designed interiors that create the perfect ambiance for weddings, parties, and corporate functions.'],
        ['title' => 'Advanced Audio-Visual Setup', 'description' => 'High-quality AV equipment to ensure every speech, performance, and presentation is delivered flawlessly.'],
        ['title' => 'In-House Catering Services', 'description' => 'Delight your guests with professionally curated menus and exceptional dining experiences.'],
        ['title' => 'Bridal - VIP Rooms', 'description' => 'Private and comfortable rooms for bridal preparation, special guests, or event coordination.'],
    ];

    $bannerImage = $banquetSetting->banner_image ?? 'images/banquets/banquets.jpg';
    $sectionLabel = $banquetSetting->section_label ?? 'Elegant spaces';
    
    // Title 1 (Main Title)
    $title = $banquetSetting->title ?? "Celebrate Life's Grandest Moments";
    $titleWords = explode(' ', $title);
    
    // Title 2 (About Title)
    $aboutTitle = $banquetSetting->title_2 ?? 'The Perfect Venue for every occasion';
    $aboutTitleWords = explode(' ', $aboutTitle);
    
    // Title 3 (Banquet Spaces Main Title)
    $spacesMainTitle = $banquetSetting->title_3 ?? 'Banquet Spaces';
    $spacesMainTitleWords = explode(' ', $spacesMainTitle);
    
    // Spaces Label Title (Flexible Venues)
    $spacesLabelTitle = $banquetSetting->spaces_title ?? 'Flexible Venues';
    $spacesLabelTitleWords = explode(' ', $spacesLabelTitle);
    
    // Amenities Title with 2nd and 4th word colored
    $amenitiesTitleText = $banquetSetting->amenities_title ?? 'Premium Amenities for Seamless Celebrations';
    $amenitiesTitleWords = explode(' ', $amenitiesTitleText);
    
    $aboutImage = $banquetSetting->about_image ?? 'images/banquets/banquets.jpg';
    $aboutDescription = $banquetSetting->about_description ?? 'Elegant spaces for weddings, corporate events & unforgettable moments.';
    $aboutPoints = !empty($banquetSetting->about_points) ? $banquetSetting->about_points : $defaultPoints;
    $inquiryPhone = $banquetSetting->inquiry_phone ?? '(+060) 444 5346';
    $spacesLabel = $banquetSetting->spaces_label ?? 'Flexible Venues';
    $banquetSpaces = !empty($banquetSetting->spaces) ? $banquetSetting->spaces : $defaultSpaces;
    $amenitiesLabel = $banquetSetting->amenities_label ?? 'Our Amenities';
    $amenities = !empty($banquetSetting->amenities) ? $banquetSetting->amenities : $defaultAmenities;
    $ctaTitle = $banquetSetting->cta_title ?? "Let's Plan Your Perfect Event Today";
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
@endphp

<style>
    /* Banquet Card Styles */
    .banquet-card {
        position: relative;
        border-radius: 1rem;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .banquet-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .banquet-card-image {
        position: relative;
        overflow: hidden;
        height: 320px;
        flex-shrink: 0;
    }

    .banquet-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .banquet-card:hover .banquet-card-image img {
        transform: scale(1.05);
    }

    /* Badge - Top Right Corner */
    .banquet-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #0d6efd;
        color: white;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        z-index: 10;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* Overlay Content at Bottom */
    .banquet-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.4), transparent);
        padding: 30px 20px 20px;
        color: white;
        z-index: 5;
    }

    .banquet-guests {
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .banquet-guests i {
        font-size: 16px;
    }

    .banquet-name {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 0;
        line-height: 1.2;
    }

    /* Make all columns equal height */
    .row.g-4 > [class*="col-"] {
        display: flex;
        flex-direction: column;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .banquet-card-image {
            height: 260px;
        }
        .banquet-name {
            font-size: 20px;
        }
        .banquet-guests {
            font-size: 12px;
        }
    }
</style>

<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-7 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset($bannerImage) }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">Banquets</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Banquets</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $sectionLabel }}</span></p>
                <!-- Title 1: Main Title with 2nd and 3rd word colored -->
                <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4 wow fadeInUp" data-wow-delay=".2s">
                    @if(count($titleWords) >= 3)
                        {{ $titleWords[0] }}
                        <span class="text-primary">{{ $titleWords[1] }}<br class="d-none d-md-block"> {{ $titleWords[2] }}</span>
                        {{ implode(' ', array_slice($titleWords, 3)) }}
                    @else
                        {{ $title }}
                    @endif
                </h2>
            </div>
            <div class="row g-5">
                <div class="col-lg-6 text-center wow fadeInLeft">
                    <div class="position-relative d-inline-flex">
                        <img class="img-fluid rounded-5" src="{{ asset($aboutImage) }}" alt="Banquets">
                    </div>
                </div>
                <div class="col-lg-6 align-content-center wow fadeInRight">
                    <!-- Title 2: About Title with 2nd and 3rd word colored -->
                    <h3 class="fw-600 mb-3">
                        @if(count($aboutTitleWords) >= 3)
                            {{ $aboutTitleWords[0] }}
                            <span class="text-primary">{{ $aboutTitleWords[1] }} {{ $aboutTitleWords[2] }}</span>
                            {{ implode(' ', array_slice($aboutTitleWords, 3)) }}
                        @else
                            {{ $aboutTitle }}
                        @endif
                    </h3>
                    <p class="text5 text-body-secondary">{{ $aboutDescription }}</p>
                    <ul class="list-unstyled d-grid gap-2 text-3 text-body-secondary mb-4">
                        @foreach($aboutPoints as $point)
                            <li><span class="text-primary text4 me-1"><i class="fa-solid fa-angle-right"></i></span>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <div class="bg-white rounded-4 p-3 d-inline-flex align-items-center gap-3">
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
    </section>

   <!-- Banquet Spaces Section -->
<section class="section bg-light-1">
    <div class="container">
        <div class="mx-auto text-center mb-5">
            <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $spacesLabelTitle }}</span></p>
            <!-- Title 3: Banquet Spaces Main Title with 2nd and 3rd word colored -->
            <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp mb-4" data-wow-delay=".2s">
                @if(count($spacesMainTitleWords) >= 3)
                    {{ $spacesMainTitleWords[0] }}
                    <span class="text-primary">{{ $spacesMainTitleWords[1] }} {{ $spacesMainTitleWords[2] }}</span>
                    {{ implode(' ', array_slice($spacesMainTitleWords, 3)) }}
                @elseif(count($spacesMainTitleWords) >= 2)
                    {{ $spacesMainTitleWords[0] }}
                    <span class="text-primary">{{ $spacesMainTitleWords[1] }}</span>
                    {{ implode(' ', array_slice($spacesMainTitleWords, 2)) }}
                @else
                    {{ $spacesMainTitle }}
                @endif
            </h2>
        </div>
            
            <div class="row justify-content-center g-4">
                @foreach($banquetSpaces as $index => $space)
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="{{ $index * 0.2 }}s">
                    <div class="banquet-card">
                        <div class="banquet-card-image">
                            <img src="{{ asset($space['image'] ?? 'images/banquets/1.jpg') }}" alt="{{ $space['name'] ?? 'Banquet space' }}">
                            
                            @if(!empty($space['badge']))
                            <div class="banquet-badge">
                                {{ $space['badge'] }}
                            </div>
                            @endif
                            
                            <div class="banquet-overlay">
                                <div class="banquet-guests">
                                    <i class="fa-solid fa-users"></i>
                                    <span>{{ $space['guests'] ?? '' }}</span>
                                </div>
                                <h3 class="banquet-name">{{ $space['name'] ?? '' }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-5 wow fadeInUp">
                <a class="btn btn-new btn-primary rounded-pill" href="{{ route('contact') }}">
                    <span class="btn-text"><span>Inquiry Now</span></span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Our Amenities Section -->
    <section class="section">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $amenitiesLabel }}</span></p>
                <!-- Amenities Title with 2nd and 4th word colored -->
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">
                    @if(count($amenitiesTitleWords) >= 4)
                        {{ $amenitiesTitleWords[0] }}
                        <span class="text-primary">{{ $amenitiesTitleWords[1] }}</span>
                        {{ $amenitiesTitleWords[2] }}
                        <span class="text-primary">{{ $amenitiesTitleWords[3] }}</span>
                        {{ implode(' ', array_slice($amenitiesTitleWords, 4)) }}
                    @elseif(count($amenitiesTitleWords) >= 2)
                        {{ $amenitiesTitleWords[0] }}
                        <span class="text-primary">{{ $amenitiesTitleWords[1] }}</span>
                        {{ implode(' ', array_slice($amenitiesTitleWords, 2)) }}
                    @else
                        {{ $amenitiesTitleText }}
                    @endif
                </h2>
            </div>

            <div class="brands-grid separator-border">
                <div class="row gx-5">
                    @foreach($amenities as $index => $amenity)
                    <div class="col-md-6 col-lg-4 py-4 wow fadeInUp" data-wow-delay="{{ ($index % 3) * 0.2 }}s">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="border rounded-4 text-8 shadow-none text-primary px-2 py-1"><i class="fa-solid fa-{{ $index + 1 }}"></i></div>
                            <h3 class="text-5 fw-600 mb-0">{{ $amenity['title'] ?? '' }}</h3>
                        </div>
                        <p class="text-3 text-body-secondary mb-0">{{ $amenity['description'] ?? '' }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="call-to-action bg-primary section">
        <div class="container text-center">
            <h2 class="text-14 fw-600 text-white lh-sm mb-4 wow fadeInUp">{{ $ctaTitle }}</h2>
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