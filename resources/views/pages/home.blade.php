@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero-section" id="heroSection" style="background-image: url('{{ asset('images/home.jpg') }}');">
    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <p class="hero-subtitle">Luxury Seaside Experience</p>
        <h1>Welcome to Seaside Hotel</h1>
        <p class="hero-text">
            Enjoy comfort, elegance, and breathtaking ocean views in your perfect getaway.
        </p>
        <a href="/about" class="hero-btn">Explore Us</a>
    </div>
</section>

<section class="info-strip">
    <div class="info-box">
        <div class="info-icon">
            <i class="bi bi-clock"></i>
        </div>
        <div class="info-text">
            <h4>OPENING TIMES</h4>
            <p>Monday - Friday: 09:00 - 18:00</p>
        </div>
    </div>

    <div class="info-box">
        <div class="info-icon">
            <i class="bi bi-geo-alt"></i>
        </div>
        <div class="info-text">
            <h4>OUR LOCATION</h4>
            <p>Seaside Coast Road, Ocean View</p>
        </div>
    </div>

    <div class="info-box">
        <div class="info-icon">
            <i class="bi bi-headset"></i>
        </div>
        <div class="info-text">
            <h4>CUSTOMER SUPPORT</h4>
            <p>+976 9911 2233</p>
        </div>
    </div>
</section>

<section class="home-rooms-section" style="background-image: url('{{ asset('images/home2.jpg') }}');">
    <div class="home-rooms-overlay"></div>

    <div class="container home-rooms-content">
        <div class="section-title">
            <h2>Our Rooms</h2>
            <div class="title-line"></div>
        </div>

        <div class="home-rooms-grid">
            <div class="home-room-card">
                <div class="home-room-image-wrap">
                    <img src="{{ asset('images/room1.jpg') }}" alt="Standard Room" class="home-room-img home-main-img">
                    <img src="{{ asset('images/room1-hover.jpg') }}" alt="Standard Room Hover" class="home-room-img home-hover-img">
                    <span class="home-room-badge">ONLY 2 ROOM LEFT</span>
                </div>

                <div class="home-room-meta">
                    <span><i class="bi bi-person"></i> 2 Guests</span>
                    <span><i class="bi bi-arrows-fullscreen"></i> 35 ft</span>
                </div>

                <div class="home-room-body">
                    <h3>STANDARD ROOM</h3>
                    <p>
                        A cozy and elegant room designed for comfort, with beautiful interiors and a relaxing atmosphere.
                    </p>
                    <a href="booking" class="home-room-btn">BOOK NOW FOR $49 <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>

            <div class="home-room-card">
                <div class="home-room-image-wrap">
                    <img src="{{ asset('images/room2.jpg') }}" alt="Deluxe Room" class="home-room-img home-main-img">
                    <img src="{{ asset('images/room2-hover.jpg') }}" alt="Deluxe Room Hover" class="home-room-img home-hover-img">
                    <span class="home-room-badge">ONLY 1 ROOM LEFT</span>
                </div>

                <div class="home-room-meta">
                    <span><i class="bi bi-person"></i> 2 Guests</span>
                    <span><i class="bi bi-arrows-fullscreen"></i> 45 ft</span>
                </div>

                <div class="home-room-body">
                    <h3>DELUXE ROOM</h3>
                    <p>
                        Spacious and refined, perfect for guests who want more luxury, comfort, and a premium stay.
                    </p>
                    <a href="booking" class="home-room-btn">BOOK NOW FOR $59 <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>

            <div class="home-room-card">
                <div class="home-room-image-wrap">
                    <img src="{{ asset('images/room3.jpg') }}" alt="Premier Room" class="home-room-img home-main-img">
                    <img src="{{ asset('images/room3-hover.jpg') }}" alt="Premier Room Hover" class="home-room-img home-hover-img">
                    <span class="home-room-badge">ONLY 3 ROOM LEFT</span>
                </div>

                <div class="home-room-meta">
                    <span><i class="bi bi-person"></i> 2 Guests</span>
                    <span><i class="bi bi-arrows-fullscreen"></i> 60 ft</span>
                </div>

                <div class="home-room-body">
                    <h3>PREMIER POOL ROOM</h3>
                    <p>
                        A premium room experience with stylish design, more space, and everything you need for a memorable stay.
                    </p>
                    <a href="booking" class="home-room-btn">BOOK NOW FOR $69 <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="experience-section">
    <div class="container experience-wrapper">
        <div class="experience-images">
            <img src="{{ asset('images/exp1.png') }}" alt="Luxury Room" class="exp-img exp-img-1">
            <img src="{{ asset('images/exp2.png') }}" alt="Luxury Interior" class="exp-img exp-img-2">
        </div>

        <div class="experience-text">
            <p class="exp-subtitle">Luxury Experience</p>
            <h2>The Seaside Experience You’ll Remember</h2>
            <div class="exp-line"></div>

            <p>
                Welcome to our seaside hotel, where comfort, elegance, and breathtaking ocean views
                come together to create an unforgettable stay. Relax in beautifully designed spaces,
                enjoy premium hospitality, and make every moment by the sea truly special.
            </p>

            <a href="booking" class="exp-btn">
                Book Now <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
</section>

<section class="testimonials-section" style="background: url('{{ asset('images/testimonial-bg.jpg') }}') center center / cover no-repeat fixed;">
    <div class="testimonials-overlay"></div>

    <div class="container position-relative">
        <div class="text-center mb-5">
            <h2 class="testimonials-title">Testimonials</h2>
            <div class="testimonials-line mx-auto"></div>
        </div>

        <div id="testimonialCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3500">
            
            <div class="carousel-inner">

                <div class="carousel-item active">
                    <div class="testimonial-box text-center">
                        <p class="testimonial-text">
                            They were extremely accommodating and allowed us to check in early.
                            The service was exceptional, the room was beautiful, and the ocean
                            view made our stay unforgettable.
                        </p>
                        <h5 class="testimonial-name">Dorjmaa Enkhjin</h5>
                        <span class="testimonial-role">Guest</span>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="testimonial-box text-center">
                        <p class="testimonial-text">
                            The atmosphere was peaceful, the staff were kind, and everything felt
                            very comfortable. We truly enjoyed every moment of our stay here.
                        </p>
                        <h5 class="testimonial-name">Ariunaa Bat</h5>
                        <span class="testimonial-role">Guest</span>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="testimonial-box text-center">
                        <p class="testimonial-text">
                            Clean rooms, wonderful breakfast, and such a beautiful seaside view.
                            This is definitely a place we would love to visit again.
                        </p>
                        <h5 class="testimonial-name">Temuulen Sukh</h5>
                        <span class="testimonial-role">Guest</span>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="testimonial-box text-center">
                        <p class="testimonial-text">
                            Everything was beyond our expectations. The design, the comfort,
                            and the warm hospitality made this hotel feel very special.
                        </p>
                        <h5 class="testimonial-name">Nomin Erdene</h5>
                        <span class="testimonial-role">Guest</span>
                    </div>
                </div>

            </div>

           
            <div class="carousel-indicators custom-indicators position-static mt-4">
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="3"></button>
            </div>

        </div>
    </div>
</section>

@endsection