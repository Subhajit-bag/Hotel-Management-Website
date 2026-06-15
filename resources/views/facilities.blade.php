@extends('layouts.app')

@section('title', 'Facilities - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Explore our premium hotel facilities including pick up & drop, high-speed WiFi, EV charger, laundry, swimming pool, and bar & restaurant.')

@section('content')
@php
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
@endphp
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset('images/slider/slide-2.jpg') }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">Hotel Facilities</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Facilities</li>
                    </ul>
                </div>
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
        </div>
    </section>

    <!-- Video -->
    <section class="hero-wrap section">
        <div class="hero-mask opacity-5 bg-black"></div>
        <div class="hero-bg jarallax" style="background-image:url('{{ $facilityVideo ? $facilityVideo->background_image_url : asset('images/slider/slide-2.jpg') }}');"></div>
        <div class="hero-content">
            <div class="container text-center">
                @if($facilityVideo)
                <a class="glightbox rounded-circle d-inline-flex mb-4 wow fadeInUp" href="{{ $facilityVideo->embed_url }}">
                    <span class="playButton playButton-pulsing text-white bg-white bg-opacity-50"><i class="fa-solid fa-play"></i></span>
                </a>
                <h2 class="text-19 fw-600 text-white lh-sm wow fadeInUp" data-wow-delay=".2s">{{ $facilityVideo->title }}</h2>
                @if($facilityVideo->description)
                <p class="text-4 text-white text-opacity-90 mx-auto mt-3 mb-0 wow fadeInUp" data-wow-delay=".3s" style="max-width: 42rem;">{!! nl2br(e($facilityVideo->description)) !!}</p>
                @endif
                @else
                <a class="glightbox rounded-circle d-inline-flex mb-4 wow fadeInUp" href="https://www.youtube.com/embed/s8vnc9l8sz4">
                    <span class="playButton playButton-pulsing text-white bg-white bg-opacity-50"><i class="fa-solid fa-play"></i></span>
                </a>
                <h2 class="text-19 fw-600 text-white lh-sm wow fadeInUp" data-wow-delay=".2s">Enjoy Facilities of Unmatched Quality!</h2>
                @endif
            </div>
        </div>
    </section>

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
                <div class="col-lg-6">
                    <div class="bg-white rounded-5 px-4 px-sm-5 py-5 wow fadeInRight">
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
@endsection

@push('scripts')
<script src="{{ asset('js/moment.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker-custom.js') }}"></script>
@endpush
