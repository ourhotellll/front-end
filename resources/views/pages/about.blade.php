@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="about-page" style="background-image: url('{{ asset('images/about-bg.jpg') }}');">
    <div class="about-overlay"></div>

    <div class="container about-wrapper">

        <div class="about-hero text-center">
            <p class="about-subtitle">We are</p>
            <h4 class="about-title">SEASIDE</h4>
        </div>

        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-images">
                    <div class="about-card about-card-1">
                        <img src="{{ asset('images/exp1.png') }}" alt="Luxury Room">
                    </div>

                    <div class="about-card about-card-2">
                        <img src="{{ asset('images/exp2.png') }}" alt="Luxury Interior">
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-info">
                    <div class="about-text">
                        <h1>The Seaside Experience You’ll Remember</h1>
                        <div class="about-line"></div>

                        <p>
                            Welcome to our seaside hotel, where comfort, elegance, and breathtaking
                            ocean views come together to create an unforgettable stay. Relax in
                            beautifully designed spaces, enjoy premium hospitality, and make every
                            moment by the sea truly special.
                        </p>

                        <div class="about-features">
                            <div class="about-feature">
                                <i class="bi bi-water"></i>
                                <span>Beautiful Seaside Views</span>
                            </div>

                            <div class="about-feature">
                                <i class="bi bi-building"></i>
                                <span>Modern Luxury Rooms</span>
                            </div>

                            <div class="about-feature">
                                <i class="bi bi-stars"></i>
                                <span>Premium Guest Experience</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    

    <div class="container facilities-content">
        <div class="section-title">
            <h2>Hotel Facilities</h2>
            <div class="title-line"></div>
        </div>

        <div class="facilities-grid">
            <div class="facility-item">
                <i class="bi bi-cup-hot facility-icon"></i>
                <div>
                    <h3>Restaurant</h3>
                    <p>Enjoy delicious meals and a relaxing dining experience during your stay.</p>
                </div>
            </div>

            <div class="facility-item">
                <i class="bi bi-water facility-icon"></i>
                <div>
                    <h3>Swimming Pool</h3>
                    <p>Relax by the pool and enjoy peaceful moments with a luxury atmosphere.</p>
                </div>
            </div>

            <div class="facility-item">
                <i class="bi bi-heart-pulse facility-icon"></i>
                <div>
                    <h3>Spa Area</h3>
                    <p>Relax and rejuvenate with our luxurious spa treatments and services.</p>
                </div>
            </div>

            <div class="facility-item">
                <i class="bi bi-tv facility-icon"></i>
                <div>
                    <h3>Satellite TV</h3>
                    <p>Enjoy entertainment and international channels from the comfort of your room.</p>
                </div>
            </div>

            <div class="facility-item">
                <i class="bi bi-safe facility-icon"></i>
                <div>
                    <h3>Safe Box</h3>
                    <p>Keep your valuables secure with private in-room safety storage.</p>
                </div>
            </div>

            <div class="facility-item">
                <i class="bi bi-car-front facility-icon"></i>
                <div>
                    <h3>Parking Area</h3>
                    <p>Convenient and secure parking space is available for hotel guests.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection