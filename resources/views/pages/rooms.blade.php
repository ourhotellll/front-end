@extends('layouts.app')

@section('title', 'Rooms')

@section('content')
<section class="rooms-page" style="background-image: url('{{ asset('images/rooms-bg.jpg') }}');">
    <div class="rooms-overlay"></div>

   <div class="rooms-wrap position-relative">
        <div class="rooms-hero text-center">
            <p class="rooms-subtitle">Select</p>
            <h4 class="rooms-title">ROOMS</h4>
        </div>

        <div class="row gx-3 gy-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room1.jpg') }}" alt="Standard Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room1-hover.jpg') }}" alt="Standard Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Standard Room</h3>
                        <p>1 Guests • 20 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$29 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room2.jpg') }}" alt="Deluxe Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room2-hover.jpg') }}" alt="Deluxe Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Deluxe Room</h3>
                        <p>1 Guests • 30 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$39 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>                    
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room3.jpg') }}" alt="Premier Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room3-hover.jpg') }}" alt="Premier Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Premier Room</h3>
                        <p>1 Guests • 40 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$49 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>                    
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/room1.jpg') }}" alt="Standard Room" class="room-img main-img">
                        <img src="{{ asset('images/room1-hover.jpg') }}" alt="Standard Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Standard Room</h3>
                        <p>2 Guests • 35 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$49 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>                    
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/room2.jpg') }}" alt="Deluxe Room" class="room-img main-img">
                        <img src="{{ asset('images/room2-hover.jpg') }}" alt="Deluxe Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Deluxe Room</h3>
                        <p>2 Guests • 45 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$59 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>                    
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/room3.jpg') }}" alt="Premier Room" class="room-img main-img">
                        <img src="{{ asset('images/room3-hover.jpg') }}" alt="Premier Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Premier Pool Room</h3>
                        <p>2 Guests • 55 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$69 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>                    
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room-4.jpg') }}" alt="Standard Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room-4-hover.jpg') }}" alt="Standard Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Standard Room</h3>
                        <p>3 Guests • 40 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$69 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room-5.jpg') }}" alt="Deluxe Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room-5-hover.jpg') }}" alt="Deluxe Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Deluxe Room</h3>
                        <p>3 Guests • 50 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$89 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room-6.jpg') }}" alt="Premier Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room-6-hover.jpg') }}" alt="Premier Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Premier Room</h3>
                        <p>3 Guests • 70 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$99 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room-7.jpg') }}" alt="Family Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room-7-hover.jpg') }}" alt="Family Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Family Room</h3>
                        <p>4-5 Guests • 80 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$89 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room-8.jpg') }}" alt="Friends Room" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room-8-hover.jpg') }}" alt="Friends Room Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Friends Room</h3>
                        <p>4-5 Guests • 90 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$99 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="room-card">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/rooms-room-9.jpg') }}" alt="Luxury Suite" class="room-img main-img">
                        <img src="{{ asset('images/rooms-room-9-hover.jpg') }}" alt="Luxury Suite Hover" class="room-img hover-img">
                    </div>
                    <div class="room-card-body">
                        <h3>Luxury Suite</h3>
                        <p>1-5 Guests • 99 m²</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span>$139 / night</span>
                            <a href="booking" class="btn room-btn">Захиалах</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection