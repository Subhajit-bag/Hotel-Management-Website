@extends('layouts.app')

@section('title', 'Restaurant - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Experience fine dining at The Mist restaurant with multi-cuisine menu, premium ingredients, and elegant ambiance.')

@section('content')
@php
    $defaultTimings = [
        ['label' => 'Breakfast', 'time' => '7.00am - 10.30am'],
        ['label' => 'Lunch', 'time' => '11.00am - 3.00pm'],
        ['label' => 'Dinner', 'time' => '7.00pm - 11.00pm'],
    ];
    $defaultMenuCategories = [
        ['title' => 'Starters', 'items' => [
            ['name' => 'Heirloom Tomato & Burrata', 'description' => 'Basil oil, aged balsamic pearls', 'price' => '22'],
            ['name' => 'Foie-Style Chicken Liver Parfait', 'description' => 'Fig gelee, toasted sourdough', 'price' => '12'],
            ['name' => 'Seared Scallops', 'description' => 'Cauliflower puree, citrus beurre blanc', 'price' => '24'],
            ['name' => 'Lobster Bisque', 'description' => 'Cream finish, chive oil', 'price' => '19'],
            ['name' => 'Wild Mushroom Veloute', 'description' => 'Truffle foam, brioche crisp', 'price' => '16'],
            ['name' => 'Beef Carpaccio', 'description' => 'Parmesan shavings, capers, extra virgin olive oil', 'price' => '21'],
            ['name' => 'Smoked Salmon Tartare', 'description' => 'Avocado mousse, lemon creme fraiche', 'price' => '28'],
            ['name' => 'Crispy Prawn Tempura', 'description' => 'Avocado mousse, lemon creme fraiche', 'price' => '17'],
        ]],
        ['title' => 'Main Courses', 'items' => [
            ['name' => 'Grilled Norwegian Salmon', 'description' => 'Salmon fillet with lemon butter sauce and asparagus.', 'price' => '38'],
            ['name' => 'Australian Lamb Chops', 'description' => 'Herb-marinated lamb chops with rosemary jus.', 'price' => '45'],
            ['name' => 'US Prime Beef Tenderloin', 'description' => 'Premium tenderloin with red wine reduction and truffle mash.', 'price' => '58'],
            ['name' => 'Wild Mushroom Risotto', 'description' => 'Creamy arborio rice with mushrooms and parmesan.', 'price' => '28'],
            ['name' => 'Chicken Roulade', 'description' => 'Stuffed chicken with spinach and cheese, herb sauce.', 'price' => '32'],
            ['name' => 'Vegetable Au Gratin', 'description' => 'Baked vegetables with creamy cheese sauce.', 'price' => '26'],
            ['name' => 'Thai Green Curry', 'description' => 'Coconut curry with Thai herbs, jasmine rice.', 'price' => '26'],
            ['name' => 'Japanese Teriyaki Chicken', 'description' => 'Grilled chicken glazed with teriyaki sauce.', 'price' => '30'],
        ]],
        ['title' => 'Desserts', 'items' => [
            ['name' => 'Valrhona Chocolate Fondant', 'description' => 'Warm chocolate cake with molten center, with vanilla ice cream.', 'price' => '18'],
            ['name' => 'Classic Creme Brulee', 'description' => 'Silky vanilla custard with caramelized sugar crust.', 'price' => '16'],
            ['name' => 'New York Cheesecake', 'description' => 'Creamy baked cheesecake with berry compote.', 'price' => '17'],
            ['name' => 'Tiramisu', 'description' => 'Italian dessert with mascarpone, espresso, and cocoa.', 'price' => '18'],
            ['name' => 'Opera Cake', 'description' => 'Layered almond sponge with coffee cream and chocolate glaze.', 'price' => '16'],
            ['name' => 'Artisanal Gelato Selection', 'description' => 'Choice of chocolate, pistachio, or vanilla.', 'price' => '15'],
            ['name' => 'Sorbet Trio', 'description' => 'Refreshing fruit sorbets (mango, raspberry, lemon).', 'price' => '14'],
        ]],
    ];
    $defaultValues = [
        ['icon' => 'fa-medal', 'title' => 'Quality Food', 'description' => 'We use fresh ingredients and careful preparation to deliver food you can trust and enjoy.'],
        ['icon' => 'fa-bell-concierge', 'title' => 'Great Service', 'description' => 'We treat every guest with respect, warmth, and attention.'],
        ['icon' => 'fa-repeat', 'title' => 'Consistency', 'description' => 'We aim to provide the same quality and experience every time you visit.'],
        ['icon' => 'fa-seedling', 'title' => 'Clean Environment', 'description' => 'Hygiene and food safety are always our top priorities.'],
        ['icon' => 'fa-handshake', 'title' => 'Honesty & Integrity', 'description' => 'We operate with transparency, fairness, and respect for our guests and team.'],
        ['icon' => 'fa-people-group', 'title' => 'Community Respect', 'description' => 'We value our people and strive to contribute positively to our community.'],
    ];
    $timings = $restaurantSetting->about_timings ?? $defaultTimings;
    $menuCategories = $restaurantSetting->menu_categories ?? $defaultMenuCategories;
    $values = $restaurantSetting->values ?? $defaultValues;
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
    
    // Helper function to color specific word positions (1-indexed)
    function colorWordsAtPositions($text, $positions, $separator = ' ') {
        if (empty($text)) return $text;
        
        // Split by whitespace (handles multiple spaces, tabs, newlines)
        $words = preg_split('/\s+/', trim($text));
        
        if (empty($words)) return $text;
        
        $result = [];
        foreach ($words as $index => $word) {
            $position = $index + 1; // 1-indexed positions
            if (in_array($position, $positions)) {
                $result[] = '<span class="text-primary">' . e($word) . '</span>';
            } else {
                $result[] = e($word);
            }
        }
        
        return implode(' ', $result);
    }
    
    function colorLastWord($text, $separator = ' ') {
        if (empty($text)) return $text;
        
        $words = preg_split('/\s+/', trim($text));
        
        if (empty($words)) return $text;
        
        $lastIndex = count($words) - 1;
        $result = [];
        
        foreach ($words as $index => $word) {
            if ($index == $lastIndex) {
                $result[] = '<span class="text-primary">' . e($word) . '</span>';
            } else {
                $result[] = e($word);
            }
        }
        
        return implode(' ', $result);
    }
    
    function colorLastTwoWords($text, $separator = ' ') {
        if (empty($text)) return $text;
        
        $words = preg_split('/\s+/', trim($text));
        
        if (empty($words)) return $text;
        
        $lastIndex = count($words) - 1;
        $secondLastIndex = $lastIndex - 1;
        $result = [];
        
        foreach ($words as $index => $word) {
            if ($index == $secondLastIndex || $index == $lastIndex) {
                $result[] = '<span class="text-primary">' . e($word) . '</span>';
            } else {
                $result[] = e($word);
            }
        }
        
        return implode(' ', $result);
    }
@endphp
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset($restaurantSetting->hero_image ?? 'images/restaurant/restaurant-hero.jpg') }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">{{ $restaurantSetting->hero_title ?? 'Restaurant' }}</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Restaurant</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- About Restaurant -->
    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInLeft">
                    <p><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $restaurantSetting->about_label ?? 'Meal with us' }}</span></p>
                    <!-- About Title: Words 1, 3, 5, 7 colored -->
                    <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4">
                        {!! $restaurantSetting->about_title ? colorWordsAtPositions($restaurantSetting->about_title, [1, 3, 5, 7]) : 'A Hotel Restaurant Serves Meals to Both Guests and Visitors' !!}
                    </h2>
                    <p class="text-5 text-body-secondary">{{ $restaurantSetting->about_description ?? 'The Mist introduces guests to a memorable experience in dining out, fast becoming a preferred choice in dining out.' }}</p>
                    <p class="text-body-secondary mb-4">{{ $restaurantSetting->about_description_2 ?? 'The Mist offers a choice of dining options available to our guests with a zest for the good life. Unwind at our wellness center or explore nearby attractions easily.' }}</p>

                    <div class="row g-4 mt-4 align-items-center">
                        <div class="col-sm-5 wow fadeInUp">
                            @foreach($timings as $timing)
                                <div class="mb-3">
                                    <div class="text-2 fw-600 text-body-tertiary mb-1">{{ $timing['label'] ?? '' }}:</div>
                                    <div class="fw-700">{{ $timing['time'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-sm-auto wow fadeInUp" data-wow-delay="0.2s">
                            <div class="bg-white rounded-4 p-3 d-flex align-items-center gap-3">
                                <div class="text-primary text-7 d-inline-flex"><i class="fa-solid fa-phone-volume"></i></div>
                                <div class="vr my-1 opacity-1"></div>
                                <div class="text-start">
                                    <div class="text-2 fw-600 text-body-tertiary mb-1">Call for Reservation:</div>
                                    <h3 class="text-4 fw-700 mb-0">{{ $cPhone }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight">
                    <div class="restaurant-about-media position-relative text-center d-flex flex-column gap-4">
                        <div class="restaurant-about-image">
                            <img src="{{ asset($restaurantSetting->about_image ?? 'images/restaurant/restaurant-about.jpg') }}" alt="Restaurant">
                        </div>
                        <div class="restaurant-about-image restaurant-about-image-sm">
                            <img src="{{ asset($restaurantSetting->about_image_2 ?? 'images/restaurant/restaurant-about-2.jpg') }}" alt="Restaurant Dining">
                        </div>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <div class="circle-text bg-white border border-2 border-primary wow bounceIn" data-wow-delay="0.2s">
                                <svg viewBox="0 0 500 500">
                                    <defs><path id="circlePath" d="M50,250c0-110.5,89.5-200,200-200s200,89.5,200,200s-89.5,200-200,200S50,360.5,50,250"></path></defs>
                                    <text class="text-uppercase fw-700 ls-9">
                                        <textPath xlink:href="#circlePath">Feel Fuller ✦ Eat Better ✦</textPath>
                                    </text>
                                </svg>
                                <div class="circle-icon text-bg-primary translate-middle">
                                    @if($restaurantSetting->circle_icon ?? false)
                                        <img src="{{ asset($restaurantSetting->circle_icon) }}" alt="Restaurant icon" class="img-fluid p-2">
                                    @else
                                        <i class="fa-solid fa-utensils"></i>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Restaurant Menu -->
    <section class="section bg-light-1">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $restaurantSetting->menu_label ?? 'Meal options' }}</span></p>
                <!-- Menu Title: Last word colored -->
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">
                    {!! $restaurantSetting->menu_title ? colorLastWord($restaurantSetting->menu_title) : 'Restaurant Menu' !!}
                </h2>
            </div>
            
            <ul id="menuTab" role="tablist" class="nav nav-pills gap-3 fw-600 justify-content-center mb-5 wow fadeInUp">
                @foreach($menuCategories as $categoryIndex => $category)
                    <li class="nav-item">
                        <a class="nav-link rounded-pill {{ $categoryIndex === 0 ? 'active' : '' }}" id="restaurant-menu-{{ $categoryIndex }}-tab" data-bs-toggle="tab" href="#restaurant-menu-{{ $categoryIndex }}" role="tab">{{ $category['title'] ?? 'Menu' }}</a>
                    </li>
                @endforeach
            </ul>

            <div id="menuTabContent" class="tab-content my-3 wow fadeInUp">
                @foreach($menuCategories as $categoryIndex => $category)
                    <div class="tab-pane fade {{ $categoryIndex === 0 ? 'show active' : '' }}" id="restaurant-menu-{{ $categoryIndex }}" role="tabpanel">
                        <div class="row gy-4 gx-5">
                            @foreach(($category['items'] ?? []) as $item)
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between gap-2">
                                        <div class="text-5 fw-600">{{ $item['name'] ?? '' }}</div>
                                        <div class="line flex-grow-1"><hr></div>
                                        <div class="text-5 fw-600">${{ $item['price'] ?? '' }}</div>
                                    </div>
                                    <p class="text-3 text-body-tertiary mb-0">{{ $item['description'] ?? ($item['desc'] ?? '') }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5 wow fadeInUp">
                <button type="button" id="viewFullMenuBtn" class="btn btn-new btn-primary rounded-pill">
                    <span class="btn-text"><span>View Full Menu</span></span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </button>
            </div>
        </div>
    </section>

    @php
        $menuPageCount = count($menuCategories) + 1;
    @endphp
    <div id="fullMenuOverlay" class="menu-book-overlay" aria-hidden="true">
        <div class="menu-book-backdrop" data-close="true"></div>
        <div class="menu-book-container">
            <button type="button" class="menu-book-close" aria-label="Close full menu">&times;</button>
            <div class="menu-book">
                <div class="menu-book-pages">
                    <div class="menu-book-page active" data-page="0">
                        <div class="menu-page-header">
                            <span class="menu-page-tag">{{ $restaurantSetting->menu_label ?? 'Meal options' }}</span>
                            <h3>{{ $restaurantSetting->menu_title ?? 'Restaurant Menu' }}</h3>
                        </div>
                        <div class="menu-page-copy">
                            <p>Flip through our full restaurant menu to browse every category and dish. Click next to turn each page as you explore the available sections.</p>
                        </div>
                        <div class="menu-page-meta">
                            <span>{{ $menuPageCount }} pages</span>
                            <span>{{ count($menuCategories) }} sections</span>
                        </div>
                    </div>
                    @foreach($menuCategories as $categoryIndex => $category)
                        <div class="menu-book-page" data-page="{{ $categoryIndex + 1 }}">
                            <div class="menu-page-header">
                                <span class="menu-page-tag">Section {{ $categoryIndex + 1 }}</span>
                                <h3>{{ $category['title'] ?? 'Menu Section' }}</h3>
                            </div>
                            <div class="menu-items-list">
                                @foreach($category['items'] ?? [] as $item)
                                    <div class="menu-item-card">
                                        <div class="menu-item-name-price">
                                            <span class="menu-item-name">{{ $item['name'] ?? '' }}</span>
                                            <span class="menu-item-price">${{ $item['price'] ?? '' }}</span>
                                        </div>
                                        <p class="menu-item-description">{{ $item['description'] ?? ($item['desc'] ?? '') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="menu-book-controls">
                <button type="button" id="menuBookPrev" class="btn btn-outline-light rounded-pill">Previous</button>
                <span id="menuBookCounter" class="menu-book-counter">1 / {{ $menuPageCount }}</span>
                <button type="button" id="menuBookNext" class="btn btn-outline-light rounded-pill">Next</button>
            </div>
        </div>
    </div>

    <!-- Video -->
    <section class="hero-wrap section">
        <div class="hero-mask opacity-6 bg-black"></div>
        <div class="hero-bg jarallax" style="background-image:url('{{ asset($restaurantSetting->video_bg_image ?? 'images/restaurant/restaurant-video-bg.jpg') }}');"></div>
        <div class="hero-content">
            <div class="container">
                <div class="row gy-4 my-5">
                    <div class="col-md-9 text-center text-md-start wow fadeInLeft">
                        <h2 class="text-16 fw-600 text-white lh-sm">{{ $restaurantSetting->video_title ?? 'Experience Luxurious Dining' }}</h2>
                        <p class="text-5 text-light mb-0">{{ $restaurantSetting->video_description ?? 'Crafted with precision. Served with distinction.' }}</p>
                    </div>
                    <div class="col-md-3 align-content-center text-center wow fadeInRight" data-wow-delay=".2s">
                        <a class="glightbox rounded-circle d-inline-flex mb-4" href="{{ $restaurantSetting->video_url ?? 'https://www.youtube.com/embed/xPPLbEFbCAo' }}">
                            <span class="playButton playButton-pulsing text-white bg-white bg-opacity-50"><i class="fa-solid fa-play"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="section bg-light-1">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">{{ $restaurantSetting->values_label ?? 'Our Values' }}</span></p>
                <!-- Values Title: Last 2 words colored -->
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">
                    {!! $restaurantSetting->values_title ? colorLastTwoWords($restaurantSetting->values_title) : 'The Heart of Our Restaurant' !!}
                </h2>
            </div>

            <div class="row g-4">
                @foreach($values as $index => $value)
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="{{ ($index % 3) * 0.2 }}s">
                    <div class="featured-box style-4 bg-white rounded-5 p-4 h-100">
                        <div class="featured-box-icon border rounded-5 text-13 shadow-none text-primary mt-3">
                            @if(!empty($value['icon']) && str_starts_with($value['icon'], 'uplodes/'))
                                <img src="{{ asset($value['icon']) }}" alt="{{ $value['title'] ?? 'Value' }}" class="img-fluid p-2">
                            @else
                                <i class="fa-solid {{ $value['icon'] ?? 'fa-utensils' }}"></i>
                            @endif
                        </div>
                        <h3 class="text-7 fw-600">{{ $value['title'] }}</h3>
                        <p class="text-3 text-body-secondary">{{ $value['description'] ?? ($value['desc'] ?? '') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @php
        $testimonialTitle = $restaurantSetting->testimonials_title ?? 'What Our Guests Say About Dining Experience';
        $words = preg_split('/\s+/', trim($testimonialTitle));
        $coloredWords = [];
        foreach ($words as $index => $word) {
            $position = $index + 1;
            $coloredWords[] = in_array($position, [3, 4, 5])
                ? '<span class="text-primary">' . e($word) . '</span>'
                : e($word);
        }
    @endphp
    @include('partials.testimonial-slider', [
        'testimonials' => $testimonials,
        'label' => $restaurantSetting->testimonials_label ?? 'Our Testimonials',
        'title' => implode(' ', $coloredWords),
        'linkUrl' => $restaurantSetting->tripadvisor_url ?? route('testimonials'),
        'linkText' => 'Tripadvisor',
    ])
    <!-- Call to Action -->
    <section class="call-to-action bg-primary section">
        <div class="container text-center">
            <h2 class="text-14 fw-600 text-white lh-sm wow fadeInUp mb-3">{{ $restaurantSetting->cta_title ?? 'The Most Memorable Rest Time Starts at The Mist' }}</h2>
            <div class="wow fadeInUp" data-wow-delay=".2s">
                <a class="btn btn-new btn-dark rounded-pill" href="{{ route('contact') }}">
                    <span class="btn-text"><span>Contact Us</span></span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>
</div>
@push('styles')
<style>
    .restaurant-about-media {
        max-width: 520px;
        margin-left: auto;
    }

    .restaurant-about-image {
        width: 100%;
        height: 260px;
        overflow: hidden;
        border-radius: 28px;
    }

    .restaurant-about-image-sm {
        width: 88%;
        height: 210px;
        margin-left: auto;
    }

    .restaurant-about-image img,
    .circle-icon img,
    .featured-box-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .circle-icon img,
    .featured-box-icon img {
        object-fit: contain;
    }

    @media (max-width: 991.98px) {
        .restaurant-about-media {
            margin-right: auto;
        }
    }

    @media (max-width: 575.98px) {
        .restaurant-about-image,
        .restaurant-about-image-sm {
            width: 100%;
            height: 220px;
        }
    }

    .menu-book-overlay {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 3000;
        background:
            radial-gradient(circle at 20% 15%, rgba(201, 166, 107, 0.2), transparent 28%),
            rgba(3, 7, 12, 0.82);
        padding: clamp(1rem, 3vw, 2rem);
        backdrop-filter: blur(8px);
    }

    .menu-book-overlay.open {
        display: flex;
    }

    body.menu-overlay-open {
        overflow: hidden;
    }

    .menu-book-container {
        width: min(1080px, 100%);
        max-height: min(88vh, 820px);
        background: linear-gradient(145deg, #0a0f16 0%, #111820 100%);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 36px 110px rgba(0, 0, 0, 0.58);
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .menu-book-backdrop {
        position: absolute;
        inset: 0;
        cursor: pointer;
    }

    .menu-book-close {
        position: absolute;
        top: 20px;
        right: 20px;
        z-index: 2;
        width: 48px;
        height: 48px;
        border: none;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        font-size: 2rem;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .menu-book-close:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: rotate(90deg);
    }

    .menu-book {
        position: relative;
        z-index: 1;
        padding: clamp(2rem, 4vw, 3rem) clamp(1.5rem, 4vw, 2.5rem) 1.4rem;
    }

    .menu-book-pages {
        position: relative;
        min-height: min(58vh, 520px);
    }

    .menu-book-page {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(90deg, rgba(201, 166, 107, 0.16), transparent 12%),
            #faf6ef;
        border-radius: 22px;
        padding: clamp(1.5rem, 3vw, 2.2rem);
        box-shadow: inset 0 0 0 1px rgba(15, 19, 25, 0.05), 0 30px 80px rgba(0, 0, 0, 0.2);
        opacity: 0;
        transform: perspective(1200px) rotateY(11deg) translateX(18px) scale(0.985);
        transition: transform 0.28s ease, opacity 0.28s ease;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        pointer-events: none;
    }

    .menu-book-page.active {
        opacity: 1;
        transform: perspective(1200px) rotateY(0deg) translateX(0) scale(1);
        pointer-events: auto;
    }

    .menu-page-header {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }

    .menu-page-tag {
        display: block;
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 999px;
        background: #0c1118;
        color: #fff;
        font-weight: 700;
        letter-spacing: 0;
        font-size: 0.85rem;
        text-transform: uppercase;
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.08);
    }

    .menu-page-header h3 {
        font-size: clamp(1.8rem, 3vw, 2.35rem);
        margin: 0;
        color: #10141b;
        letter-spacing: 0;
    }

    .menu-page-copy {
        max-width: 820px;
        color: #514a43;
        font-size: 1.02rem;
        line-height: 1.75;
    }

    .menu-page-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1.25rem;
        color: #7c6b5a;
        font-weight: 700;
    }

    .menu-items-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.9rem;
        overflow: auto;
        padding-right: 0.5rem;
    }

    .menu-item-card {
        padding: 1rem;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.58);
        border: 1px solid rgba(15, 19, 25, 0.08);
        box-shadow: 0 10px 28px rgba(15, 19, 25, 0.05);
    }

    .menu-item-name-price {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        align-items: center;
        margin-bottom: 0.55rem;
        font-weight: 700;
        color: #111820;
    }

    .menu-item-name {
        font-size: 1.05rem;
    }

    .menu-item-price {
        color: #c9a66b;
        white-space: nowrap;
    }

    .menu-item-description {
        margin: 0;
        color: #66615b;
        line-height: 1.75;
    }

    .menu-book-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 0.8rem 0.5rem 0;
    }

    .menu-book-counter {
        color: #fff;
        font-weight: 700;
        min-width: 72px;
        text-align: center;
    }

    .menu-book-controls .btn {
        min-width: 140px;
        border-color: rgba(255, 255, 255, 0.72);
        font-weight: 700;
    }

    .menu-book-controls .btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    @media (max-width: 991.98px) {
        .menu-book-container {
            max-height: 100vh;
            border-radius: 22px;
        }

        .menu-book-pages {
            min-height: 62vh;
        }

        .menu-items-list {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767.98px) {
        .menu-book-container {
            padding: 0;
            margin: 0 0.5rem;
        }

        .menu-book-close {
            top: 10px;
            right: 10px;
            width: 42px;
            height: 42px;
        }

        .menu-book {
            padding: 4rem 1rem 1rem;
        }

        .menu-book-page {
            border-radius: 18px;
        }

        .menu-book-controls {
            flex-direction: column;
            align-items: stretch;
        }

        .menu-book-controls .btn {
            width: 100%;
        }
    }
    
    /* Ensure text-primary class has proper color */
    .text-primary {
        color: #c9a66b !important;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.getElementById('fullMenuOverlay');
        const openButton = document.getElementById('viewFullMenuBtn');
        const closeButton = overlay.querySelector('.menu-book-close');
        const backdrop = overlay.querySelector('.menu-book-backdrop');
        const pages = Array.from(overlay.querySelectorAll('.menu-book-page'));
        const counter = document.getElementById('menuBookCounter');
        const prevButton = document.getElementById('menuBookPrev');
        const nextButton = document.getElementById('menuBookNext');
        let currentPageIndex = 0;

        function updatePage(index) {
            if (index < 0 || index >= pages.length) {
                return;
            }
            pages.forEach(function (page, pageIndex) {
                page.classList.toggle('active', pageIndex === index);
            });

            currentPageIndex = index;
            if (counter) {
                counter.textContent = (index + 1) + ' / ' + pages.length;
            }

            prevButton.disabled = index === 0;
            nextButton.disabled = index === pages.length - 1;
        }

        function openOverlay() {
            overlay.classList.add('open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.classList.add('menu-overlay-open');
            updatePage(0);
        }

        function closeOverlay() {
            overlay.classList.remove('open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('menu-overlay-open');
        }

        if (openButton) {
            openButton.addEventListener('click', openOverlay);
        }
        
        if (closeButton) {
            closeButton.addEventListener('click', closeOverlay);
        }
        
        if (backdrop) {
            backdrop.addEventListener('click', closeOverlay);
        }

        if (prevButton) {
            prevButton.addEventListener('click', function () {
                updatePage(currentPageIndex - 1);
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', function () {
                updatePage(currentPageIndex + 1);
            });
        }

        document.addEventListener('keydown', function (event) {
            if (!overlay.classList.contains('open')) {
                return;
            }
            if (event.key === 'Escape') {
                closeOverlay();
            }
            if (event.key === 'ArrowLeft') {
                updatePage(currentPageIndex - 1);
            }
            if (event.key === 'ArrowRight') {
                updatePage(currentPageIndex + 1);
            }
        });
    });
</script>
@endpush
@endsection
