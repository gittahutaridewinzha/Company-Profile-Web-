@extends('front-end.layouts.main')

@section('content')
    <!-- Page Title -->
    <section class="page-title">
        <div class="auto-container">
            <h2>About Us</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="/homepage">Home</a></li>
                <li>Pages</li>
                <li>About Us</li>
            </ul>
        </div>
    </section>
    <!-- End Page Title -->

    <!-- About Section -->
    <section class="about-section">
        <div class="auto-container">
            <div class="row clearfix">

                <!-- Image Column -->
                <div class="image-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="image">
                            <img src="{{ asset('images/about/' . $about->gambar) }}" alt="About Us Image" />

                            <!-- Email Box -->
                            <div class="years-box">
                                <span>20+</span> Years Of Experience
                            </div>

                            <!-- Experiance Box -->
                            <div class="experiance">
                                <div class="counter"><span class="odometer" data-count="25"></span> +</div>
                                <span class="years">years of <br> experince</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Column -->
                <div class="content-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="title">Tentang Toko Kami</div>
                        <h2>{{ $about->judul }}</h2>
                        <div class="text">{!!$about->tentang_kami    !!}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Section -->

    <!-- Sale Section Three -->
    <section class="sale-section-three">
        <div class="auto-container">
            <div class="title-box">
                <div class="title">Kualitas Terbaik untuk Rumah Anda</div>
                <h2>Desain Furniture Elegan <br> dan Fungsional</h2>
            </div>

            <div class="sale-info-tabs">
                <div class="sale-tabs tabs-box">

                    <ul class="tab-btns tab-buttons clearfix">
                        <li data-tab="#prod-about" class="tab-btn active-btn">Tentang Kami</li>
                        <li data-tab="#prod-objective" class="tab-btn">Visi Kami</li>
                        <li data-tab="#prod-excellent" class="tab-btn">Keunggulan</li>
                    </ul>

                    <div class="tabs-content">

                        <!-- Tab Tentang Kami -->
                        <div class="tab active-tab" id="prod-about">
                            <div class="content">
                                <p>{!! $about->tentang_kami !!}</p>
                            </div>
                        </div>

                        <!-- Tab Visi -->
                        <div class="tab" id="prod-objective">
                            <div class="content">
                                <p>{!! $about->visi !!}</p>
                            </div>
                        </div>

                        <!-- Tab Keunggulan -->
                        <div class="tab" id="prod-excellent">
                            <div class="content">
                                <p>{!! $about->keunggulan !!}</p>


                            </div>
                        </div>

                    </div> <!-- end .tabs-content -->

                </div> <!-- end .sale-tabs -->
            </div> <!-- end .sale-info-tabs -->

        </div>
    </section>
    <!-- End Sale Section Three -->
@endsection
