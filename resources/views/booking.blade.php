@extends('layouts.app')

@section('title', 'Book Your Stay - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Book your stay at The Mist with check-in dates, guests, rooms, and personal details.')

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
                    <h1 class="text-17 mb-4 wow fadeInUp">Book Your Stay</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Book Your Stay</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Form -->
    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5 align-content-center wow fadeInLeft">
                    <p><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Reservation Request</span></p>
                    <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4">Plan a <span class="text-primary">Seamless Stay</span> at The Mist</h2>
                    <p class="text-body-secondary mb-4">Share your arrival dates, guest count, room requirements, and contact details. Our reservations team will review the request and confirm availability.</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-primary text-7 d-inline-flex"><i class="fa-solid fa-phone-volume"></i></div>
                        <div class="vr my-1 opacity-1"></div>
                        <div>
                            <div class="text-2 fw-600 text-body-tertiary mb-1">Need help booking?</div>
                            <h3 class="text-4 fw-700 mb-0">{{ $cPhone }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 wow fadeInRight">
                    <form id="booking-form" class="bg-white rounded-5 px-4 px-sm-5 py-5" action="{{ route('payment') }}" method="get">
                        @csrf
                        <h3 class="text-8 fw-600 mb-4">Stay <span class="text-primary">Details</span></h3>
                        <div class="row gy-4 gx-3 mb-5">
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingCheckIn">Check-in Date*</label>
                                <div class="position-relative">
                                    <input id="bookingCheckIn" name="check_in" type="text" class="form-control rounded-pill" required placeholder="Select check-in date">
                                    <span class="icon-inside"><i class="fa-regular fa-calendar-alt"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingCheckOut">Check-out Date*</label>
                                <div class="position-relative">
                                    <input id="bookingCheckOut" name="check_out" type="text" class="form-control rounded-pill" required placeholder="Select check-out date">
                                    <span class="icon-inside"><i class="fa-regular fa-calendar-alt"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingGuests">Guests*</label>
                                <select id="bookingGuests" name="guests" class="form-select rounded-pill" required>
                                    <option value="">Select guests</option>
                                    <option>1 Guest</option>
                                    <option>2 Guests</option>
                                    <option>3 Guests</option>
                                    <option>4 Guests</option>
                                    <option>5 Guests</option>
                                    <option>6+ Guests</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingRooms">Rooms Required*</label>
                                <select id="bookingRooms" name="rooms" class="form-select rounded-pill" required>
                                    <option value="">Select rooms</option>
                                    <option>1 Room</option>
                                    <option>2 Rooms</option>
                                    <option>3 Rooms</option>
                                    <option>4 Rooms</option>
                                    <option>5 Rooms</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-3 fw-600" for="bookingRoomType">Preferred Room Type</label>
                                <select id="bookingRoomType" name="room_type" class="form-select rounded-pill">
                                    <option value="">No preference</option>
                                    <option>Superior Room</option>
                                    <option>Deluxe Room</option>
                                    <option>Premium Room</option>
                                    <option>Executive Room</option>
                                </select>
                            </div>
                        </div>

                        <h3 class="text-8 fw-600 mb-4">Personal <span class="text-primary">Details</span></h3>
                        <div class="row gy-4 gx-3">
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingName">Full Name*</label>
                                <input id="bookingName" name="name" type="text" class="form-control rounded-pill" required placeholder="Your full name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingPhone">Phone*</label>
                                <input id="bookingPhone" name="phone" type="tel" class="form-control rounded-pill" required placeholder="Your phone number">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingEmail">Email*</label>
                                <input id="bookingEmail" name="email" type="email" class="form-control rounded-pill" required placeholder="Your email address">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-3 fw-600" for="bookingCountry">Country</label>
                                <input id="bookingCountry" name="country" type="text" class="form-control rounded-pill" placeholder="Your country">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-3 fw-600" for="bookingRequest">Special Requests</label>
                                <textarea id="bookingRequest" name="special_requests" class="form-control rounded-5" rows="4" placeholder="Arrival time, accessibility needs, occasion, or other preferences"></textarea>
                            </div>
                            <div class="col-12">
                                <div id="booking-form-message" class="d-none alert alert-success rounded-4 mb-0" role="status">Your booking request has been received. Our reservations team will contact you shortly.</div>
                            </div>
                            <div class="col-12 d-grid">
                                <button class="btn btn-new btn-primary rounded-pill" type="submit">
                                    <span class="btn-text"><span>Submit Booking Request</span></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </button>
                            </div>
                        </div>
                    </form>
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
<script>
    document.getElementById('booking-form').addEventListener('submit', function(e) {
        const checkIn = document.getElementById('bookingCheckIn').value;
        const checkOut = document.getElementById('bookingCheckOut').value;
        const guests = document.getElementById('bookingGuests').value;
        const rooms = document.getElementById('bookingRooms').value;
        const roomType = document.getElementById('bookingRoomType').value;
        const name = document.getElementById('bookingName').value;
        const email = document.getElementById('bookingEmail').value;
        const phone = document.getElementById('bookingPhone').value;
        
        if (!checkIn || !checkOut || !guests || !rooms || !name || !email || !phone) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
</script>
@endpush