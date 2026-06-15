@extends('layouts.app')

@section('title', 'Contact Us - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Get in touch with The Mist Luxury Hotel for reservations, inquiries, and special requests.')

@section('content')
@php
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
    $cPhoneTel = optional($socialLinks)->phone
        ? 'tel:' . preg_replace('/[^\d+]/', '', optional($socialLinks)->phone)
        : 'tel:+0604445346';
    $cEmail = optional($socialLinks)->email ?: 'info@themist.com';
    $cAddress = optional($socialLinks)->address ?: '423 W 9th St, Los Angeles, CA 90014, United States';
    $cFacebook = optional($socialLinks)->facebook_url ?: 'http://www.facebook.com/';
    $cTwitter = optional($socialLinks)->twitter_url ?: 'http://www.x.com/';
    $cInstagram = optional($socialLinks)->instagram_url ?: 'http://www.instagram.com/';
    $cWhatsapp = optional($socialLinks)->whatsapp_url ?: 'http://www.whatsapp.com/';
    $defaultMapIframe = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3305.53152475297!2d-118.30405830000001!3d34.0558864!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2c79b6b66ce47%3A0xd174f23a98bf5368!2sW%209th%20St%2C%20Los%20Angeles%2C%20CA%2C%20USA!5e0!3m2!1sen!2sin!4v1773751034847!5m2!1sen!2sin" class="w-100 d-block" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
@endphp
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset('images/slider/slide-2.jpg') }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">Contact Us</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <div id="content" role="main">
        <div class="section">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="d-flex gap-3 wow fadeInUp">
                            <div class="text-primary text-7"><i class="fa-solid fa-phone-volume"></i></div>
                            <div class="vr my-1 opacity-1"></div>
                            <div>
                                <div class="text-2 fw-600 text-body-tertiary mb-1">Call us for Inquiry:</div>
                                <div class="text-4 fw-700 text-dark mb-0">{{ $cPhone }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="d-flex gap-3 wow fadeInUp" data-wow-delay=".2s">
                            <div class="text-primary text-7"><i class="fa-solid fa-envelope"></i></div>
                            <div class="vr my-1 opacity-1"></div>
                            <div>
                                <div class="text-2 fw-600 text-body-tertiary mb-1">Email Address:</div>
                                <div class="text-4 fw-700 text-dark mb-0">{{ $cEmail }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex gap-3 wow fadeInUp" data-wow-delay=".4s">
                            <div class="text-primary text-7"><i class="fa-solid fa-location-dot"></i></div>
                            <div class="vr my-1 opacity-1"></div>
                            <div>
                                <div class="text-2 fw-600 text-body-tertiary mb-1">Address:</div>
                                <div class="text-4 fw-600 text-dark lh-base mb-0">{{ $cAddress }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 text-center wow fadeInUp" data-wow-delay=".5s">
                        <span class="text-2 fw-600 text-body-tertiary d-block mb-2">Follow us</span>
                        <ul class="social-icons justify-content-center mb-0">
                            <li><a href="{{ $cFacebook }}" target="_blank" rel="noopener noreferrer" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="{{ $cTwitter }}" target="_blank" rel="noopener noreferrer" title="X"><i class="fa-brands fa-x-twitter"></i></a></li>
                            <li><a href="{{ $cInstagram }}" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="{{ $cWhatsapp }}" target="_blank" rel="noopener noreferrer" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Get in Touch -->
                <div class="row g-5 mt-4">
                    <div class="col-lg-6 text-center wow fadeInLeft">
                        <div class="position-relative d-inline-flex">
                            <img class="img-fluid rounded-5" src="{{ asset('images/contact-us.jpg') }}" alt="Contact Us">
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
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInRight">
                        <h2 class="text-8 fw-600 mb-4">Get in <span class="text-primary">Touch</span></h2>
                        
                        @if(session('success'))
                            <div class="alert alert-success rounded-4 mb-4" role="status">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form id="contact-form" class="form-border" action="{{ route('contact.store') }}" method="post" data-native-submit="true">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label text-3 fw-600" for="name">Full Name*</label>
                                <input id="name" name="name" type="text" class="form-control rounded-pill @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Your Full Name">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-3 fw-600" for="phone">Phone*</label>
                                <input id="phone" name="phone" type="text" class="form-control rounded-pill @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="Your Phone Number">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-3 fw-600" for="email">Email*</label>
                                <input id="email" name="email" type="email" class="form-control rounded-pill @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Your Email">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-3 fw-600" for="form-message">Message*</label>
                                <textarea id="form-message" name="message" class="form-control rounded-5 @error('message') is-invalid @enderror" rows="5" required placeholder="Your Message">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="d-grid">
                                <button id="submit-btn" class="btn btn-new btn-primary text-nowrap rounded-pill" type="submit">
                                    <span class="btn-text"><span>Send Message</span></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Map -->
<div class="map-wrap border-top border-bottom wow fadeInUp w-100">
    @if(optional($socialLinks)->map_embed_code)
        <div class="w-100">
            {!! str_replace('<iframe', '<iframe style="border:0;width:100%;display:block;"', $socialLinks->map_embed_code) !!}
        </div>
    @else
        <div class="w-100">
            {!! $defaultMapIframe !!}
        </div>
    @endif
</div>

        <!-- Check Availability -->
        <section class="section">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-6 align-content-center wow fadeInLeft">
                        <p><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Plan Your Stay</span></p>
                        <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4">Embark on <span class="text-primary">Your Bespoke</span> Experience</h2>
                        <p class="text-body-secondary mb-4">Discover your perfect retreat. Select your dates, choose your suite, and secure your exclusive experience at The Mist luxury hotel.</p>
                        <div class="d-inline-flex align-items-center gap-4">
                            <div class="d-flex align-items-center gap-3 ms-sm-2 h-100">
                                <div class="text-primary text-7 d-inline-flex"><i class="fa-solid fa-phone-volume"></i></div>
                                <div class="vr my-1 opacity-1"></div>
                                <div class="text-start">
                                    <div class="text-2 fw-600 text-body-tertiary mb-1">Call us for Inquiry:</div>
                                    <h3 class="text-4 fw-700 mb-0">{{ $cPhone }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInRight">
                        <div class="bg-white rounded-5 px-4 px-sm-5 py-5">
                            <h3 class="text-8 fw-600 mb-4">Check <span class="text-primary">Availability</span></h3>
                            <form id="searchHotels" method="post" action="{{ route('booking') }}">
                                @csrf
                                <div class="row gy-4 gx-3">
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
                                    <div class="col-12 d-grid">
                                        <button class="btn btn-new btn-primary rounded-pill" type="submit">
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
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/moment.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker-custom.js') }}"></script>
@endpush
