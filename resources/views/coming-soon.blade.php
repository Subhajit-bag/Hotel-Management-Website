@extends('layouts.app')

@section('title', 'Coming Soon - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Our new website is under construction. Coming soon!')

@section('content')
@php
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
    $cFacebook = optional($socialLinks)->facebook_url ?: 'http://www.facebook.com/';
    $cTwitter = optional($socialLinks)->twitter_url ?: 'http://www.x.com/';
    $cInstagram = optional($socialLinks)->instagram_url ?: 'http://www.instagram.com/';
    $cWhatsapp = optional($socialLinks)->whatsapp_url ?: 'http://www.whatsapp.com/';
@endphp
<div id="content" role="main">
    <!-- Intro -->
    <section class="hero-wrap">
        <div class="hero-bg swiper" data-effect="fade" data-speed="1500" data-loop="true" data-autoplay="true" data-margin="0" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="hero-mask bg-dark opacity-6"></div>
                    <div class="slide-bg" style="background-image: url('{{ isset($homeSetting) && $homeSetting->background_image ? asset($homeSetting->background_image) : asset('images/slider/slide-1.jpg') }}');"></div>
                </div>
                <div class="swiper-slide">
                    <div class="hero-mask bg-dark opacity-6"></div>
                    <div class="slide-bg" style="background-image: url('{{ isset($homeSetting) && $homeSetting->background_image_2 ? asset($homeSetting->background_image_2) : asset('images/slider/slide-2.jpg') }}');"></div>
                </div>
            </div>
        </div>
        
        <div class="hero-content section d-flex flex-column min-vh-100">
            <div class="container my-auto text-center">
                <div class="mb-5 wow fadeInUp">
                    <a class="logo" href="{{ route('home') }}">
                        @php
                            $logoSetting = \App\Models\LogoSetting::first();
                            $logoPath = $logoSetting && $logoSetting->logo_path ? asset($logoSetting->logo_path) : asset('images/logo.png');
                        @endphp
                        <img src="{{ $logoPath }}" alt="The Mist Logo">
                    </a>
                </div>
                <p class="text-3 text-light text-uppercase fw-600 ls-2 wow fadeInUp" data-wow-delay=".2s">
                    <span class="rounded-pill border border-white border-opacity-50 px-3 py-1">Our website is under construction</span>
                </p>
                <h1 class="heading-font-family text-21 fw-700 text-white wow fadeInUp" data-wow-delay=".4s">Coming Soon</h1>
                
                <div class="border border-opacity-25 border-light rounded-4 p-3 d-inline-flex align-items-center gap-3 mt-4 wow fadeInUp" data-wow-delay=".6s">
                    <div class="text-primary text-7 d-inline-flex"><i class="fa-solid fa-phone-volume"></i></div>
                    <div class="vr my-1 opacity-1 bg-white"></div>
                    <div class="text-start">
                        <div class="text-2 fw-600 text-light mb-1">Call for Inquiry:</div>
                        <h3 class="text-5 fw-700 text-white mb-0">{{ $cPhone }}</h3>
                    </div>
                </div>
                
                <ul class="social-icons social-icons-light justify-content-center mt-4 wow fadeInUp" data-wow-delay=".8s">
                    <li><a href="{{ $cFacebook }}" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="{{ $cTwitter }}" target="_blank" title="X"><i class="fa-brands fa-x-twitter"></i></a></li>
                    <li><a href="{{ $cInstagram }}" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="{{ $cWhatsapp }}" target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></li>
                </ul>

                <!-- Go to Home Page Button -->
                <div class="mt-5 wow fadeInUp" data-wow-delay="1s">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg rounded-pill px-5 py-3">
                        <i class="fa-solid fa-home me-2"></i> Go to Home Page
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .text-21 {
        font-size: 5rem !important;
    }
    @media (max-width: 768px) {
        .text-21 {
            font-size: 3rem !important;
        }
    }
</style>
@endpush
