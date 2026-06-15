@extends('layouts.app')

@section('title', $room->title . ' - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', Str::limit($room->description, 160))

@section('content')
@php
    $cPhone = optional($socialLinks)->phone ?: '(+060) 444 5346';
    $cEmail = optional($socialLinks)->email ?: 'info@themist.com';
@endphp
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset($room->featured_image) }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">{{ $room->title }}</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('rooms') }}">Rooms</a></li>
                        <li class="active">{{ $room->title }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Room Details -->
    <section class="section">
        <div class="container">
            <div class="room-items-wrap">
                <div class="row gx-4 gy-5">
                    <div class="col-lg-8 col-xl-9">
                        <!-- Images Slider - Fixed size -->
                        <div class="swiper rounded-5 mb-4" data-effect="creative" data-loop="true" data-margin="30" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img class="img-fluid d-block w-100 rounded-5" src="{{ asset($room->featured_image) }}" alt="{{ $room->title }}" style="height: 500px; object-fit: cover;">
                                </div>
                                @if($room->gallery_images && count($room->gallery_images) > 0)
                                    @foreach($room->gallery_images as $galleryImage)
                                    <div class="swiper-slide">
                                        <img class="img-fluid d-block w-100 rounded-5" src="{{ asset($galleryImage) }}" alt="{{ $room->title }} Gallery" style="height: 500px; object-fit: cover;">
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                            <!-- <div class="swiper-button-next mt-n5"><i class="fa-solid fa-angle-right"></i></div>
                            <div class="swiper-button-prev mt-n5"><i class="fa-solid fa-angle-left"></i></div> -->
                            <div class="swiper-pagination position-relative mt-3 mt-md-4"></div>
                        </div>
                        
                        <h2 class="text-13 fw-600">{{ $room->title }}</h2>
                        <p class="text-body-secondary">{{ $room->description }}</p>
                        
                        <!-- Main Feature Points (Big Points with Icons) -->
                        @if($room->big_points && count($room->big_points) > 0)
                        <div class="row gy-2 gx-5 text-body-secondary mb-4">
                            @foreach($room->big_points as $bpIndex => $bigPoint)
                            <div class="col-6 col-md-auto d-flex align-items-center">
                                @if(isset($room->big_points_icons[$bpIndex]) && $room->big_points_icons[$bpIndex])
                                <img src="{{ asset($room->big_points_icons[$bpIndex]) }}" alt="{{ $bigPoint['title'] }}" style="width: 32px; height: 32px; object-fit: contain; margin-right: 8px;">
                                @else
                                <span class="text-primary text-6 me-2"><i class="fa-solid fa-star"></i></span>
                                @endif
                                <span>{{ $bigPoint['title'] }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        <!-- Description 1 -->
                        @if($room->description_1)
                        <p class="text-body-secondary lh-lg">{{ $room->description_1 }}</p>
                        @endif
                        
                        <!-- Description 2 -->
                        @if($room->description_2)
                        <p class="text-body-secondary lh-lg">{{ $room->description_2 }}</p>
                        @endif
                        
                        <!-- Key-Value Points -->
                        @if($room->key_value_points && count($room->key_value_points) > 0)
                        <h3 class="text-7 fw-600 mt-5 mb-3">Room Features</h3>
                        <div class="row g-3 text-body-secondary mb-3">
                            @foreach($room->key_value_points as $kvPoint)
                            <div class="col-md-6 d-flex align-items-center gap-3">
                                <span class="text-primary text-5"><i class="fa-solid fa-circle-check"></i></span>
                                <span class="fw-600">{{ $kvPoint['left_text'] }}:</span> {{ $kvPoint['right_text'] }}
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        <!-- Key Points with Icons as Amenities -->
                        @if($room->key_points && count($room->key_points) > 0)
                        <h3 class="text-7 fw-600 mt-5 mb-3">Room Amenities</h3>
                        <div class="row g-3 text-body-secondary mb-3">
                            @foreach($room->key_points as $kpIndex => $keyPoint)
                            <div class="col-md-6 d-flex align-items-center gap-3">
                                @if(isset($room->key_points_icons[$kpIndex]) && $room->key_points_icons[$kpIndex])
                                <img src="{{ asset($room->key_points_icons[$kpIndex]) }}" alt="{{ $keyPoint }}" style="width: 24px; height: 24px; object-fit: contain;">
                                @else
                                <span class="text-primary text-5"><i class="fa-solid fa-check"></i></span>
                                @endif
                                <span>{{ $keyPoint }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        <!-- Description 3 -->
                        @if($room->description_3)
                        <h3 class="text-7 fw-600 mt-5 mb-3">Additional Information</h3>
                        <p class="text-body-secondary lh-lg">{{ $room->description_3 }}</p>
                        @endif
                        
                        <hr class="opacity-1 my-4">
                        <div class="d-flex align-items-center justify-content-between w-100">
                            <div class="text-9 fw-600 d-flex align-items-center gap-1">
                                @if($room->discount_percentage > 0)
                                    <span class="text-decoration-line-through text-body-tertiary text-5 me-2">${{ number_format($room->price, 2) }}</span>
                                    <span class="text-primary">${{ number_format($room->discounted_price, 2) }}</span>
                                @else
                                    <span class="text-primary">${{ number_format($room->price, 2) }}</span>
                                @endif
                                <span class="text-3 fw-500 text-body-tertiary text-uppercase">/ {{ $room->price_unit }}</span>
                            </div>
                            <a class="btn btn-new btn-primary rounded-pill" href="{{ route('booking') }}">
                                <span class="btn-text"><span>Book Now</span></span>
                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-xl-3">
                        <div class="row">
                            <!-- Other Rooms Section - Fixed -->
                            <div class="col-sm-6 col-lg-12">
                                <div class="bg-white rounded-5 p-4 mb-4">
                                    <h4 class="text-7 fw-600">Other Rooms</h4>
                                    <ul class="list-unstyled">
                                        @if(isset($otherRooms) && count($otherRooms) > 0)
                                            @foreach($otherRooms as $otherRoom)
                                            <li class="mb-2">
                                                <a href="{{ route('room-details', $otherRoom->slug) }}" class="text-decoration-none d-block py-2 px-3 rounded-3 hover-bg-light">
                                                    <i class="fa-solid fa-bed text-primary me-2"></i>
                                                    {{ $otherRoom->title }}
                                                    <small class="text-muted d-block mt-1">From ${{ number_format($otherRoom->price, 2) }}/{{ $otherRoom->price_unit }}</small>
                                                </a>
                                            </li>
                                            @endforeach
                                        @else
                                            <li class="text-body-secondary text-center py-3">No other rooms available</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- Need Help Section -->
                            <div class="col-sm-6 col-lg-12">
                                <div class="hero-wrap rounded-5 position-relative overflow-hidden">
                                    <div class="hero-mask opacity-6 bg-black position-absolute top-0 start-0 w-100 h-100"></div>
                                    <img class="img-fluid w-100 rounded-5" src="{{ asset('images/help-bg.jpg') }}" alt="Need Help" style="min-height: 350px; object-fit: cover;">
                                    <div class="hero-content position-absolute top-50 start-50 translate-middle w-100 text-center px-4">
                                        <span class="text-primary text-13"><i class="fa-solid fa-circle-question"></i></span>
                                        <h3 class="text-white text-6 fw-600 mb-3">Need Help?</h3>
                                        <div class="text-5 fw-700 text-primary mb-1">{{ $cPhone }}</div>
                                        <div class="fw-600 text-white small mb-3" style="word-break: break-all; overflow-wrap: break-word;">{{ $cEmail }}</div>
                                        <a class="btn btn-new btn-sm btn-dark rounded-pill" href="{{ route('contact') }}">
                                            <span class="btn-text"><span>Contact Us</span></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Check Availability Section -->
    <section class="section bg-light-1">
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