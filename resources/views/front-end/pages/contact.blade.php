@extends('front-end.layouts.main')

@section('content')

<!-- Page Title -->
<section class="page-title">
    <div class="auto-container">
        <h2>Contact Us</h2>
        <ul class="bread-crumb clearfix">
            <li><a href="/homepage">Home</a></li>
            <li>Pages</li>
            <li>Contact Us</li>
        </ul>
    </div>
</section>
<!-- End Page Title -->

<!-- Contact Page Section -->
<div class="contact-page-section">
    <div class="auto-container">
        <div class="row clearfix">
            <!-- Info Column -->
            <div class="info-column col-lg-4 col-md-12 col-sm-12">
                <div class="inner-column">

                    <!-- Info Box -->
                    <div class="info-box">
                        <div class="box-inner d-flex align-items-center">
                            <div class="icon flaticon-email-1"></div>
                            <div class="content">
                                <strong>Mail address</strong>
                                <a href="mailto:{{ $config->email }}">{{ $config->email }}</a><br>
                                {{-- Nomor telepon dari backend, bisa disesuaikan jika ada --}}
                                @if(!empty($config->phone_number))
                                    <a href="tel:{{ $config->phone_number }}">{{ $config->phone_number }}</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="info-box">
                        <div class="box-inner d-flex align-items-center">
                            <div class="icon flaticon-map"></div>
                            <div class="content">
                                <strong>Office address</strong>
                                <div class="text">{{ $config->alamat }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="info-box">
                        <div class="box-inner d-flex align-items-center">
                            <div class="icon flaticon-call"></div>
                            <div class="content">
                                <strong>Phone Number</strong>
                                {{-- Telepon utama --}}
                                @if(!empty($config->no_telp))
                                    <a href="tel:{{ $config->no_telp }}">{{ $config->no_telp }}</a><br>
                                @endif
                                {{-- Telepon alternatif (jika ada field tambahan nanti) --}}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Map Column -->
            <div class="map-column col-lg-8 col-md-12 col-sm-12">
                <div class="inner-column">
                    <!--Map Outer-->
                    <div class="map-outer">
                        @if(Str::contains($config->maps, '<iframe'))
                            {!! $config->maps !!}
                        @else
                            {{-- fallback untuk teks embed --}}
                            <iframe src="{{ $config->maps }}" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- Contact Boxed -->
        <div class="contact-boxed">
            <!-- Title Box -->
            <div class="title-box">
                <h3>Drop Us a Line</h3>
                <div class="text">Your email address will not be published. Required fields are marked *</div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <form method="post" action="sendemail.php" id="contact-form">
                    <div class="row clearfix">

                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <input type="text" name="username" placeholder="Enter Your name" required="">
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <input type="text" name="email" placeholder="Enter Email Address*" required="">
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <select name="currency" class="custom-select-box" name="services" required>
                                <option>Select Service Type</option>
                                <option>City 01</option>
                                <option>City 02</option>
                                <option>City 03</option>
                                <option>City 04</option>
                            </select>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <input type="text" name="phone" placeholder="Enter Phone Number" required="">
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                            <textarea class="" name="message" placeholder="Enter Your Message here"></textarea>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                            <div class="buttons-box">
                                <button class="theme-btn btn-style-one">
                                    post a comment
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            <!-- End Contact Form -->

        </div>
        <!-- End Contact Boxed -->

    </div>
</div>
<!-- End Contact Page Section -->


@endsection



