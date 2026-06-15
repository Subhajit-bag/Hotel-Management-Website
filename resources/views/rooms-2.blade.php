@extends('layouts.app')

@section('title', 'Rooms & Suites - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Explore our luxurious rooms and suites at The Mist Luxury Hotel.')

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
                    <h1 class="text-17 mb-4 wow fadeInUp">Rooms</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Rooms</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms & Suites -->
    <section class="section">
        <div class="container">
            <div class="room-items-wrap">
                @forelse($rooms as $index => $room)
                <div class="room-item bg-white rounded-5 {{ $index < count($rooms) - 1 ? 'mb-5' : '' }}">
                    <div class="row g-0">
                        @if($index % 2 == 0)
                        <!-- Image on left for even index -->
                        <div class="col-lg-6">
                            <div class="room-item-img rounded-5">
                                <a href="{{ route('room-details', $room->slug) }}">
                                    <img class="img-fluid d-block w-100 rounded-5" src="{{ asset($room->featured_image) }}" alt="{{ $room->title }}" style="height: 400px; object-fit: cover;">
                                </a>
                                @if($room->discount_percentage > 0)
                                <div class="position-absolute top-0 start-0 ms-4 mt-4 px-3 py-1 text-3 fw-500 text-bg-primary rounded-pill">
                                    {{ $room->discount_percentage }}% OFF
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6 align-content-center">
                            <div class="p-4 m-2">
                                @if($room->discount_percentage > 0)
                                <div class="room-discount d-inline-flex text-2 fw-500 rounded-pill border border-dark border-opacity-10 ms-0 mt-0 mb-2">
                                    <span class="text-primary me-1"><i class="fa-solid fa-tag"></i></span>{{ $room->discount_percentage }}% OFF
                                </div>
                                @endif
                                <h3 class="text-8 fw-600">{{ $room->title }}</h3>
                                <p class="text-3 text-body-secondary">{{ Str::limit($room->description, 100) }}</p>
                                
                                <!-- Key Points with Icons - Fixed Layout -->
                                @if($room->key_points && count($room->key_points) > 0)
                                <div class="row g-3 text-3 text-body-secondary mb-4">
                                    @foreach($room->key_points as $kpIndex => $keyPoint)
                                    @if($kpIndex < 4)
                                    <div class="col-6 d-flex align-items-center">
                                        @if(isset($room->key_points_icons[$kpIndex]) && $room->key_points_icons[$kpIndex])
                                        <img src="{{ asset($room->key_points_icons[$kpIndex]) }}" alt="{{ $keyPoint }}" style="width: 20px; height: 20px; object-fit: contain; margin-right: 10px;">
                                        @else
                                        <i class="fa-solid fa-check-circle text-primary me-2"></i>
                                        @endif
                                        <span class="small">{{ $keyPoint }}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                                @endif
                                
                                <hr class="opacity-1 my-3">
                                <div class="d-flex align-items-center justify-content-between w-100">
                                    <div>
                                        @if($room->discount_percentage > 0)
                                            <span class="text-decoration-line-through text-body-tertiary text-5 me-2">${{ number_format($room->price, 2) }}</span>
                                            <span class="text-7 fw-600 text-primary">${{ number_format($room->discounted_price, 2) }}</span>
                                        @else
                                            <span class="text-7 fw-600 text-primary">${{ number_format($room->price, 2) }}</span>
                                        @endif
                                        <span class="text-3 fw-500 text-body-tertiary">/ {{ $room->price_unit }}</span>
                                    </div>
                                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('room-details', $room->slug) }}">
                                        <span class="btn-text"><span>Details</span></span>
                                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @else
                        <!-- Image on right for odd index -->
                        <div class="col-lg-6 align-content-center">
                            <div class="p-4 m-2">
                                @if($room->discount_percentage > 0)
                                <div class="room-discount d-inline-flex text-2 fw-500 rounded-pill border border-dark border-opacity-10 ms-0 mt-0 mb-2">
                                    <span class="text-primary me-1"><i class="fa-solid fa-tag"></i></span>{{ $room->discount_percentage }}% OFF
                                </div>
                                @endif
                                <h3 class="text-8 fw-600">{{ $room->title }}</h3>
                                <p class="text-3 text-body-secondary">{{ Str::limit($room->description, 100) }}</p>
                                
                                <!-- Key Points with Icons - Fixed Layout -->
                                @if($room->key_points && count($room->key_points) > 0)
                                <div class="row g-3 text-3 text-body-secondary mb-4">
                                    @foreach($room->key_points as $kpIndex => $keyPoint)
                                    @if($kpIndex < 4)
                                    <div class="col-6 d-flex align-items-center">
                                        @if(isset($room->key_points_icons[$kpIndex]) && $room->key_points_icons[$kpIndex])
                                        <img src="{{ asset($room->key_points_icons[$kpIndex]) }}" alt="{{ $keyPoint }}" style="width: 20px; height: 20px; object-fit: contain; margin-right: 10px;">
                                        @else
                                        <i class="fa-solid fa-check-circle text-primary me-2"></i>
                                        @endif
                                        <span class="small">{{ $keyPoint }}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                                @endif
                                
                                <hr class="opacity-1 my-3">
                                <div class="d-flex align-items-center justify-content-between w-100">
                                    <div>
                                        @if($room->discount_percentage > 0)
                                            <span class="text-decoration-line-through text-body-tertiary text-5 me-2">${{ number_format($room->price, 2) }}</span>
                                            <span class="text-7 fw-600 text-primary">${{ number_format($room->discounted_price, 2) }}</span>
                                        @else
                                            <span class="text-7 fw-600 text-primary">${{ number_format($room->price, 2) }}</span>
                                        @endif
                                        <span class="text-3 fw-500 text-body-tertiary">/ {{ $room->price_unit }}</span>
                                    </div>
                                    <a class="btn btn-new btn-primary rounded-pill" href="{{ route('room-details', $room->slug) }}">
                                        <span class="btn-text"><span>Details</span></span>
                                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="room-item-img rounded-5">
                                <a href="{{ route('room-details', $room->slug) }}">
                                    <img class="img-fluid d-block w-100 rounded-5" src="{{ asset($room->featured_image) }}" alt="{{ $room->title }}" style="height: 400px; object-fit: cover;">
                                </a>
                                @if($room->discount_percentage > 0)
                                <div class="position-absolute top-0 start-0 ms-4 mt-4 px-3 py-1 text-3 fw-500 text-bg-primary rounded-pill">
                                    {{ $room->discount_percentage }}% OFF
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <h3>No rooms available</h3>
                    <p>Please check back later for our luxurious rooms.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section class="section bg-light-1">
        <div class="container">
            <div class="mx-auto text-center mb-5">
                <p class="wow fadeInUp"><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Hotel Amenities</span></p>
                <h2 class="heading-font-family text-13 fw-600 lh-sm wow fadeInUp" data-wow-delay=".2s">Our Premium, <span class="text-primary">Industry <br class="d-none d-md-block">Leading</span> Facilities</h2>
            </div>

            <div class="row g-4">
                @forelse($facilities ?? [] as $index => $facility)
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


    <!-- Check Availability Section -->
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
                                <h3 class="text-4 fw-700 mb-0">{{ $cPhone}}</h3>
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
                                        @foreach($rooms as $room)
                                        <option value="{{ $room->id }}">{{ $room->title }}</option>
                                        @endforeach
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