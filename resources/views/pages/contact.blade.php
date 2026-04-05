@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="contact-page" style="background-image: url('{{ asset('images/contact-bg.jpg') }}');">
    <div class="contact-overlay"></div>

    <div class="container contact-content">
        <div class="contact-hero text-center">
            <p class="contact-subtitle">Make a</p>
            <h1 class="contact-title">CONTACT</h1>
        </div>

        <div class="contact-box">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="branch-card">
                                <h3>SEASIDE MIAMI</h3>

                                <div class="branch-item">
                                    <span>Address:</span>
                                    <p>100 S Main St, Los Angeles, CA</p>
                                </div>

                                <div class="branch-item">
                                    <span>Phone:</span>
                                    <p>(208) 333 9296</p>
                                </div>

                                <div class="branch-item">
                                    <span>Fax:</span>
                                    <p>(208) 333 9298</p>
                                </div>

                                <div class="branch-item">
                                    <span>Email:</span>
                                    <p>contact@example.com</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="branch-card">
                                <h3>SEASIDE MALDIVES</h3>

                                <div class="branch-item">
                                    <span>Address:</span>
                                    <p>100 S Main St, Los Angeles, CA</p>
                                </div>

                                <div class="branch-item">
                                    <span>Phone:</span>
                                    <p>(208) 333 9296</p>
                                </div>

                                <div class="branch-item">
                                    <span>Fax:</span>
                                    <p>(208) 333 9298</p>
                                </div>

                                <div class="branch-item">
                                    <span>Email:</span>
                                    <p>contact@example.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="message-area">
                        <h2>SEND US MESSAGE</h2>

                        <form action="#" method="POST">
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control contact-input" placeholder="Your Name">
                                    <input type="email" name="email" class="form-control contact-input" placeholder="Your Email">
                                    <input type="text" name="phone" class="form-control contact-input" placeholder="Your Phone">
                                </div>

                                <div class="col-md-6">
                                    <textarea name="message" class="form-control contact-input contact-textarea" placeholder="Your Message"></textarea>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="contact-btn">Submit Form</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="map-box">
                        <iframe
                            src="https://www.google.com/maps?q=Los%20Angeles%20City%20Hall&output=embed"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection