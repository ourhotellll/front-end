@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
<section class="gallery-page" style="background: url('{{ asset('images/gallery-bg.jpg') }}') center center / cover no-repeat fixed;" >
    <div class="gallery-overlay"></div>

    <div class="container gallery-wrapper">
        <div class="section-heading text-center">
            <span class="small-title">Latest</span>
            <h2>GALLERY</h2>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item wide">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-1.jpg') }}" alt="Ocean Pool">
                    <div class="gallery-info">
                        <h4>Ocean Pool</h4>
                        <p>Luxury seaside infinity pool view</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-2.jpg') }}" alt="Luxury Room">
                    <div class="gallery-info">
                        <h4>Luxury Room</h4>
                        <p>Comfortable and elegant bedroom</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item tall">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-3.jpg') }}" alt="Resort View">
                    <div class="gallery-info">
                        <h4>Resort View</h4>
                        <p>Tropical outdoor relaxation area</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-4.jpg') }}" alt="Cozy Interior">
                    <div class="gallery-info">
                        <h4>Cozy Interior</h4>
                        <p>Warm and stylish room interior</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-5.jpg') }}" alt="Spa Service">
                    <div class="gallery-info">
                        <h4>Spa Service</h4>
                        <p>Relaxing seaside wellness experience</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-6.jpg') }}" alt="Poolside Escape">
                    <div class="gallery-info">
                        <h4>Poolside Escape</h4>
                        <p>Enjoy the calm beach atmosphere</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-7.jpg') }}" alt="Sauna Room">
                    <div class="gallery-info">
                        <h4>Sauna Room</h4>
                        <p>Private and peaceful wellness corner</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-8.jpg') }}" alt="Read and Chill">
                    <div class="gallery-info">
                        <h4>Read and Chill</h4>
                        <p>Cozy reading nook with ocean view</p>
                    </div>
                </div>
            </div>

            <div class="gallery-item wide">
                <div class="gallery-card">
                    <img src="{{ asset('images/gallery-9.jpg') }}" alt="Sunset Beach">
                    <div class="gallery-info">
                        <h4>Sunset Beach</h4>
                        <p>Beautiful evening view by the sea</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection