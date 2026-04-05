<header class="main-header" id="mainHeader">
    <div class="container header-container">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Seaside Hotel Logo">
        </a>

        <nav class="nav-menu">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('rooms') }}">Rooms</a>
            <a href="{{ route('booking') }}">Booking</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <a href="{{ route('rooms') }}" class="header-btn">Book Now</a>
    </div>
</header>