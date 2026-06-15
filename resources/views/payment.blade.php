@extends('layouts.app')

@section('title', 'Payment Methods - ' . (optional($socialLinks)->company_name ?: 'The Mist Luxury Hotel'))
@section('description', 'Select your preferred payment method and review your booking details before completing payment.')

@section('content')
<div id="content" role="main">
    <!-- Page Header -->
    <section class="page-header page-header-text-light py-0 mb-0">
        <div class="hero-wrap py-5">
            <div class="hero-mask opacity-6 bg-black"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('{{ asset('images/slider/slide-2.jpg') }}');"></div>
            <div class="hero-content py-2 py-lg-4 my-2 my-md-4">
                <div class="container text-center mt-5 pt-5 pb-2">
                    <h1 class="text-17 mb-4 wow fadeInUp">Secure Payment</h1>
                    <ul class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay=".2s">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Payment</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="section">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8 wow fadeInLeft">
                    <div class="bg-white rounded-5 px-4 px-sm-5 py-5">
                        <p><span class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1">Payment Options</span></p>
                        <h2 class="heading-font-family text-13 fw-600 lh-sm mb-4">Choose your <span class="text-primary">Payment Method</span></h2>
                        <p class="text-body-secondary mb-4">Select a method below and review the instructions before completing the booking payment.</p>

                        <div class="payment-methods">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="methodCard" value="card" checked>
                                <label class="form-check-label fw-600" for="methodCard">Credit / Debit Card</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="methodUpi" value="upi">
                                <label class="form-check-label fw-600" for="methodUpi">UPI</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="methodBank" value="bank">
                                <label class="form-check-label fw-600" for="methodBank">Bank Transfer</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="methodCash" value="cash">
                                <label class="form-check-label fw-600" for="methodCash">Pay at Hotel (Cash)</label>
                            </div>

                            <div id="payment-method-details" class="border rounded-4 p-4 mt-4 bg-light">
                                <h3 class="text-6 fw-600 mb-3">Payment details</h3>
                                <p class="mb-2">Select a payment method to see the instructions here.</p>
                            </div>

                            <div class="mt-4">
                                <a href="#" id="confirm-payment" class="btn btn-new btn-primary rounded-pill text-nowrap">
                                    <span class="btn-text"><span>Continue</span></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInRight">
                    <div class="bg-white rounded-5 px-4 px-sm-5 py-5 sticky-sidebar">
                        <p class="text-3 text-uppercase fw-600 rounded-pill border border-dark border-opacity-10 px-3 py-1 mb-3">Booking Summary</p>
                        <div id="booking-summary" class="text-4">
                            <p class="mb-3"><strong>Check-in:</strong> <span id="summary-check-in">-</span></p>
                            <p class="mb-3"><strong>Check-out:</strong> <span id="summary-check-out">-</span></p>
                            <p class="mb-3"><strong>Guests:</strong> <span id="summary-guests">-</span></p>
                            <p class="mb-3"><strong>Rooms:</strong> <span id="summary-rooms">-</span></p>
                            <p class="mb-3"><strong>Room Type:</strong> <span id="summary-room-type">-</span></p>
                            <hr>
                            <p class="mb-3"><strong>Name:</strong> <span id="summary-name">-</span></p>
                            <p class="mb-3"><strong>Email:</strong> <span id="summary-email">-</span></p>
                            <p class="mb-3"><strong>Phone:</strong> <span id="summary-phone">-</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const params = new URLSearchParams(window.location.search);
        const summary = {
            checkIn: params.get('check_in') || '-',
            checkOut: params.get('check_out') || '-',
            guests: params.get('guests') || '-',
            rooms: params.get('rooms') || '-',
            roomType: params.get('room_type') || 'No preference',
            name: params.get('name') || '-',
            email: params.get('email') || '-',
            phone: params.get('phone') || '-'
        };

        document.getElementById('summary-check-in').textContent = summary.checkIn;
        document.getElementById('summary-check-out').textContent = summary.checkOut;
        document.getElementById('summary-guests').textContent = summary.guests;
        document.getElementById('summary-rooms').textContent = summary.rooms;
        document.getElementById('summary-room-type').textContent = summary.roomType;
        document.getElementById('summary-name').textContent = summary.name;
        document.getElementById('summary-email').textContent = summary.email;
        document.getElementById('summary-phone').textContent = summary.phone;

        const details = document.getElementById('payment-method-details');
        const confirmButton = document.getElementById('confirm-payment');
        const radioButtons = document.querySelectorAll('input[name="paymentMethod"]');

        const methodText = {
            card: {
                title: 'Credit / Debit Card',
                description: 'Enter your card details on the next screen. We accept Visa, MasterCard, American Express and Discover.',
                note: 'Your card will be charged after you confirm the booking.'
            },
            upi: {
                title: 'UPI',
                description: 'Use any UPI app to complete payment. Scan the QR code or copy the UPI ID below.',
                note: 'Payment is instant and secured by your UPI provider.'
            },
            bank: {
                title: 'Bank Transfer',
                description: 'Transfer the total amount to our hotel account. Use your booking name as the reference.',
                note: 'Bank transfer may take up to 1 business day to process.'
            },
            cash: {
                title: 'Pay at Hotel',
                description: 'Reserve now and pay in cash at hotel reception during check-in.',
                note: 'No payment required online. Confirm your booking details and arrive at the hotel to pay.'
            }
        };

        function updateDetails(method) {
            const methodInfo = methodText[method] || methodText.card;
            details.innerHTML = `
                <h3 class="text-6 fw-600 mb-3">${methodInfo.title}</h3>
                <p class="mb-3">${methodInfo.description}</p>
                <p class="mb-0 text-body-secondary"><strong>Note:</strong> ${methodInfo.note}</p>
            `;
            confirmButton.href = `#`;
        }

        radioButtons.forEach(function (radio) {
            radio.addEventListener('change', function () {
                updateDetails(this.value);
            });
        });

        if (radioButtons.length > 0) {
            updateDetails(document.querySelector('input[name="paymentMethod"]:checked').value);
        }
    });
</script>
<script src="{{ asset('js/moment.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('js/daterangepicker-custom.js') }}"></script>
@endpush