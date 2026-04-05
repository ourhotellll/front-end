@extends('layouts.app')

@section('title', 'Booking')

@section('content')
<section class="booking-section" style="background: url('{{ asset('images/booking-bg.jpg') }}') center center / cover no-repeat fixed;">
    <div class="booking-overlay"></div>

    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="booking-box">
                    <h2 class="booking-title text-center">BOOKING</h2>
                    <p class="booking-subtitle text-center">Reserve your stay with comfort and elegance</p>

                    <form action="#" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label booking-label">Choose Date</label>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="date" id="checkIn" name="check_in" class="form-control booking-input">
                                </div>

                                <div class="col-md-6">
                                    <input type="date" id="checkOut" name="check_out" class="form-control booking-input">
                                </div>
                            </div>
                        </div>

                        <div class="booking-note mb-4" id="nightCount">0 night</div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <label class="form-label booking-label">Adult</label>
                                <div class="counter-box" data-min="1" data-max="10">
                                    <button type="button" class="counter-btn minus">-</button>
                                    <input type="text" name="adult" value="1" class="counter-input" readonly>
                                    <button type="button" class="counter-btn plus">+</button>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label booking-label">Children</label>
                                <div class="counter-box" data-min="0" data-max="10">
                                    <button type="button" class="counter-btn minus">-</button>
                                    <input type="text" name="children" value="0" class="counter-input" readonly>
                                    <button type="button" class="counter-btn plus">+</button>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label booking-label">Room</label>
                                <div class="counter-box" data-min="1" data-max="5">
                                    <button type="button" class="counter-btn minus">-</button>
                                    <input type="text" name="room" value="1" class="counter-input" readonly>
                                    <button type="button" class="counter-btn plus">+</button>
                                </div>
                            </div>
                        </div>

                        <div id="roomSelections"></div>

                        <h4 class="details-title">Enter your details</h4>
                        <div class="row g-1">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <input type="text" class="form-control booking-input" placeholder="Your Name">
                                </div>

                                <div class="mb-4">
                                    <input type="email" class="form-control booking-input" placeholder="Your Email">
                                </div>

                                <div class="mb-4">
                                    <input type="text" class="form-control booking-input" placeholder="Your Phone">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <textarea class="form-control booking-input booking-textarea" rows="8" placeholder="Your Message"></textarea>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="booking-submit-btn">Book Now</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
